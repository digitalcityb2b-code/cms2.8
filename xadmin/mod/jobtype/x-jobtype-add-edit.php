<?php
$D  = array("jobtypeTitle" => "", "synopsis" => "", "xOrder" => "");
$id = 0;

if ($TPL->pageType == "edit" || $TPL->pageType == "view") {
    $id = intval($_GET["id"]);
    $DB->vals  = array(1, $id);
    $DB->types = "ii";
    $DB->sql   = "SELECT * FROM `" . $DB->pre . $MXMOD["TBL"] . "` WHERE status=? AND `" . $MXMOD["PK"] . "`=?";
    $D = $DB->dbRow();
}

$arrFrom = array(
    array("type" => "text",     "name" => "jobtypeTitle", "value" => $D["jobtypeTitle"], "title" => "Job Type Title", "validate" => "required", "attrp" => ' class="c2"'),
    array("type" => "textarea", "name" => "synopsis",     "value" => $D["synopsis"],     "title" => "Description",    "attr"  => ' rows="8"')
);

$arrFromS = array(
    array("type" => "text", "name" => "xOrder", "value" => $D["xOrder"], "title" => "Display Order", "attrp" => ' class="displayOrder"')
);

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
<script type="text/javascript">
    $(document).ready(function () {
        $('.displayOrder').keypress(function () {
            return isNumber(event);
        });
    });
</script>
