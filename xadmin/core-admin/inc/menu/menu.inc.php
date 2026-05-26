<?php

function getMenuTitles()
{
    global $MXCOLS, $MXDBLOG, $MXSETTINGS;
    $str = '<ul class="menu-title">';
    foreach ($MXCOLS as $v) {
        $str .= '<li' . $v[2] . '>' . $v[0] . '</li>';
    }
    if (isset($MXDBLOG) && $MXDBLOG && isset($MXSETTINGS["LOGACTIONDAYS"]) && $MXSETTINGS["LOGACTIONDAYS"] > 0) {
        $str .= '<li class="item center" style="flex:0 0 50px">Log</li>';
    }
    $str .= '</ul>';
    return $str;
}

function getMenuRow($arr = array("data" => array(), "pkName" => "", "imgCol" => ""))
{
    global $MXCOLS, $MXDBLOG, $MXSETTINGS;
    $str = '';
    foreach ($MXCOLS as $v) {
        $strNm = '';
        if (isset($v[3])) {
            $strNm = getViewEditUrl("id=" . $arr["data"][$arr["pkName"]], $arr["data"][$v[1]]);
        } else {
            $strNm =  $arr["data"][$v[1]];
        }

        if (isset($arr["imgCol"]) && $v[1] == $arr["imgCol"]) {
            $arrFile = explode(",", $arr["data"][$v[1]]);
            $strNm = getFile(array("path" => "menu/" . $arrFile[0], "title" => "Menu Image"));
        }

        $str .= '<div' . $v[2] . '>' . $strNm . '</div>';
    }
    if (isset($MXDBLOG) && $MXDBLOG && isset($MXSETTINGS["LOGACTIONDAYS"]) && $MXSETTINGS["LOGACTIONDAYS"] > 0) {
        $str .= '<div class="item center" style="flex:0 0 50px"><a href="#" class="fa-history btn ico" title="Change History" rel="' . $arr["data"][$arr["pkName"]] . '"></a></div>';
    }

    return '<div class="drag">' . $str . '</div>';
}


function buildMenu($arr = array("arrMenu" => array(), "pkName" => "", "class" => "", "imgCol" => ""))
{
    if (!isset($arr["class"]))
        $arr["class"] = "";

    if (!isset($arr["imgCol"]))
        $arr["imgCol"] = "";

    $str = '<ul' . $arr["class"] . '>';
    foreach ($arr["arrMenu"] as $data) {
        $str .= '<li id="menu-' . $data[$arr["pkName"]] . '">';
        $str .= getMenuRow(array("data" => $data, "pkName" => $arr["pkName"], "imgCol" => $arr["imgCol"]));
        if (!empty($data['childs'])) {
            $str .= buildMenu(array("arrMenu" => $data['childs'], "pkName" => $arr["pkName"], "imgCol" => $arr["imgCol"]));
        }
        $str .= '</li>';
    }
    $str .= '</ul>';

    return $str;
}

function updateAdminMenuOrder()
{
    if (isset($_POST["modName"])) {
        $mod = htmlspecialchars(trim($_POST["modName"]));
        $table = trim($_SESSION["MX"][$mod]["TBL"]);
        $pkName = trim($_SESSION["MX"][$mod]["PK"]);
        if (isset($_POST["menu"]) && count($_POST["menu"]) > 0) {
            global $DB;
            $xOrder = 0;
            foreach ($_POST["menu"] as $pkVal => $parentID) {
                $xOrder++;
                $DB->table = $DB->pre . $table;
                $DB->data = array("parentID" => intval($parentID), "xOrder" => $xOrder);
                if ($DB->dbUpdate("$pkName=?", "i", array($pkVal))) {
                    setResponse(0, "id=$pkVal");
                }
            }
        } else {
            setResponse(1);
        }
    }
}

if (isset($_POST["xAction"])) {
    require_once("../../../../core/core.inc.php");
    $MXRES = mxCheckRequest();
    if ($MXRES["err"] == 0) {
        switch ($_POST["xAction"]) {
            case "updateAdminMenuOrder":
                updateAdminMenuOrder();
                break;
        }
    }
    echo json_encode($MXRES);
}
