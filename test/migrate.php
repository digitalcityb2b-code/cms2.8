<?php
require_once("../core/core.inc.php");
$arrColsT = array("dateAdded", "dateModified", "addedBy", "modifiedBy");
$arrColsR = array("actionDate", "actionDate", "actionBy", "actionBy");
//$arrTables = array();
function migrateAllTable($deleteCols = 0)
{
    global $DB;
    $arrTbl = mxGetAllTables();
    foreach ($arrTbl as $tblName) {
        migrateTable($tblName, $deleteCols);
    }
}


function migrateTable($tblName = "", $deleteCols = 0)
{
    global $DB, $arrColsT;
    $DB->sql = "DESCRIBE " . $tblName;
    $tCols = $DB->dbRows();
    if ($DB->numRows > 0) {
        $arrCols = array();
        foreach ($tCols as $d) {
            $fldName = $d["Field"];
            if ($d["Key"] == "PRI")
                $pkName = $fldName;

            if (in_array($fldName, $arrColsT)) {
                $arrCols[] = $fldName;
            }
        }
        if (count($arrCols) > 0) {
            migrateTableData($tblName, $pkName, $arrCols);
            if ($deleteCols == 1) {
                foreach ($arrCols as $col) {
                    $DB->sql = "ALTER TABLE $tblName DROP COLUMN $col";
                    //echo "\n" . $DB->sql;
                    $DB->dbQuery();
                }
            }
        }
    }
}

function addUpdateData($tblName = "", $pkName = "", $pkValue = "", $actionBy = 0, $actionDate = "", $actionType = 0)
{
    global $DB;
    $DB->sql = "SELECT `logActionID` FROM `mx_x_log_action` WHERE `tblName`='$tblName' AND `pkName`='$pkName' AND `pkValue`=$pkValue AND actionBy=$actionBy AND actionType=$actionType";
    //echo "\n" . $DB->sql;
    $DB->dbQuery();
    if ($DB->numRows < 1) {
        //echo "\nINSERT CALLED";
        $DB->types = "isssii";
        $DB->vals = array($actionBy, $actionDate, $tblName, $pkName, $pkValue, $actionType);
        $DB->sql = "INSERT INTO `" . $DB->pre . "x_log_action` (actionBy, actionDate, tblName, pkName, pkValue, actionType) VALUES (?, ?, ?, ?, ?, ?)";
        //$DB->showSql();
        $DB->dbQuery();
    }
}

function migrateTableData($tblName = "", $pkName = "", $arrCols = array())
{
    global $DB;
    $DB->sql = "SELECT $pkName," . implode(",", $arrCols) . " FROM $tblName";
    //echo "\n" . $DB->sql;
    $data = $DB->dbRows();
    if ($DB->numRows > 0) {
        foreach ($data as $d) {
            $actionBy = 0;
            $actionDate = "";
            $pkValue = $d[$pkName];

            $flg = 0;
            if (isset($d["dateAdded"]) && !is_null($d["dateAdded"])) {
                $actionType = 0;
                $actionDate = $d["dateAdded"];
                $flg = 1;
                if (isset($d["addedBy"]) && intval($d["addedBy"]) > 0) {
                    $actionBy = $d["addedBy"];
                }
            }

            if ($flg == 1)
                addUpdateData($tblName, $pkName, $pkValue, $actionBy, $actionDate, $actionType);

            $flg = 0;
            if (isset($d["dateModified"]) && !is_null($d["dateModified"]) && $d["dateAdded"] !== $d["dateModified"]) {
                $actionType = 1;
                $actionDate = $d["dateModified"];
                $flg = 1;
                if (isset($d["modifiedBy"]) && intval($d["modifiedBy"]) > 0) {
                    $actionBy = $d["modifiedBy"];
                }
            }

            if ($flg == 1)
                addUpdateData($tblName, $pkName, $pkValue, $actionBy, $actionDate, $actionType);
        }
    }
}

migrateAllTable(1);// for all tables
//migrateTable("mx_x_admin_menu", 1); // for single table
