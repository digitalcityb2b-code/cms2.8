<?php
function addJobtype()
{
    global $DB;
    $_POST["jobtypeTitle"] = cleanTitle($_POST["jobtypeTitle"]);
    $_POST["synopsis"]     = cleanTitle($_POST["synopsis"]);
    $_POST["seoUri"]       = makeSeoUri($_POST["jobtypeTitle"]);
    $_POST["xOrder"]       = intval($_POST["xOrder"]);

    $DB->table = $DB->pre . "jobtype";
    $DB->data  = $_POST;
    if ($DB->dbInsert()) {
        $jobtypeID = $DB->insertID;
        if ($jobtypeID) {
            saveMeta(array("metaValue" => $jobtypeID));
            setResponse(0, "id=$jobtypeID");
        }
    } else {
        setResponse(1);
    }
}

function updateJobtype()
{
    global $DB;
    $jobtypeID = intval($_POST["jobtypeID"]);
    $_POST["jobtypeTitle"] = cleanTitle($_POST["jobtypeTitle"]);
    $_POST["synopsis"]     = cleanTitle($_POST["synopsis"]);
    $_POST["seoUri"]       = makeSeoUri($_POST["jobtypeTitle"]);
    $_POST["xOrder"]       = intval($_POST["xOrder"]);

    $DB->table = $DB->pre . "jobtype";
    $DB->data  = $_POST;
    if ($DB->dbUpdate("jobtypeID=?", "i", array($jobtypeID))) {
        saveMeta(array("metaValue" => $jobtypeID));
        setResponse(0, "id=$jobtypeID");
    } else {
        setResponse(1);
    }
}

if (isset($_POST["xAction"])) {
    require_once("../../../core/core.inc.php");
    $MXRES = mxCheckRequest();
    if ($MXRES["err"] == 0) {
        switch ($_POST["xAction"]) {
            case "ADD":
                addJobtype();
                break;
            case "UPDATE":
                updateJobtype();
                break;
        }
    }
    echo json_encode($MXRES);
} else {
    if (function_exists("setModVars")) {
        setModVars(array(
            "TBL" => "jobtype",
            "PK"  => "jobtypeID"
        ));
    }
}
