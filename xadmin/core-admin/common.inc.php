<?php
function setTokenID()
{
    global $MXSETTINGS;
    if (isset($MXSETTINGS["TOKENID"]) && $MXSETTINGS["TOKENID"] != "") {
        $sesid = session_id();
        if (empty($sesid)) {
            session_start();
            $sesid = session_id();
        }
        $_SESSION["MX"][$MXSETTINGS["TOKENID"]] = $sesid;
    }
}
function isSiteUser()
{
    global $MXSETTINGS;
    if (isset($_SESSION[$MXSETTINGS["MXLOGINKEY"]]))
        $UID = $_SESSION[$MXSETTINGS["MXLOGINKEY"]];
    if (isset($UID) && ($UID > 0)) {
        return true;
    } else {
        return false;
    }
}

function isAdminUser()
{

    if (isset($_SESSION["MX"]['MXID']) && ($_SESSION["MX"]['MXID'] > 0 || $_SESSION["MX"]['MXID'] === "SUPER")) {
        return true;
    } else {
        return false;
    }
}

function loginAdminUser($userName = "", $userPass = "")
{
    global $DB, $MXADMIN;
    $flg = false;
    if ($userName && $userPass) {
        if ($userName == $MXADMIN["user"] && md5($userPass) == $MXADMIN["pass"]) {
            setTokenID();
            $_SESSION["MX"]['MXID'] = "SUPER";
            $_SESSION["MX"]['MXNAME'] = "Admin Portal";
            $_SESSION["MX"]['MXROLE'] = "SUPER";
            $arrT = getSetting("THEME");
            $_SESSION["MX"]['THEME'] = $arrT["THEME"];
            $_SESSION["MX"]['FONT'] = $$arrT["FONT"];
            $flg = true;
        } else {
            $DB->vals = array($userName, md5($userPass), 1, 1);
            $DB->types = "ssii";
            $DB->sql = "SELECT UR.displayName,UR.userID,UR.roleID,UR.userTheme,UR.userFont,UT.rolePage,UT.roleKey FROM `" . $DB->pre . "x_admin_user` AS UR"
                . " LEFT JOIN `" . $DB->pre . "x_admin_role` AS UT ON UR.roleID = UT.roleID"
                . " WHERE UR.userName=? AND UR.userPass=? AND UR.status=? AND UT.status=?";
            $DB->dbRow();
            if ($DB->numRows > 0) {
                setTokenID();
                $_SESSION["MX"]['MXID'] = $DB->row["userID"];
                $_SESSION["MX"]['MXNAME'] = $DB->row["displayName"];
                $_SESSION["MX"]['MXROLE'] = $DB->row["roleID"];
                $_SESSION["MX"]['MXROLEKEY'] = $DB->row["roleKey"];
                $_SESSION["MX"]['THEME'] = $DB->row["userTheme"];
                $_SESSION["MX"]['FONT'] = $DB->row["userFont"];
                $_SESSION["MX"]['DEFAULTPAGE'] = $DB->row["rolePage"];

                $DB->vals = array(date("Y-m-d H:i:s"), $DB->row["userID"]);
                $DB->types = "si";
                $DB->sql = "UPDATE " . $DB->pre . "x_admin_user SET dateLogin=? WHERE userID=?";
                $DB->dbQuery();
                $flg = true;
            }
        }
    }
    return $flg;
}

function saveMeta($params = array())
{
    global $MXMODNAME;
    $str = "";
    $metaTitle = "";
    $metaKeyword = "";
    $metaDesc = "";
    if (isset($_REQUEST["metaTitle"]) && is_string($_REQUEST["metaTitle"])) {
        $metaTitle = htmlspecialchars(trim($_REQUEST["metaTitle"]));
    }

    if (isset($_REQUEST["metaKeyword"]) && is_string($_REQUEST["metaKeyword"])) {
        $metaKeyword = htmlspecialchars(trim($_REQUEST["metaKeyword"]));
    }

    if (isset($_REQUEST["metaDesc"]) && is_string($_REQUEST["metaDesc"])) {
        $metaDesc = htmlspecialchars(trim($_REQUEST["metaDesc"]));
    }

    if (!isset($_REQUEST["metaType"]))
        $_REQUEST["metaType"] = 0;

    $defaults = array("metaKey" => $MXMODNAME, "metaValue" => 0, "metaType" => intval($_REQUEST["metaType"]), "metaTitle" => $metaTitle, "metaKeyword" => $metaKeyword, "metaDesc" => $metaDesc);
    $data = array_merge($defaults, $params);
    $str = '';
    extract($data);
    if (isset($metaKey) && $metaKey != "") {
        global $DB;
        if ($metaTitle != "" || $metaKeyword != "" || $metaDesc != "") {
            $DB->vals = array($metaKey, $metaValue, $metaType);
            $DB->types = "sss";
            $DB->sql = "SELECT metaID FROM `" . $DB->pre . "x_meta` WHERE `metaKey` = ? AND `metaValue` = ? AND `metaType` = ?";
            $DB->dbQuery();
            if ($DB->numRows > 0) {
                $DB->table = $DB->pre . "x_meta";
                $DB->data = $data;
                if ($DB->dbUpdate("metaKey=? AND metaValue=?", "ss", array($metaKey, $metaValue))) {
                    $str = "OK";
                }
            } else {
                $DB->table = $DB->pre . "x_meta";
                $DB->data = $data;
                if ($DB->dbInsert()) {
                    $str = "OK";
                }
            }
            resetAutoIncreament($DB->pre . "x_meta", "metaID");
        } else {
            $DB->vals = array($metaKey, $metaValue);
            $DB->types = "ss";
            $DB->sql = "DELETE FROM `" . $DB->pre . "x_meta` WHERE `metaKey` = ? AND `metaValue` = ?";
            $DB->dbQuery();
            resetAutoIncreament($DB->pre . "x_meta", "metaID");
            $str = "DEL";
        }
    }
    return $str;
}

function getAdminMenu()
{
    global $MXADMINMENU, $TPL;
    $str = "";
    if ($MXADMINMENU) {
        foreach ($MXADMINMENU as $k => $v) {
            if (isset($TPL->mAccess[$v["seoUri"]])) {
                $str .= '<li><a class="' . $v["class"] . '" href="' . ADMINURL . '/' . $v["dUri"] . '/" title="' . $v["menuTitle"] . '">' . $v["menuTitle"] . '</a></li>';
            }
        }
    }
    return $str;
}

function getAdminSMenu()
{
    global $DB, $TPL;
    $str = "";
    $strS = "";
    $DB->sql = "SELECT * FROM `" . $DB->pre . "x_admin_menu` WHERE status = 1 AND parentID = 0 AND hideMenu=0 ORDER BY xOrder ASC";
    $DB->dbRows();
    if ($DB->numRows > 0) {
        $main = $DB->rows;
        foreach ($main as $v) {
            $DB->vals = array($v['adminMenuID']);
            $DB->types = "i";
            $DB->sql = "SELECT * FROM `" . $DB->pre . "x_admin_menu` WHERE parentID = ? AND hideMenu=0 ORDER BY xOrder ASC";
            $DB->dbRows();
            $strT = "";
            $classM = "";
            $strS = "";
            if ($DB->numRows) {
                $sub = $DB->rows;
                foreach ($sub as $d) {
                    if ($TPL->mAccess[$d["seoUri"]]) {
                        $classL = "";
                        if ($TPL->pageUri == $d["seoUri"] . "-" . $TPL->pageType)
                            $classL = $classM = ' class="active"';

                        $strAdd = "";
                        if (in_array("add", $TPL->mAccess[$d["seoUri"]]) && $d["forceNav"] == "")
                            $strAdd = '<a href="' . ADMINURL . '/' . $d["seoUri"] . '-add/' . $d["params"] . '" class="add" title="Add New ' . $d["menuTitle"] . '"></a>';

                        $pgType = ($d["forceNav"] != "" ? $d["forceNav"] : "list");
                        $strT .= '<li' . $classL . '>' . $strAdd . '<a href="' . ADMINURL . '/' . $d["seoUri"] . '-' . $pgType . '/' . $d["params"] . '">' . $d["menuTitle"] . '</a></li>';
                    }
                }
                if ($strT) {
                    $strS = '<ul>' . $strT . '</ul>';
                    if ($TPL->pageUri == $v["seoUri"] . "-" . $TPL->pageType)
                        $classM = ' class="active"';

                    $pgType = ($v["forceNav"] != "" ? $v["forceNav"] : "list");
                    $str .= '<li' . $classM . '><a href="#" class="down-arrow"></a><a href="' . ADMINURL . '/' . $v["seoUri"] . '-' . $pgType . '/' . $v["params"] . '">' . $v["menuTitle"] . '</a>' . $strS . '</li>';
                }
            } else {
                if ($TPL->mAccess[$v["seoUri"]]) {
                    $strAdd = "";
                    $pgType = ($v["forceNav"] != "" ? $v["forceNav"] : "list");

                    if ($TPL->pageUri == $v["seoUri"] . "-list" || $TPL->pageUri == $v["seoUri"] . "-add" || $TPL->pageUri == $v["seoUri"] . "-edit")
                        $classM = ' class="active"';

                    //echo "\n\n".$TPL->pageUri.":".$v["seoUri"] . "-$pgType";    

                    if (in_array("add", $TPL->mAccess[$v["seoUri"]]) && $v["forceNav"] == "")
                        $strAdd = '<a href="' . ADMINURL . '/' . $v["seoUri"] . '-add/' . $v["params"] . '" class="add" title="Add New ' . $v["menuTitle"] . '"></a>';

                    $str .= '<li' . $classM . '>' . $strAdd . '<a href="' . ADMINURL . '/' . $v["seoUri"] . '-' . $pgType . '/' . $v["params"] . '">' . $v["menuTitle"] . '</a>' . $strS . '</li>';
                }
            }
        }
    }
    return $str;
}

function getPageNav($moreL = "", $moreR = "", $arrSkip = array(), $qParam = "")
{
    global $TPL, $MXPGMENU;
    $str = $strL = $strR = $mandatory = "";

    if ($MXPGMENU[$TPL->pageType] && count($TPL->access) > 0) {
        global $MXFORCENAV;
        if ($MXFORCENAV == "") {
            foreach ($MXPGMENU[$TPL->pageType] as $v) {
                if (!in_array($v, $arrSkip)) {
                    $flg = 0;
                    if ($v == "add") {
                        if (in_array("add", $TPL->access) && $TPL->pageType !== "view")
                            $flg = 1;
                    } else {
                        $flg = 1;
                    }
                    if ($flg == 1)
                        $str .= '<a href="' . ADMINURL . '/' . $TPL->modName . '-' . $v . '/' . $qParam . '" class="fa-' . $v . ' btn" title="' . ucfirst($v) . '"> ' . ucfirst($v) . '</a>';
                }
            }
        }

        if ($TPL->pageType == "trash" || $TPL->pageType == "list") {
            global $MXFRM, $MXTOTREC;
            if (isset($MXFRM) && !in_array("paging", $arrSkip))
                $strR .= getPaging($MXFRM->param);

            //$strR .= getPaging($MXFRM->param);

            if ((isset($MXFRM->where) || $MXTOTREC > 0) && !in_array("search", $arrSkip))
                $strR .= '<a href="#" class="fa-search btn search" title="Search"> Search</a>';

            $strR .= $str;

            if (!in_array("print", $arrSkip) && $MXTOTREC > 0)
                $strR .= '<a href="#" class="fa-print btn print" title="Print"> Print</a>';

            if (!in_array("export", $arrSkip) && $MXTOTREC > 0 && isset($_SESSION["MX"][$TPL->modName]["EXPCOLS"]) && isset($_SESSION["MX"][$TPL->modName]["EXPCOLS"]))
                $strR .= '<a href="#" class="fa-export btn export" title="Export"> Export</a>';

            if (!in_array("trash", $arrSkip))
                $strL =  getMAction("menu");
        }

        if (($TPL->pageType == "add" || $TPL->pageType == "edit") && (!in_array("add", $arrSkip) || !in_array("update", $arrSkip))) {

            if ($TPL->pageType == "edit")
                $btnName = "UPDATE";
            else
                $btnName = "SAVE";

            $mandatory = '<div class="mandatory">Fields with (<em>* </em>) are mandatory</div>';

            $save = "";
            if ($TPL->pageType !== "view")
                $save = '<a href="#" class="fa-save btn" rel="frmAddEdit"> ' . $btnName . ' </a>';

            $strR = $save . $str;
        }
    }

    if (trim($strL) != "" || trim($moreL) != "")
        $strL = '<div id="nav-left" class="nav-left">' . $strL . $moreL . '</div>';

    if (trim($strR) != "" || trim($moreR) != "")
        $strR = '<div class="nav-right" id="nav-right">' . $strR . $moreR . '</div>';

    $langCode = "";
    if (isset($_REQUEST["langCode"]))
        $langCode = htmlspecialchars(trim($_REQUEST["langCode"]));
    return '<div class="page-nav" id="page-nav">' . $strL . '<h1 class="pg-ttl">' . getLangFlag($langCode) . $TPL->tplTitle . '</h1>' . $mandatory . $strR . '</div>';
}

function getListTitle($arrCol = array(), $trash = true)
{
    $str = '';
    if (count($arrCol) > 0) {
        global $TPL, $MXDBLOG,$MXSETTINGS;
        if ($trash)
            $str = getMAction("top");

        $order = "asc";
        if (isset($_GET["order"]) && $_GET["order"] == "asc") {
            $order = "desc";
        }

        $params = "";
        if (isset($TPL->params)) {
            parse_str($TPL->params, $arrParams);
            unset($arrParams["orderBy"]);
            unset($arrParams["order"]);
            if (count($arrParams) > 0) {
                $params = "&" . http_build_query($arrParams, '', '&');
            }
        }
        if (isset($MXDBLOG) && $MXDBLOG && isset($MXSETTINGS["LOGACTIONDAYS"]) && $MXSETTINGS["LOGACTIONDAYS"] > 0) {
            $str .= '<th width="1%">LOG</th>';
        }

        foreach ($arrCol as $v) {
            $orderClass = "sort";
            if (isset($_GET["order"]) && $_GET["orderBy"] == $v[1] && $_GET["orderBy"] != "") {
                $orderClass = $order;
            }
            if (isset($v[4]) && $v[4] == 'nosort') {
                $str .= '<th' . $v[2] . '>' . $v[0] . '</th>';
            } else {
                $str .= '<th' . $v[2] . '><a class="' . $orderClass . '" href="?orderBy=' . $v[1] . '&order=' . $order . $params . '">' . $v[0] . '</a></th>';
            }
        }
    }
    return $str;
}

function getMAction($type = "mid", $id = 0, $trash = true)
{
    global $MXTOTREC;
    $str = "";
    if ($MXTOTREC > 0) {
        if ($trash) {
            global $TPL, $MXMACTION;
            $arrA = array_intersect($MXMACTION[$TPL->pageType], $TPL->access);
            if (count($arrA)) {
                if ($type) {
                    global $MXNOTRASHID;
                    if ($type == "top")
                        $str = '<th width="1%"><i class="chk"><input type="checkbox" class="chkAll" title="Select All" /><em></em></i></th>';
                    if ($type == "mid") {
                        if ((($id == $_SESSION["MX"]['MXID'] || $id == '1') && $TPL->modName == "admin-user") || in_array($id, $MXNOTRASHID))
                            $str = '<td align="center" width="1%">&nbsp;</td>';
                        else
                            $str = '<td align="center" width="1%"><i class="chk"><input type="checkbox" value="' . $id . '" /><em></em></i></td>';
                    }
                    if ($type == "menu") {
                        foreach ($arrA as $a)
                            $str .= '<a href="#" class="fa-trash-o btn ' . $a . ' action" rel="' . $a . '"> ' . strtoupper($a) . '</a>';
                    }
                }
            }
        }
        global $MXDBLOG,$MXSETTINGS;
        if ($type == "mid" && (isset($MXDBLOG) && $MXDBLOG && isset($MXSETTINGS["LOGACTIONDAYS"]) && $MXSETTINGS["LOGACTIONDAYS"] > 0)) {
            $str .= '<td align="center" width="1%"><a href="#" class="fa-history btn ico" title="Change History" rel="' . $id . '"></a></td>';
        }
    }
    return $str;
}

function getViewEditUrl($param = "", $val = "", $langC = "", $show = true, $view = true)
{
    global $TPL;
    $str = "";

    if ($param && $val && $TPL->pageType == "list" && $show == true) {
        $strE = "";
        $url = ADMINURL . '/' . $TPL->modName;
        $access = $TPL->mAccess[$TPL->modName];
        $strE = "";
        $strV = "";

        if (in_array("edit", $access)) {
            $strE = '<a href="' . $url . '-edit/?' . $param . '" class="edit" title="Edit"></a>';
        }
        if (in_array("view", $access) && $param != "" && $view == true) {
            $strV = '<a href="' . $url . '-view/?' . $param . '" class="view" title="View"></a>';
        }

        //----------------------------------------------------------------------
        global $MXSETTINGS;

        $classL = "";

        if ((!$TPL->modCore || $TPL->modName == "menu") && $MXSETTINGS["MULTILINGUAL"] == "1") {
            global $MXLANGS;
            if (count($MXLANGS) > 0) {
                $classL = " lang";
                $arrChilds = array();

                if (isset($langC) && $langC !== "")
                    $arrChilds = json_decode($langC, true);

                parse_str($param, $arrP);
                $pgType = "-edit";
                foreach ($MXLANGS as $v) {
                    if ($v["langPrefix"] !== $MXSETTINGS["LANGDEFAULT"]) {
                        $pgType = "-add/";
                        $lcode = "?langCode=" . $v["langPrefix"];
                        $id = "&parentLID=" . $arrP["id"];
                        $img = '<img src="' . UPLOADURL . '/language/' . $v["imageName"] . '" alt="' . $v["langName"] . '" title="' . $v["langName"] . '" />';
                        if (array_key_exists($v["langPrefix"], $arrChilds)) {
                            $id = "&id=" . $arrChilds[$v["langPrefix"]] . $id;
                            $pgType = "-edit/";
                            $strV .= '<a href="' . $url . "-view/" . $lcode . $id . '"  title="' . $v["langName"] . '">' . $img . '</a>';
                        }

                        $strE .= '<a href="' . $url . $pgType . $lcode . $id . '"  title="' . $v["langName"] . '">' . $img . '</a>';
                    }
                }
            }
        }
        $str = '<div class="veiw-edit' . $classL . '">' . $val
            . '<div class="ve-wrap">'
            . '<div class="edit">' . $strE . '</div>'
            . '<div class="view">' . $strV . '</div>'
            . '</div>'
            . '</div>';
    } else {
        $str = $val;
    }
    return $str;
}

function mxgetThemes()
{
    global $MXSETTINGS, $MXTHEMES;
    $str = "";
    foreach ($MXTHEMES as $k => $v) {
        $active = "";
        if ($MXSETTINGS["THEME"] == $v)
            $active = ' active';
        $str .= '<a class="' . $v . $active . '" href="#" title="' . $v . '">' . $k . '</a>';
    }
    return $str;
}

function mxgetFonts()
{
    global $MXSETTINGS, $MXFONTS;
    $str = "";
    foreach ($MXFONTS as $k => $v) {
        $active = "";
        if ($MXSETTINGS["FONT"] == $v)
            $active = ' active';
        $str .= '<a class="' . $v . $active . '" href="#" title="' . $v . '">' . $k . '</a>';
    }
    return $str;
}

function mxGetMetaArray($metaKey = "", $metaValue = 0, $metaType = 0)
{
    $arr = array("metaTitle" => "", "metaKeyword" => "", "metaDesc" => "");
    if ($metaKey) {
        global $DB;
        $DB->vals = array($metaKey, $metaValue, $metaType);
        $DB->types = "sss";
        $DB->sql = "SELECT * FROM `" . $DB->pre . "x_meta` WHERE `metaKey` = ? AND `metaValue`=? AND metaType=?";
        $d = $DB->dbRow();
        if ($DB->numRows > 0)
            $arr = $d;
    }
    return $arr;
}
