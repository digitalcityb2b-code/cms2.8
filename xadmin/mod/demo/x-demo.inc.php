<?php

function addDemo()
{
    global $DB;

    if (isset($_POST["mxcheckbox"]) || trim($_POST["mxcheckbox"]) != "")
        $_POST["mxcheckbox"] = implode(",", $_POST["mxcheckbox"]);

    if (!isset($_POST["mxcheckboxs"]) || trim($_POST["mxcheckboxs"]) === "")
        $_POST["mxcheckboxs"] = 0;

    $_POST["seoUri"] = makeSeoUri($_POST["mxtext"]);
    $_POST["mxfile"] = mxGetFileName("mxfile");
    $_POST["mxfileP"] = mxGetFileName("mxfileP");

    $DB->table = $DB->pre . "demo";
    $DB->data = $_POST;
    if ($DB->dbInsert()) {
        $demoID = $DB->insertID;
        if ($demoID) {
            saveMeta(array("metaValue" => $demoID));
            addDemoDetail($demoID);
            setResponse(0, "id=$demoID");
        }
    } else {
        setResponse(1);
    }
}

function updateDemo()
{
    global $DB;
    //print_r($_POST);
    $demoID = intval($_POST["demoID"]);

    if (isset($_POST["mxcheckbox"]) || trim($_POST["mxcheckbox"]) != "")
        $_POST["mxcheckbox"] = implode(",", $_POST["mxcheckbox"]);

    if (!isset($_POST["mxcheckboxs"]) || trim($_POST["mxcheckboxs"]) === "")
        $_POST["mxcheckboxs"] = 0;

    $_POST["seoUri"] = makeSeoUri($_POST["mxtext"]);
    $_POST["mxfile"] = mxGetFileName("mxfile");
    $_POST["mxfileP"] = mxGetFileName("mxfileP");

    $DB->table = $DB->pre . "demo";
    $DB->data = $_POST;
    if ($DB->dbUpdate("demoID=?", "i", array($demoID))) {
        saveMeta(array("metaValue" => $demoID));
        print_r($_POST["demoDID"]);
        if (isset($_POST["demoDID"]) && count($_POST["demoDID"]) > 0) {
            $arrDemoDID = array_filter($_POST["demoDID"]);
            if (count($arrDemoDID) > 0) {
                $strDemoDID = implode(",", $arrDemoDID);
                $DB->vals = array($demoID, $strDemoDID);
                $DB->types = "is";
                $DB->sql = "SELECT fileG,imageG FROM " . $DB->pre . "demo_detail WHERE demoID=? AND demoDID NOT IN(?)";
                echo "\nSELECT fileG,imageG FROM " . $DB->pre . "demo_detail WHERE demoID=$demoID AND demoDID NOT IN($strDemoDID)";
                $dr = $DB->dbRows();
                foreach ($dr as $d) {
                    //                    if (isset($d["fileG"])) {
                    //                        $arrFl = explode(",", $d["fileG"]);
                    //                        foreach ($arrFl as $fl) {
                    //                            mxDeleteFile(UPLOADDIR . "/demo_detail/", $fl);
                    //                        }
                    //                    }

                    if (isset($d["imageG"])) {
                        $arrFl = explode(",", $d["imageG"]);
                        foreach ($arrFl as $fl) {
                            //mxDeleteFile(UPLOADDIR . "/demo_detail/", $fl);
                        }
                    }
                }
            }

            $DB->vals = array($demoID);
            $DB->types = "i";
            $DB->sql = "DELETE FROM " . $DB->pre . "demo_detail WHERE demoID=?";
            $DB->dbQuery();
        }

        addDemoDetail($demoID);
        setResponse(0, "id=$demoID");
    } else {
        setResponse(1);
    }
}

function addDemoDetail($demoID = 0)
{
    if ($demoID) {
        global $DB, $MXRES;
        if (isset($_POST["demoDID"]) && count($_POST["demoDID"]) > 0) {
            for ($k = 0; $k < count($_POST["demoDID"]); $k++) {
                $fileG = "";
                $imageG = "";
                $validationG = array();

                if (isset($_POST['validationG'][$k]))
                    $validationG = implode(',', $_POST['validationG'][$k]);

                $arrIn = array(
                    "demoID" => $demoID,
                    "orderG" => $_POST["orderG"][$k],
                    "titleG" => $_POST["titleG"][$k],
                    "typeG" => $_POST["typeG"][$k],
                    "validationG" => $validationG,
                    "dateG" => $_POST["dateG"][$k],
                    "genderG" => $_POST["genderG"][$k]
                );

                if(isset($_POST["demoDID"][$k]) && intval($_POST["demoDID"][$k]) > 0)
                    $arrIn["demoDID"] = $_POST["demoDID"][$k];
                
                $arrIn["fileG"] = mxGetFileName("fileG", $k);
                $arrIn["imageG"] = mxGetFileName("imageG", $k);

                $DB->table = $DB->pre . "demo_detail";
                $DB->data = $arrIn;
                $DB->dbInsert();
            }
        }
    }
}

function getAutocomplete()
{
    $json = array();

    for ($i = 0; $i < 5; $i++) {
        $json[] = array('value' => "Display Value " . $i, 'label' => "Selectable Value" . $i);
    }
    return json_encode($json);
}

function getAutocomplete2()
{
    $json = array();
    $arr = array();
    for ($i = 0; $i < 5; $i++) {
        $arr["mxtextarea"] = "Response text for text area: " . $i;
        $arr["mxselectNB"] = $i;
        $arr["acHidden"] = "hidden" . $i;
        $json[] = array('value' => "Display Value " . $i, 'label' => "Selectable Value" . $i, 'data' => $arr);
    }
    return json_encode($json);
}

function getAutocomplete3()
{
    $json = array();
    for ($i = 0; $i < 5; $i++) {
        $json[] = array('value' => "Display Value " . $i, 'label' => "Selectable Value" . $i, 'data' => '<img src="http://localhost/cms2.3/core/image.inc.php?path=demo/my_photo-1.png&amp;w=50&amp;h=50" alt="aaaaaaa"><span>TITLE TO SHOW</span><input type="hidden" name="sampleHidden[]" value="' . $i . '">');
    }
    return json_encode($json);
}

function getAutocomplete4()
{
    $json = array();
    for ($i = 0; $i < 5; $i++) {
        $json[] = array('value' => "Display Value " . $i, 'label' => "Selectable Value" . $i, 'data' => '<span>TITLE TO SHOW ' . $i . '</span><input type="hidden" name="sampleHidden[]" value="' . $i . '">');
    }
    return json_encode($json);
}
if (isset($_POST["xAction"])) {
    require_once("../../../core/core.inc.php");
    $MXRES = mxCheckRequest();
    if ($MXRES["err"] == 0) {
        switch ($_POST["xAction"]) {
            case "ADD":
                addDemo();
                break;
            case "UPDATE":
                updateDemo();
                break;
            case 'getAutocomplete':
                echo getAutocomplete();
                exit;
                break;
            case 'getAutocomplete2':
                echo getAutocomplete2();
                exit;
                break;
            case 'getAutocomplete3':
                echo getAutocomplete3();
                exit;
                break;
            case 'getAutocomplete4':
                echo getAutocomplete4();
                exit;
                break;
            case "mxDelFile":
                $params = array();
                if ($_REQUEST["fld"] == "mxfile" || $_REQUEST["fld"] == "mxfileP") {
                    $param = array("dir" => "demo", "tbl" => "demo", "pk" => "demoID");
                }
                if ($_REQUEST["fld"] == "fileG" || $_REQUEST["fld"] == "imageG") {
                    $param = array("dir" => "demo_detail", "tbl" => "demo_detail", "pk" => "demoDID");
                }
                mxDelFile(array_merge($_REQUEST, $param));
                break;
        }
    }
    //print_R($MXRES);
    echo json_encode($MXRES);
} else { // Following all required
    if(function_exists("setModVars")) setModVars(array("TBL" => "demo", "PK" => "demoID", "UDIR" => array("mxfile" => "demo", "fileG" => "demo_detail", "imageG" => "demo_detail")));
}
