<?php
class mxDb
{
    public $con, $pre, $table, $sql, $data, $insertID, $updatedID, $numRows, $rows, $row, $affectedRows, $types, $vals, $cols, $parentFld, $display;
    private $hasLang, $pkName, $dbstmt;

    public function __construct($DBHOST = "", $DBUSER = "", $DBPASS = "", $DBNAME = "", $charset = 'utf8mb4')
    {
        $this->con = new mysqli($DBHOST, $DBUSER, $DBPASS, $DBNAME);
        if ($this->con->connect_errno) {
            die("Failed to connect to MySQL: (" . $this->con->connect_errno . ") " . $this->con->connect_error);
        }
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->con->set_charset($charset);
        $this->dbReset();
    }

    private function dbReset()
    {
        $this->pre = "mx_";
        $this->table = $this->sql = $this->pkName = $this->types = "";
        $this->insertID = $this->updatedID = $this->numRows = $this->affectedRows = 0;
        $this->data = $this->row = $this->rows = $this->cols = $this->vals = $this->parentFld = array();
        $this->hasLang = $this->display = false;
    }

    public function getParseType($type = "")
    {
        $arrParse = array(
            "b" => array("tinyblob", "blob", "mediumblob", "longblob"),
            "i" => array("tinyint", "smallint", "mediumint", "int", "bit", "bigint", "boolean", "bool"),
            "d" => array("decimal", "float", "double"),
        );
        $p = "s";
        if (isset($type) && $type != "") {
            foreach ($arrParse as $k => $v) {
                if (in_array($type, $v))
                    $p = $k;
            }
        }
        return $p;
    }

    private function parseIn()
    {
        $this->cols = array();
        $this->vals = array();
        $this->types = "";
        $this->hasLang = false;

        $sql = "DESCRIBE " . $this->table;
        if ($qry = $this->con->query($sql)) {
            while ($col = $qry->fetch_assoc()) {
                $arr = explode("(", $col["Type"]);
                $type = trim($arr[0]);
                $name = $col["Field"];

                if ($col["Key"] == "PRI")
                    $this->pkName = $name;

                if ($name == "langCode")
                    $this->hasLang = true;

                if (array_key_exists($name, $this->data)) {
                    $val = $this->data[$name];
                    if ((!isset($val) || $val == "") && !isset($col["Default"]))
                        $val = NULL;

                    $this->cols[] = $name;
                    $this->vals[] = $val;
                    $this->types .= $this->getParseType($type);
                }
            }
            $qry->free();
        }
    }
    public function dbInsert()
    {
        if (isset($this->data) && is_array($this->data)) {
            $this->parseIn();
            $this->sql = "INSERT INTO `$this->table` (`" . implode('`,`', $this->cols) . "`) VALUES (" . implode(",", array_fill(0, count($this->cols), "?")) . ")";
            if (count($this->vals) > 0) {
                if ($this->dbExecute()) {
                    $this->dbLogActionAddUpdate(0);
                    $this->updateLangChild($this->insertID);
                    $this->dbClose();
                    return true;
                } else {
                    $this->dbClose();
                }
            }
        }
        return false;
    }

    public function dbUpdate($whereSql = "", $whereTypes = "", $whereVal = array())
    {
        if (isset($this->data) && is_array($this->data)) {
            $this->parseIn();
            if (count($whereVal) > 0) {
                foreach ($whereVal as $val)
                    $this->vals[] = $val;
                $this->types .= $whereTypes;
            }

            $this->sql = "UPDATE `$this->table` SET " . implode(" = ? ,", $this->cols) . " = ? " . " WHERE $whereSql";
            if (count($this->vals) > 0) {
                if ($this->dbExecute()) {
                    $this->dbClose();
                    $this->vals = $whereVal;
                    $this->types = $whereTypes;
                    $this->sql = "SELECT MAX($this->pkName) AS $this->pkName FROM `$this->table` WHERE $whereSql";
                    $row = $this->dbRow();
                    $this->updatedID = $row[$this->pkName];
                    $this->dbLogActionAddUpdate(1);
                    $this->updateLangChild(1, $whereSql, $whereTypes, $whereVal);
                    //$this->updateFromParent();
                    return true;
                } else {
                    $this->dbClose();
                }
            }
        }
        return false;
    }

    public function dbQuery()
    {
        $this->rows = array();
        $this->row = array();
        if ($this->dbExecute()) {
            $result = $this->dbstmt->get_result();
            if (isset($result->num_rows))
                $this->numRows = $result->num_rows;
            $this->dbClose();
            return true;
        } else {
            $this->dbClose();
        }
        return false;
    }

    public function dbRows()
    {
        $this->rows = array();
        if ($this->dbExecute()) {
            $result = $this->dbstmt->get_result();
            if (isset($result->num_rows))
                $this->numRows = $result->num_rows;
        }
        if (isset($result)) {
            if ($this->numRows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $this->rows[] = $row;
                }
            }
        }

        $this->dbClose();
        return $this->rows;
    }

    public function dbRow()
    {
        $this->row = array();
        if ($this->dbExecute()) {
            $result = $this->dbstmt->get_result();
            $this->numRows = $result->num_rows;
        }
        if (isset($result) > 0) {
            if ($this->numRows > 0) {
                $this->row = $result->fetch_assoc();
            }
        }

        $this->dbClose();
        return $this->row;
    }

    public function dbBind()
    {
        if (trim($this->types) !== "" && count($this->vals) > 0) {
            $refs = array();
            foreach ($this->vals as $k => $v)
                $refs[$k] = &$this->vals[$k];
            array_unshift($refs, $this->types);
            call_user_func_array(array($this->dbstmt, 'bind_param'), $refs);
        }
    }

    public function dbExecute()
    {
        mysqli_query($this->con, "SET SQL_MODE = ''");
        if (isset($this->sql) && trim($this->sql) !== "") {
            $this->dbstmt = $this->con->prepare($this->sql);
            if ($this->dbstmt !== false) {
                $this->dbBind();
                $this->dbstmt->execute();
                if (isset($this->dbstmt->affected_rows))
                    $this->affectedRows = $this->dbstmt->affected_rows;
                $this->insertID = $this->con->insert_id;
                return true;
            }
        }
        return false;
    }

    private function dbClose()
    {
        $this->display;
        if ($this->display) {
            if (count($this->vals)) {
                $sql = $this->sql;
                foreach ($this->vals as  $v) {
                    $sql = preg_replace('/\?/', "'" . $v . "'", $sql, 1);
                }
                echo "\n" . $sql . "\n";
            }
        }

        $this->sql = $this->types = "";
        $this->vals = array();
        if (isset($this->dbstmt)) {
            $this->dbstmt->close();
        }
    }

    public function showSql()
    {
        if (count($this->vals) && $this->types != '') {
            $sql = $this->sql;
            $arrTypes = str_split($this->types, 1);
            foreach ($arrTypes as  $k => $type) {
                $val = $this->vals[$k];
                if ($type == "s")
                    $val = "'$val'";
                $sql = preg_replace('/\?/', $val, $sql, 1);
            }
            echo "\n" . $sql . "\n";
        }
    }

    /*private function getFromParent($arrWhere) {
        $data = array();
        if (isset($fld) && $fld !== "") {
            if (count($arrWhere)) {
                $strField = implode(",", $this->parentFld);
                $where = "WHERE " . $arrWhere["sql"];
                $this->vals = $arrWhere["vals"];
                $this->types = $arrWhere["types"];
                $this->sql = "SELECT $strField FROM `$this->table` WHERE " . $arrWhere["sql"];
                $this->dbRow();
                if ($this->numRows > 0) {
                    $data = $this->row;
                }
            }
        }
        return $data;
    }

    private function updateFromParent() {
        if (count($this->parentFld) && $this->hasLang) {
            $data = $this->getFromParent(array("sql" => "", "vals" => array(), "type" => ""));
        }
    }*/

    private function updateLangChild($id = 0, $whereSql = "", $whereTypes = "", $whereVal = array())
    {
        global $MXSETTINGS;
        if ($MXSETTINGS["MULTILINGUAL"] == 1 && $this->hasLang) {
            $langCode = htmlspecialchars(trim($_REQUEST["langCode"]));
            $parentLID = 0;

            if ($langCode == $MXSETTINGS["LANGDEFAULT"]) { // Default language update
                if (isset($whereSql) && $whereSql !== "") {
                    $parentLID = intval($_REQUEST[$this->pkName]);
                }
            } else {
                if (!isset($whereSql) || $whereSql == "") { // Other language insert
                    $parentLID = intval($_REQUEST["parentLID"]);
                }
            }

            if ($parentLID > 0) {
                $pCols = "seoUri";
                $pType = "s";

                if (is_array($this->parentFld) && count($this->parentFld) > 0) {
                    $pType = $pType . $this->parentFld[0];
                    $pCols = $pCols . "," . $this->parentFld[1];
                }

                $sql = "SELECT langChild," . $pCols . " FROM `$this->table` WHERE `$this->pkName` = ?";
                $stmt = $this->con->prepare($sql);
                $stmt->bind_param("i", $parentLID);
                $stmt->execute();
                $result = $stmt->get_result();
                $stmt->close();
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $data = $row;
                    unset($data["langChild"]);
                    $data["parentLID"] = $parentLID;
                    $pType = $pType . "i";
                    $sql = "UPDATE `$this->table` SET " . implode(" = ? ,", explode(",", $pCols)) . " = ? " . " WHERE parentLID = ?";
                    $stmt = $this->con->prepare($sql);
                    $refs = array();
                    foreach ($data as $k => $v) {
                        $refs[] = &$data[$k];
                    }
                    array_unshift($refs, $pType);
                    call_user_func_array(array($stmt, 'bind_param'), $refs);
                    $stmt->execute();
                    $stmt->close();

                    if (!isset($whereSql) || $whereSql == "") {
                        $arrLC = array();
                        if ($row["langChild"] !== "")
                            $arrLC = json_decode($row["langChild"], true);

                        $arrLC[$langCode] = $id;
                        $langChild = json_encode($arrLC);
                        $sql = "UPDATE `$this->table` SET `langChild` = ? WHERE `$this->pkName` = ?";
                        $stmt = $this->con->prepare($sql);
                        $stmt->bind_param("si", $langChild, $parentLID);
                        $stmt->execute();
                        $stmt->close();
                    }
                }
                $result->close();
            }
        }
    }

    private function dbLogActionAddUpdate($actionType = 0)
    {
        global $MXSETTINGS;
        if (isset($MXSETTINGS["LOGACTIONDAYS"]) && $MXSETTINGS["LOGACTIONDAYS"] > 0) {
            $logDays = intval($MXSETTINGS["LOGACTIONDAYS"]);
            if (isset($MXSETTINGS["LOGIGNORETBL"]) && trim($MXSETTINGS["LOGIGNORETBL"]) !== "") {
                $arrTblSkip = explode(",", $MXSETTINGS["LOGIGNORETBL"]);
            }

            $arrTblSkip[] = "mx_x_log_action";
            $arrTblSkip[] ="mx_x_log_request";

            if (!in_array($this->table, $arrTblSkip)) {
                $tblName = $this->table;
                $pkName = $this->pkName;
                $pkValue = $this->insertID;
                $actionDate = date("Y-m-d H:i:s");
                $actionBy = 0;
                if (isAdminUser()) {
                    $actionBy = $_SESSION["MX"]['MXID'];
                } else if (isSiteUser()) {
                    if (isset($_SESSION[$MXSETTINGS["MXLOGINKEY"]]))
                        $actionBy = $_SESSION[$MXSETTINGS["MXLOGINKEY"]];
                }

                if ($actionBy > 0 || $actionBy == "SUPER") {
                    $flg = 0;
                    if ($actionType == 1) {
                        $pkValue = $this->updatedID;
                        $stmtC = $this->con->prepare("SELECT `pkValue` FROM `" . $this->pre . "x_log_action` WHERE `tblName`=? AND `pkName`=? AND `pkValue`=? AND actionType=? AND actionBy=?");
                        $stmtC->bind_param("ssiii", $tblName, $pkName, $pkValue, $actionType, $actionBy);
                        $stmtC->execute();
                        $result = $stmtC->get_result();
                        if (isset($result->num_rows) && $result->num_rows < 1) {
                            $flg = 1;
                        }
                        $stmtC->close();
                        $result->close();
                    }
                    if ($actionType == 0 || $flg == 1) {
                        $stmt = $this->con->prepare("INSERT INTO `" . $this->pre . "x_log_action` (actionBy, actionDate, tblName, pkName, pkValue, actionType) VALUES (?, ?, ?, ?, ?, ?)");
                    } else if ($this->affectedRows) {
                        $stmt = $this->con->prepare("UPDATE `" . $this->pre . "x_log_action` SET actionBy=?, actionDate=? WHERE `tblName`=? AND `pkName`=? AND `pkValue`=? AND actionType=?");
                    }

                    $stmt->bind_param("isssii", $actionBy, $actionDate, $tblName, $pkName, $pkValue, $actionType);
                    $stmt->execute();
                    $stmt->close();

                    $stmtC = $this->con->prepare("DELETE FROM " . $this->pre . "x_log_action WHERE actionDate < (NOW() - INTERVAL ? DAY)");
                    $stmtC->bind_param("i", $logDays);
                    $stmtC->execute();
                    $stmtC->close();
                }
            }
        }
    }
}
