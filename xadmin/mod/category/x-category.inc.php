<?php
function getParentSeouri($parentID = 0)
{
    global $DB;
    $str = "";
    $parentID = intval($parentID);
    if ($parentID) {
        $DB->vals = array($parentID);
        $DB->types = "i";
        $DB->sql = "SELECT seoUri FROM `" . $DB->pre . "category` WHERE categoryID=?";
        $d = $DB->dbRow();
        if ($d["seoUri"])
            $str = $d["seoUri"];
    }
    return $str;
}

function getCatSeoUri($titleCol = "", $parentID = 0)
{
    $arrSeoUri = array();
    if ($parentID > 0)
        $arrSeoUri[] = getParentSeouri($parentID);
    if (isset($titleCol) && $titleCol != "")
        $arrSeoUri[] = makeSeoUri($titleCol);
    return implode("/", $arrSeoUri);
}

function addCategory()
{
    global $DB, $TPL;
    $_POST["seoUri"] = getCatSeoUri($_POST["categoryTitle"], $_POST["parentID"]);
    $_POST["imageName"] = mxGetFileName("imageName");
    $_POST["categoryTitle"] = cleanTitle($_POST["categoryTitle"]);
    $_POST["synopsis"] = cleanTitle($_POST["synopsis"]);
    $_POST["xOrder"] = intval($_POST["xOrder"]);
    $DB->table = $DB->pre . "category";
    $DB->data = $_POST;
    if ($DB->dbInsert()) {
        $categoryID = $DB->insertID;
        if ($categoryID) {
            saveMeta(array("metaValue" => $categoryID));
            setResponse(0, "id=$categoryID");
        }
    } else {
        setResponse(1);
    }
}

function updateCategory()
{
    global $DB;
    $categoryID = intval($_POST["categoryID"]);
    $_POST["seoUri"] = getCatSeoUri($_POST["categoryTitle"], $_POST["parentID"]);
    $_POST["imageName"] = mxGetFileName("imageName");
    $_POST["categoryTitle"] = cleanTitle($_POST["categoryTitle"]);
    $_POST["synopsis"] = cleanTitle($_POST["synopsis"]);
    $_POST["xOrder"] = intval($_POST["xOrder"]);
    $DB->table = $DB->pre . "category";
    $DB->data = $_POST;

    if ($DB->dbUpdate("categoryID=?", "i", array($categoryID))) {
        if (file_exists(ADMINPATH . "/mod/menu")) {
            $DB->vals = array($_POST["seoUri"], $_POST["oldUri"], "category");
            $DB->types = "sss";
            $DB->sql = "UPDATE " . $DB->pre . "x_menu SET seoUri=? WHERE seoUri=? AND menuType=?";
            $DB->dbQuery();
        }
        saveMeta(array("metaValue" => $categoryID));
        setResponse(0, "id=$categoryID");
    } else {
        setResponse(1);
    }
}

function getCatTemplates()
{
    global $TPL;
    $arr = array();
    if ($dir = @opendir(SITEPATH . "/mod/category/")) {
        $skMod = array("x-category.inc.php", "x-category.php", "x-detail.php", ".DS_Store");
        while (false !== ($file = readdir($dir))) {
            if (!is_dir($file) && !in_array($file, $skMod)) {
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if ($ext == "php") {
                    $arr[$file] = $file;
                }
            }
        }
    }
    return $arr;
}

if (isset($_POST["xAction"])) {
    require_once("../../../core/core.inc.php");
    $MXRES = mxCheckRequest();
    if ($MXRES["err"] == 0) {
        switch ($_POST["xAction"]) {
            case "ADD":
                addCategory();
                break;
            case "UPDATE":
                updateCategory();
                break;
            case "mxDelFile":
                $param = array("dir" => "category", "tbl" => "category", "pk" => "categoryID");
                mxDelFile(array_merge($_REQUEST, $param));
                break;
        }
    }
    echo json_encode($MXRES);
} else {
    if(function_exists("setModVars")) setModVars(array("TBL" => "category", "PK" => "categoryID", "UDIR" => array("imageName" => "category", "categoryDelightboxImage" => "category_delightbox_slider")));
}
