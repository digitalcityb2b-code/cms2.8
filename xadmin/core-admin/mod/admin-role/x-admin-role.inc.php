<?php

function getAccess($roleID = 0) {
    $arr = array();
    global $DB;
    if ($roleID) {
        $DB->types = "i";
        $DB->vals = array($roleID);
        $DB->sql = "SELECT * FROM `" . $DB->pre . "x_admin_role_access` WHERE roleID=?";
        $S = $DB->dbRows();
        foreach ($S as $v)
            $arr[$v["adminMenuID"]] = json_decode($v["accessType"]);
    }
    return $arr;
}

function addUserAccess($roleID = 0) {
    global $DB;
    if (isset($_POST["access"])) {
        $DB->table = $DB->pre . "x_admin_role_access";
        foreach ($_POST["access"] as $adminMenuID => $v) {
            if ($v) {
                $DB->data = array("roleID" => $roleID, "adminMenuID" => $adminMenuID, "accessType" => json_encode($v));
                $DB->dbInsert();
            }
        }
    }
}

function addAdminRole() {
    global $DB;
    resetAutoIncreament($DB->pre . "x_admin_role", "roleID");
    $DB->table = $DB->pre . "x_admin_role";
    $DB->data = array("roleKey" => $_POST["roleKey"], "roleName" => $_POST["roleName"], "roleEmail" => $_POST["roleEmail"], "rolePage" => $_POST["rolePage"]);
    if ($DB->dbInsert()) {
        $roleID = $DB->insertID;
        if ($roleID) {
            addUserAccess($roleID);
            setResponse(0, "id=$roleID");
        }
    } else {
        setResponse(1);
    }
}

function updateAdminRole() {
    global $DB, $TPL;
    resetAutoIncreament($DB->pre . "x_admin_role", "roleID");
    $roleID = intval($_POST["roleID"]);
    $DB->table = $DB->pre . "x_admin_role";
    $DB->data = array("roleKey" => $_POST["roleKey"], "roleName" => $_POST["roleName"], "roleEmail" => $_POST["roleEmail"], "rolePage" => $_POST["rolePage"]);

    if ($DB->dbUpdate("roleID=?",'i',array($roleID))) {
        if ($roleID) {
            $whereR = '';
            $DB->vals = array($roleID);
            $DB->types = "i";
            if ($_SESSION["MX"]['MXID'] != "SUPER") {
                $whereR = ' AND adminMenuID < ?';
                array_push($DB->vals,"100000");
                $DB->types .= "i";
            }
            
            $DB->sql = "DELETE FROM `" . $DB->pre . "x_admin_role_access` WHERE roleID=? $whereR";
            $DB->dbQuery();
            addUserAccess($roleID);
            setResponse(0, "id=$roleID");
        } else {
            setResponse(1);
        }
    }
}

if (isset($_POST["xAction"])) {

    require_once( "../../../../core/core.inc.php" );
    $MXRES = mxCheckRequest();
    if ($MXRES["err"] == 0) {
        switch ($_POST["xAction"]) {
            case "ADD":
                addAdminRole();
                break;
            case "UPDATE":
                updateAdminRole();
                break;
        }
    }
    echo json_encode($MXRES);
} else {
     if(function_exists("setModVars")) setModVars(array("TBL" => "x_admin_role", "PK" => "roleID"));
}
?>