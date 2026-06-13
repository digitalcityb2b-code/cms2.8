<?php
$D = array(
    "jobTitle"         => "",
    "jobDepartment"    => "",
    "jobEmail"         => "",
    "jobNoOfOpenings"  => 1,
    "jobExperience"    => "",
    "jobLocation"      => "",
    "jobTypeID"        => "",
    "jobQualification" => "",
);
$id = 0;

$arrSnapshot = array();
$arrSkill    = array();
$arrBenefit  = array();

if ($TPL->pageType == "edit" || $TPL->pageType == "view") {
    $id = intval($_GET["id"]);
    $DB->vals  = array($MXSTATUS, $id);
    $DB->types = "ii";
    $DB->sql   = "SELECT * FROM `" . $DB->pre . $MXMOD["TBL"] . "` WHERE status=? AND `" . $MXMOD["PK"] . "`=?";
    $DTmp = $DB->dbRow();
    if (is_array($DTmp)) $D = array_merge($D, $DTmp);

    $DB->vals  = array($id);
    $DB->types = "i";
    $DB->sql   = "SELECT * FROM `" . $DB->pre . "job_posting_detail` WHERE jobPostingID=? ORDER BY sectionType ASC, xOrder ASC, detailID ASC";
    $details = $DB->dbRows();
    foreach ($details as $row) {
        $rec = array(
            "detailID"    => $row["detailID"],
            "detailTitle" => $row["detailTitle"],
            "detailDesc"  => $row["detailDesc"],
            "xOrder"      => $row["xOrder"],
        );
        switch ($row["sectionType"]) {
            case "snapshot":
                $arrSnapshot[] = array("snapshotDID" => $row["detailID"], "snapshotTitle" => $row["detailTitle"], "snapshotOrder" => $row["xOrder"]);
                break;
            case "skill":
                $arrSkill[] = array("skillDID" => $row["detailID"], "skillTitle" => $row["detailTitle"], "skillOrder" => $row["xOrder"]);
                break;
            case "benefit":
                $arrBenefit[] = array("benefitDID" => $row["detailID"], "benefitTitle" => $row["detailTitle"], "benefitOrder" => $row["xOrder"]);
                break;
        }
    }
}

// Job Type dropdown sourced from mx_jobtype (the module created earlier).
$DB->vals  = array(1);
$DB->types = "i";
$DB->sql   = "SELECT jobtypeID, jobtypeTitle FROM `" . $DB->pre . "jobtype` WHERE status=? ORDER BY xOrder ASC, jobtypeTitle ASC";
$jobtypes  = $DB->dbRows();
$arrJobTypes = array();
foreach ($jobtypes as $jt) {
    $arrJobTypes[$jt["jobtypeID"]] = $jt["jobtypeTitle"];
}

$arrFrmBasic = array(
    array("type" => "text",   "name" => "jobTitle",      "value" => $D["jobTitle"],      "title" => "Job Title",  "validate" => "required", "attrp" => ' class="c2"'),
    array("type" => "text",   "name" => "jobDepartment", "value" => $D["jobDepartment"], "title" => "Department"),
    array("type" => "text",   "name" => "jobEmail",      "value" => $D["jobEmail"],      "title" => "Contact Email", "validate" => "email"),
    array("type" => "select", "name" => "jobTypeID",     "value" => getArrayDD($arrJobTypes, $D["jobTypeID"]), "title" => "Job Type", "attrp" => ' class="c2"'),
);

$arrFrmDetails = array(
    array("type" => "text",     "name" => "jobNoOfOpenings",  "value" => $D["jobNoOfOpenings"],  "title" => "No. of Openings", "attrp" => ' class="displayOrder"'),
    array("type" => "text",     "name" => "jobExperience",    "value" => $D["jobExperience"],    "title" => "Experience",      "info" => '<span class="info">e.g. 3-5 years</span>'),
    array("type" => "text",     "name" => "jobLocation",      "value" => $D["jobLocation"],      "title" => "Location"),
    array("type" => "textarea", "name" => "jobQualification", "value" => $D["jobQualification"], "title" => "Qualification",  "attr" => ' rows="4"'),
);

// --- Repeater field definitions (mirrors xadmin/mod/demo "ADD ROWS WITH TABLE") ---
$arrFrmSnapshot = array(
    array("type" => "hidden", "name" => "snapshotDID"),
    array("type" => "text",   "name" => "snapshotTitle", "title" => "Title",         "validate" => "required",          "attrp" => ' width="85%"'),
    array("type" => "text",   "name" => "snapshotOrder", "title" => "Order",         "attrp" => ' width="15%" class="displayOrder"'),
);

$arrFrmSkill = array(
    array("type" => "hidden", "name" => "skillDID"),
    array("type" => "text",   "name" => "skillTitle",    "title" => "Skill",         "validate" => "required",          "attrp" => ' width="85%"'),
    array("type" => "text",   "name" => "skillOrder",    "title" => "Order",         "attrp" => ' width="15%" class="displayOrder"'),
);

$arrFrmBenefit = array(
    array("type" => "hidden", "name" => "benefitDID"),
    array("type" => "text",   "name" => "benefitTitle",  "title" => "Title",         "validate" => "required",          "attrp" => ' width="85%"'),
    array("type" => "text",   "name" => "benefitOrder",  "title" => "Order",         "attrp" => ' width="15%" class="displayOrder"'),
);

$MXFRM = new mxForm();
$MXFRM->skip = array("snapshotOrder", "skillOrder", "benefitOrder");
?>
<div class="wrap-right">
    <?php echo getPageNav(); ?>
    <form class="wrap-data" name="frmAddEdit" id="frmAddEdit" action="" method="post" enctype="multipart/form-data">

        <div class="wrap-form f50">
            <h2 class="form-head">BASIC INFO</h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrFrmBasic); ?>
            </ul>
        </div>

        <div class="wrap-form f50">
            <h2 class="form-head">DETAILS</h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrFrmDetails); ?>
                <?php //echo $MXFRM->getFormMeta(); ?>
            </ul>
        </div>

        <div class="wrap-form">
            <h2 class="form-head">QUICK ROLE SNAPSHOT <span class="info">add one highlight per row</span></h2>
            <?php echo $MXFRM->getFormG(array("flds" => $arrFrmSnapshot, "vals" => $arrSnapshot)); ?>
        </div>

        <div class="wrap-form">
            <h2 class="form-head">REQUIRED SKILLS <span class="info">add one skill per row</span></h2>
            <?php echo $MXFRM->getFormG(array("flds" => $arrFrmSkill, "vals" => $arrSkill)); ?>
        </div>

        <div class="wrap-form">
            <h2 class="form-head">WHY JOIN US <span class="info">add one reason per row</span></h2>
            <?php echo $MXFRM->getFormG(array("flds" => $arrFrmBenefit, "vals" => $arrBenefit)); ?>
        </div>

        <?php echo $MXFRM->closeForm(); ?>
    </form>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        $(document).on('keypress', '.displayOrder', function () {
            return isNumber(event);
        });
    });
</script>
