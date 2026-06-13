<?php
require_once __DIR__ . "/interviewer.inc.php";

$vPass = "required,";
$vCPass = "required,";
$id = 0;

$D = array("displayName" => "", "userName" => "", "userEmail" => "", "imageName" => "", "roleID" => 0);
$ivSkills = array();
$ivSlotMatrix = ivLoadSlotMatrix(0);
$ivWeekdays = ivWeekdays();
$ivSlotHours = ivSlotHours();
$ivRoleKeyMap = ivLoadRoleKeyMap();
$ivInterviewerRoleId = ivInterviewerRoleId();
if ($TPL->pageType == "edit" || $TPL->pageType == "view") {
    $id = intval($_GET["id"]);
    $DB->types = "ii";
    $DB->vals = array(1, $id);
    $DB->sql = "SELECT * FROM `" . $DB->pre . $MXMOD["TBL"] . "` WHERE status=? AND " . $MXMOD["PK"] . "=?";
    $D = $DB->dbRow();
    if (!is_array($D)) {
        $D = array("displayName" => "", "userName" => "", "userEmail" => "", "imageName" => "", "roleID" => 0);
    }
    $vPass = "";
    $vCPass = "";
    if ($id > 0) {
        $ivSkills = ivLoadSkills($id);
        $ivSlotMatrix = ivLoadSlotMatrix($id);
    }
}
$strOpt = getTableDD($DB->pre . "x_admin_role", "roleID", "roleName", $D["roleID"]);
$ivShowProfile = ivIsInterviewerRoleId(intval($D["roleID"]))
    || ($id > 0 && (count($ivSkills) > 0 || ivMatrixHasSlots($ivSlotMatrix)));

$arrFrom = array(
    array("type" => "text", "name" => "displayName", "value" => $D["displayName"], "title" => "Full Name", "validate" => "required,name,minlen:5"),
    array("type" => "text", "name" => "userName", "value" => $D["userName"], "title" => "Login Name", "validate" => "required,loginname"),
    array("type" => "password", "name" => "userPass", "value" => "", "title" => "Password", "validate" => $vPass . "password"),
    array("type" => "password", "name" => "userPass1", "value" => "", "title" => "Varify Password", "validate" => $vCPass . "password,equalto:userPass"),
    array("type" => "text", "name" => "userEmail", "value" => $D["userEmail"], "title" => "Email", "validate" => "required,email")
);

$arrFromS = array(
    array("type" => "select", "name" => "roleID", "value" => $strOpt, "title" => "User Type", "validate" => "required"),
    array("type" => "file", "name" => "imageName", "value" => array($D["imageName"], $id), "title" => "Photo", "validate" => "image"),
);
$MXFRM = new mxForm();
?>
<div class="wrap-right">
    <?php echo getPageNav(); ?>
    <form class="wrap-data" name="frmAddEdit" id="frmAddEdit" action="" method="post" enctype="multipart/form-data">
        <div class="wrap-form  f70">
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrFrom); ?>
            </ul>
        </div>
        <div class="wrap-form f30">
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrFromS); ?>
            </ul>
        </div>

        <div class="iv-form-clear"></div>
        <?php include __DIR__ . "/interviewer-admin.css"; ?>
        <?php if ($ivInterviewerRoleId < 1): ?>
            <div class="iv-migration-notice">
                <p><strong>Interviewer role not found.</strong> Run <code>test/migrations/interviewer_scheduling.sql</code> on your database, then refresh this page.</p>
            </div>
        <?php endif; ?>
        <?php include __DIR__ . "/interviewer-panel.php"; ?>

        <?php echo $MXFRM->closeForm(); ?>
    </form>
</div>
<script type="text/javascript">
    window.IV_ROLE_KEYS = <?php echo json_encode($ivRoleKeyMap); ?>;
    window.IV_ROLE_INTERVIEWER = <?php echo json_encode(ivRoleKey()); ?>;
    window.IV_INTERVIEWER_ROLE_ID = <?php echo intval($ivInterviewerRoleId); ?>;
    window.IV_SHOW_PROFILE = <?php echo $ivShowProfile ? "true" : "false"; ?>;
</script>
<script type="text/javascript" src="<?php echo mxGetUrl(ADMINURL . '/core-admin/mod/admin-user/inc/js/x-admin-user-interviewer.js'); ?>"></script>