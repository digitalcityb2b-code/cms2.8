<?php
$D = array("pageTitle" => "", "pageContent" => "", "synopsis" => "",  "pageImage" => "", "templateFile" => "");
$id = 0;
if ($TPL->pageType == "edit" || $TPL->pageType == "view") {
    $id = intval($_GET["id"]);
    $DB->vals = array(1, $id);
    $DB->types = "ii";
    $DB->sql = "SELECT * FROM `" . $DB->pre . $MXMOD["TBL"] . "` WHERE status=? AND `" . $MXMOD["PK"] . "`=?";
    $D = $DB->dbRow();
}

$arrFrom = array(
    array("type" => "text", "name" => "pageTitle", "value" => $D["pageTitle"], "title" => "Page Title", "validate" => "required", "attrp" => ' class="c2"'),
    array("type" => "editor", "name" => "pageContent", "value" => $D["pageContent"], "title" => "Content")
);

$arrFromS = array(
    array("type" => "textarea", "name" => "synopsis", "value" => $D["synopsis"], "title" => "Synopsis", "attr" => ' class="text" rows="8"'),
    array("type" => "file", "name" => "pageImage", "value" => array($D["pageImage"], $id), "title" => "file")
);

if ($_SESSION["MX"]["MXID"] == "1" || $_SESSION["MX"]["MXID"] == "SUPER") {
    $arrTemplates = getPageTemplates();
    $templateFile = getArrayDD($arrTemplates, $D["templateFile"]);
    array_push($arrFromS, array("type" => "select", "name" => "templateFile", "value" => $templateFile, "title" => "Template File"));
}
$MXFRM = new mxForm();
?>
<div class="wrap-right">
    <?php echo getPageNav(); ?>
    <form class="wrap-data" name="frmAddEdit" id="frmAddEdit" action="" method="post" enctype="multipart/form-data">
        <div class="wrap-form f70">
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrFrom); ?>
            </ul>
        </div>
        <div class="wrap-form f30">
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrFromS); ?>
                <?php echo $MXFRM->getFormMeta(); ?>
            </ul>
        </div>
        <?php echo $MXFRM->closeForm(); ?>
    </form>
</div>