<?php
$vPass = "required,";
$vCPass = "required,";
$id = 0;

$D = array("displayName" => "", "userName" => "", "userEmail" => "", "imageName" => "", "roleID" => 0);
if ($TPL->pageType == "edit" || $TPL->pageType == "view") {
    $id = intval($_GET["id"]);
    $DB->types = "ii";
    $DB->vals = array(1, $id);
    $DB->sql = "SELECT * FROM `" . $DB->pre . $MXMOD["TBL"] . "` WHERE status=? AND " . $MXMOD["PK"] . "=?";
    $D = $DB->dbRow();
    $vPass = "";
    $vCPass = "";
}
$strOpt = getTableDD($DB->pre . "x_admin_role", "roleID", "roleName", $D["roleID"]);

$arrFrom = array(
    array("type" => "text", "name" => "displayName", "value" => $D["displayName"], "title" => "Full Name", "validate" => "required,name,minlen:5"),
    array("type" => "text", "name" => "userName", "value" => $D["userName"], "title" => "Login Name", "validate" => "required,loginname"),
    array("type" => "password", "name" => "userPass", "value" => "", "title" => "Password", "validate" => $vPass . "password"),
    array("type" => "password", "name" => "userPass1", "value" => "", "title" => "Varify Password", "validate" => $vCPass . "password,equalto:userPass"),
    array("type" => "text", "name" => "userEmail", "value" => $D["userEmail"], "title" => "Email", "validate" => "required,email")
);

$arrFromS = array(
    array("type" => "select", "name" => "roleID", "value" => $strOpt, "title" => "User Type", "validate" => "required"),
    array("type" => "file", "name" => "imageName", "value" => array($D["imageName"], $id), "title" => "Photo", "validate," => "image"),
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
        <?php echo $MXFRM->closeForm(); ?>
    </form>
</div>