<?php
require_once __DIR__ . "/interviewer.inc.php";

function ivUserDataFromPost()
{
    $allow = array(
        "displayName", "userName", "userEmail", "roleID", "imageName",
        "userPass", "seoUri", "status", "userID",
    );
    $out = array();
    foreach ($allow as $key) {
        if (array_key_exists($key, $_POST)) {
            $out[$key] = $_POST[$key];
        }
    }
    return $out;
}

function ivExtractProfilePost()
{
    $profile = array(
        "interviewerSkillTitle" => array(),
        "ivSlot"                => array(),
    );
    if (isset($_POST["interviewerSkillTitle"])) {
        $profile["interviewerSkillTitle"] = $_POST["interviewerSkillTitle"];
        if (!is_array($profile["interviewerSkillTitle"])) {
            $profile["interviewerSkillTitle"] = array($profile["interviewerSkillTitle"]);
        }
    }
    if (isset($_POST["ivSlot"]) && is_array($_POST["ivSlot"])) {
        $profile["ivSlot"] = $_POST["ivSlot"];
    }
    foreach (array_keys($_POST) as $key) {
        if (strpos($key, "interviewerSkill") === 0 || $key === "ivSlot") {
            unset($_POST[$key]);
        }
    }
    return $profile;
}

function addUser() {
    global $DB, $MXRES;
    $profile = ivExtractProfilePost();
    $roleID  = isset($_POST["roleID"]) ? intval($_POST["roleID"]) : 0;

    $_POST["seoUri"]    = makeSeoUri($_POST["displayName"]);
    $_POST["imageName"] = mxGetFileName("imageName");
    $_POST["userPass"]  = md5($_POST["userPass"]);

    $DB->table = $DB->pre . "x_admin_user";
    $DB->data  = ivUserDataFromPost();
    if ($DB->dbInsert()) {
        $userID = $DB->insertID;
        if ($userID && ivIsInterviewerRoleId($roleID)) {
            if (!ivSaveProfile($userID, $profile)) {
                setResponse(1, "", "User saved but interviewer skills/slots could not be saved. Run test/migrations/interviewer_scheduling.sql.");
                return;
            }
        }
        setResponse(0, "id=$userID");
    } else {
        setResponse(1, "", "Could not save user. Check login name is unique.");
    }
}

function updateUser() {
    global $DB, $MXRES;
    $profile = ivExtractProfilePost();
    $userID  = isset($_POST["userID"]) ? intval($_POST["userID"]) : 0;
    $roleID  = isset($_POST["roleID"]) ? intval($_POST["roleID"]) : 0;

    if ($userID < 1) {
        setResponse(1, "", "Invalid user.");
        return;
    }

    $_POST["imageName"] = mxGetFileName("imageName");
    if (!empty($_POST["userPass"])) {
        $_POST["userPass"] = md5($_POST["userPass"]);
    } else {
        unset($_POST["userPass"]);
    }

    $DB->table = $DB->pre . "x_admin_user";
    $DB->data  = ivUserDataFromPost();
    if ($DB->dbUpdate("userID='$userID'")) {
        if (ivIsInterviewerRoleId($roleID)) {
            if (!ivSaveProfile($userID, $profile)) {
                setResponse(1, "", "User updated but interviewer skills/slots could not be saved. Run test/migrations/interviewer_scheduling.sql.");
                return;
            }
        } else {
            ivDeleteProfile($userID);
        }
        setResponse(0, "id=$userID");
    } else {
        setResponse(1, "", "Could not update user record.");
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
