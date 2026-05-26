<?php
function getArrayxSiteMods($modDir = "", $arr = array(),$ptype=0)
{
    $path = SITEPATH . "/$modDir";
    if ($dir = @opendir($path . "/")) {
        while (false !== ($file = readdir($dir))) {
            if (!in_array($file, array(".", "..", "inc", ".DS_Store"))) {
                if($ptype === 1){
                    $relPath = str_replace(SITEPATH . "/", "", $path . "/" . $file);
                } else if($ptype === 2){
                    $relPath = $path . "/" . $file;
                } else {
                    $relPath = str_replace(SITEPATH . "/$modDir/", "", $path . "/" . $file);
                }

                $type = 0;

                if (is_file($path . "/" . $file)) {

                    $type = 1;
                    if (startsWith("x-", $file) && endsWith(".php", $file) && !endsWith("inc.php", $file) && $file != 'x-detail.php') {
                        $arrDirname = explode("/", pathinfo($path . "/" . $file, PATHINFO_DIRNAME));
                        $dirname = end($arrDirname);
                        if ($file != "x-" . $dirname . ".inc.php" && $file != "x-" . $dirname . ".php")
                            $relPath = preg_replace(array("/x-/", "/.php/"), "", $relPath, 1);
                        else
                            $relPath = "";
                    } else
                        $relPath = "";
                }
                if ($relPath) {
                    $arr[$relPath] = $type;
                    if (is_dir($path . "/" . $file))
                        $arr = getArrayMods($modDir . "/" . $file, $arr,$ptype);
                }
            }
        }
        closedir($dir);
    }
    return $arr;
}


function addTemplate()
{
    global $MXRES, $DB;
    $DB->sql = "TRUNCATE `" . $DB->pre . "x_template`";
    $DB->dbQuery();
    $MXRES["err"] = 1;
    $MXRES["msg"] = "Sorry! nothing to add...";
    $MXRES["data"] = array();
    if (count($_POST["seoUri"]) > 0) {
        
        $arrUsedID = array();
        foreach ($_POST["seoUri"] as $modDir => $v) {
            
            foreach ($v as $k => $val) {
                //echo "seoUri:".$modDir.":".$k."\n";
                //print_r($val);
                $arrIn = array();
                $templateIDO = 0;
                if (isset($_POST["templateID"][$modDir][$k]) && $_POST["templateID"][$modDir][$k] > 0) {
                    if (!in_array($_POST["templateID"][$modDir][$k], $arrUsedID)) {
                        $arrIn["templateID"] = $_POST["templateID"][$modDir][$k];
                    } else {
                        $templateIDO = $_POST["templateID"][$modDir][$k];
                    }
                }

                if ($_POST["modType"][$modDir][$k] == 0) {
                    if ($_POST["tblMaster"][$modDir][$k] != "" && $_POST["pkMaster"][$modDir][$k] != "") {
                        $arrIn["tblMaster"] = $_POST["tblMaster"][$modDir][$k];
                        $arrIn["pkMaster"] = $_POST["pkMaster"][$modDir][$k];
                        $arrIn["metaKey"] = trim($_POST["metaKey"][$modDir][$k]);
                    }
                } else {
                    if (trim($_POST["metaTitle"][$modDir][$k]) != "") {
                        $arrIn["metaKey"] = trim($_POST["metaKey"][$modDir][$k]);
                        $metaKeyword = $metaDesc = "";
                        if (trim($_POST["metaKeyword"][$modDir][$k]) != "") {
                            $metaKeyword = trim($_POST["metaKeyword"][$modDir][$k]);
                        }
                        if (trim($_POST["metaDesc"][$modDir][$k]) != "") {
                            $metaDesc = trim($_POST["metaDesc"][$modDir][$k]);
                        }
                        saveMeta(array("metaKey" => trim($_POST["metaKey"][$modDir][$k]), "metaTitle" => trim($_POST["metaTitle"][$modDir][$k]), "metaKeyword" => $metaKeyword, "metaDesc" => $metaDesc));
                    }
                }

                //print_r($arrIn);

                if (count($arrIn) > 0) {
                    $arrIn["metaKeyD"] = trim($_POST["metaKeyD"][$modDir][$k]);
                    $arrIn["seoUri"] = $_POST["seoUri"][$modDir][$k];
                    $arrIn["modType"] = $_POST["modType"][$modDir][$k];
                    $arrIn["modDir"] = $modDir;
                    $arrIn["titleMaster"] = $_POST["titleMaster"][$modDir][$k];
                    $arrIn["tplFileCol"] = $_POST["tplFileCol"][$modDir][$k];
                    $arrIn["tblDetail"] = $_POST["tblDetail"][$modDir][$k];
                    $arrIn["pkDetail"] = $_POST["pkDetail"][$modDir][$k];
                    $arrIn["titleDetail"] = $_POST["titleDetail"][$modDir][$k];
                    $arrIn["xOrder"] = $_POST["xOrder"][$modDir][$k];
                    //print_r($arrIn);
                    $DB->table = $DB->pre . "x_template";
                    $DB->data = $arrIn;
                    if ($DB->dbInsert()) {
                        $templateID = $DB->insertID;
                        $arrUsedID[] = $templateID;
                        if ($templateIDO > 0 && $templateIDO != $templateID) {
                            $DB->vals = array($templateID, $templateIDO);
                            $DB->types = "ii";
                            $DB->sql = "UPDATE " . $DB->pre . "x_menu SET templateID = ? WHERE templateID = ?";
                        }

                        $MXRES["err"] = 0;
                        $MXRES["msg"] = "Temalate and meta settings added successfully...";
                    }
                }
            }
        }
    }
}

if (isset($_POST["xAction"])) {
    require_once("../../../../core/core.inc.php");
    $MXRES = mxCheckRequest();
    if ($MXRES["err"] == 0) {
        //print_r($_REQUEST); exit;
        switch ($_POST["xAction"]) {
            case "addTemplate":
                addTemplate();
                break;
            case 'getTableFields':
                $arr = getTableFields($DB->pre . $_REQUEST["table"]);
                if (count($arr) > 0) {
                    $MXRES["err"] = 0;
                    $MXRES["data"] = getArrayDD($arr);
                }
                break;
        }
    }
    echo json_encode($MXRES);
} else {
     if(function_exists("setModVars")) setModVars(array("TBL" => "x_template", "PK" => "templateID"));
}
