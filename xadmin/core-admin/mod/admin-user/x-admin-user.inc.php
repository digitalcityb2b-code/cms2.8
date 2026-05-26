<?php
function addUser() {
    global $DB, $MXRES;
    $_POST["seoUri"] = makeSeoUri($_POST["displayName"]);
    $_POST["imageName"] = mxGetFileName("imageName");
    $_POST["userPass"] = md5($_POST["userPass"]);
    $DB->table = $DB->pre . "x_admin_user";
    $DB->data = $_POST;
    if ($DB->dbInsert()) {
        $userID = $DB->insertID;
        setResponse(0, "id=$userID");
    } else {
        setResponse(1);
    }
}

function updateUser() {
    global $DB, $MXRES;
    //$_POST["seoUri"] = makeSeoUri($_POST["displayName"]);
    $_POST["imageName"] = mxGetFileName("imageName");
    if ($_POST["userPass"])
        $_POST["userPass"] = md5($_POST["userPass"]);
    else
        unset($_POST["userPass"]);
    $userID = intval($_POST["userID"]);

    $DB->table = $DB->pre . "x_admin_user";
    $DB->data = $_POST;
    if ($DB->dbUpdate("userID='$userID'")) {
        setResponse(0, "id=$userID");
    } else {
        setResponse(1);
    }
}

if (isset($_POST["xAction"])) {
    require_once( "../../../../core/core.inc.php" );
    $MXRES = mxCheckRequest();
    if ($MXRES["err"] == 0) {
        switch ($_POST["xAction"]) {
            case "ADD":
                addUser();
                break;
            case "UPDATE":
                updateUser();
                break;
            case "mxDelFile":
                $param = array("dir" => "x_admin_user", "tbl" => "x_admin_user", "pk" => "userID");
                mxDelFile(array_merge($_REQUEST,$param));
                break;
        }
    }
    echo json_encode($MXRES);
} else {
     if(function_exists("setModVars")) setModVars(array("TBL" => "x_admin_user", "PK" => "userID", "UDIR" => array("imageName" => "admin_user")));
}
