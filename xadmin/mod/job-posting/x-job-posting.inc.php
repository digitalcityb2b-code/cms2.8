<?php
// Sections backed by mx_job_posting_detail (sectionType discriminator).
// Each section uses its own POST field-name prefix so getFormG() groups stay separate.
$MXJP_SECTIONS = array(
    "snapshot" => array("did" => "snapshotDID", "title" => "snapshotTitle", "order" => "snapshotOrder"),
    "skill"    => array("did" => "skillDID",    "title" => "skillTitle",    "order" => "skillOrder"),
    "benefit"  => array("did" => "benefitDID",  "title" => "benefitTitle",  "order" => "benefitOrder"),
);

function addJobPosting()
{
    global $DB;

    $_POST["jobTitle"]         = cleanTitle($_POST["jobTitle"]);
    $_POST["jobDepartment"]    = cleanTitle($_POST["jobDepartment"]);
    $_POST["jobEmail"]         = cleanTitle($_POST["jobEmail"]);
    $_POST["jobExperience"]    = cleanTitle($_POST["jobExperience"]);
    $_POST["jobLocation"]      = cleanTitle($_POST["jobLocation"]);
    $_POST["jobQualification"] = cleanTitle($_POST["jobQualification"]);
    $_POST["jobNoOfOpenings"]  = intval($_POST["jobNoOfOpenings"]);
    $_POST["jobTypeID"]        = intval($_POST["jobTypeID"]);
    $_POST["seoUri"]           = makeSeoUri($_POST["jobTitle"]);

    $DB->table = $DB->pre . "job_posting";
    $DB->data  = $_POST;
    if ($DB->dbInsert()) {
        $jobPostingID = $DB->insertID;
        if ($jobPostingID) {
            saveMeta(array("metaValue" => $jobPostingID));
            saveJobPostingDetail($jobPostingID);
            setResponse(0, "id=$jobPostingID");
        }
    } else {
        setResponse(1);
    }
}

function updateJobPosting()
{
    global $DB;
    $jobPostingID = intval($_POST["jobPostingID"]);

    $_POST["jobTitle"]         = cleanTitle($_POST["jobTitle"]);
    $_POST["jobDepartment"]    = cleanTitle($_POST["jobDepartment"]);
    $_POST["jobEmail"]         = cleanTitle($_POST["jobEmail"]);
    $_POST["jobExperience"]    = cleanTitle($_POST["jobExperience"]);
    $_POST["jobLocation"]      = cleanTitle($_POST["jobLocation"]);
    $_POST["jobQualification"] = cleanTitle($_POST["jobQualification"]);
    $_POST["jobNoOfOpenings"]  = intval($_POST["jobNoOfOpenings"]);
    $_POST["jobTypeID"]        = intval($_POST["jobTypeID"]);
    $_POST["seoUri"]           = makeSeoUri($_POST["jobTitle"]);

    $DB->table = $DB->pre . "job_posting";
    $DB->data  = $_POST;
    if ($DB->dbUpdate("jobPostingID=?", "i", array($jobPostingID))) {
        saveMeta(array("metaValue" => $jobPostingID));

        // Wipe + re-insert the entire detail set for this posting (same pattern as demo module).
        $DB->vals  = array($jobPostingID);
        $DB->types = "i";
        $DB->sql   = "DELETE FROM `" . $DB->pre . "job_posting_detail` WHERE jobPostingID=?";
        $DB->dbQuery();

        saveJobPostingDetail($jobPostingID);
        setResponse(0, "id=$jobPostingID");
    } else {
        setResponse(1);
    }
}

function saveJobPostingDetail($jobPostingID = 0)
{
    global $DB, $MXJP_SECTIONS;
    if (!$jobPostingID) return;

    foreach ($MXJP_SECTIONS as $sectionType => $flds) {
        $titleKey = $flds["title"];
        if (!isset($_POST[$titleKey]) || !is_array($_POST[$titleKey])) continue;

        $descKey  = isset($flds["desc"])  ? $flds["desc"]  : null;
        $orderKey = isset($flds["order"]) ? $flds["order"] : null;

        for ($i = 0; $i < count($_POST[$titleKey]); $i++) {
            $title = trim($_POST[$titleKey][$i]);
            if ($title === "") continue; // skip blank rows

            $arrIn = array(
                "jobPostingID" => $jobPostingID,
                "sectionType"  => $sectionType,
                "detailTitle"  => cleanTitle($title),
                "detailDesc"   => $descKey  && isset($_POST[$descKey][$i])  ? cleanHtml($_POST[$descKey][$i])    : null,
                "xOrder"       => $orderKey && isset($_POST[$orderKey][$i]) ? intval($_POST[$orderKey][$i]) : 0,
                "status"       => 1,
            );

            $DB->table = $DB->pre . "job_posting_detail";
            $DB->data  = $arrIn;
            $DB->dbInsert();
        }
    }
}

if (isset($_POST["xAction"])) {
    require_once("../../../core/core.inc.php");
    $MXRES = mxCheckRequest();
    if ($MXRES["err"] == 0) {
        switch ($_POST["xAction"]) {
            case "ADD":
                addJobPosting();
                break;
            case "UPDATE":
                updateJobPosting();
                break;
        }
    }
    echo json_encode($MXRES);
} else {
    if (function_exists("setModVars")) {
        setModVars(array(
            "TBL" => "job_posting",
            "PK"  => "jobPostingID"
        ));
    }
}
