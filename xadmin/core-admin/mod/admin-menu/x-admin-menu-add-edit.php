<?php
$arrP = array();
$strOpt = "";
$arrFN = array("add" => "Add Page", "edit" => "Edit Page", "list" => "List Page");
$D = array("menuTitle" => "", "xOrder" => "", "params" => "", "hideMenu" => "", "forceNav" => "", "seoUri" => "", "parentID" => "");
if ($TPL->pageType == "edit" || $TPL->pageType == "view") {
    $id = intval($_GET["id"]);
    $DB->types = "ii";
    $DB->vals = array(1, $id);
    $DB->sql = "SELECT * FROM `" . $DB->pre . $MXMOD["TBL"] . "` WHERE status=? AND " . $MXMOD["PK"] . "=?";
    $D = $DB->dbRow();
    if ($D["menuType"] == 1) {
        $optAmWhere = array("sql" => "status=? AND adminMenuID != ? AND menuType!=?", "types" => "iii", "vals" => array(1, $D["adminMenuID"], 1));
        $strOpt = getTableDD($DB->pre . "x_admin_menu", "seoUri", "menuTitle", $D["seoUri"], $optAmWhere);
        $arrP = array("type" => "select", "name" => "seoUri", "value" => $strOpt, "title" => "Deafault Menu");
    } else {
        $optAmWhere = array("sql" => "parentID=? AND status=? AND adminMenuID != ?", "types" => "iii", "vals" => array(0, 1, $D["adminMenuID"]));
        $strOpt = getTableDD($DB->pre . "x_admin_menu", "adminMenuID", "menuTitle", $D["parentID"], $optAmWhere);
        $arrP = array("type" => "select", "name" => "parentID", "value" => $strOpt, "title" => "Menu Group");
    }
} else {
    $arrP = array("type" => "select", "name" => "seoUri", "value" => $strOpt, "title" => "Deafault Menu", "prop" => '');
}



$strOpt = getArrayDD($arrFN, $D["forceNav"]);

$arrFrom1 = array(
    array("type" => "text", "name" => "menuTitle", "value" => $D["menuTitle"], "title" => "Menu Title", "validate" => "required,name"),
    array("type" => "text", "name" => "xOrder", "value" => $D["xOrder"], "title" => "Menu Order"),
);

$arrFrom2 = array(
    array("type" => "text", "name" => "params", "value" => $D["params"], "title" => "Params", "info" => '<span class="info">eg: ?x=200</span>'),
    array("type" => "checkbox", "name" => "hideMenu", "value" => $D["hideMenu"], "title" => "Hide Menu From Sidebar"),
    array("type" => "select", "name" => "forceNav", "value" => $strOpt, "title" => "Force Navigation to")
);

if ($arrP)
    array_unshift($arrFrom1, $arrP);
$MXFRM = new mxForm();
?>
<div class="wrap-right">
    <?php echo getPageNav(); ?>
    <form class="wrap-data" name="frmAddEdit" id="frmAddEdit" action="" method="post" enctype="multipart/form-data">
        <div class="wrap-form f50">
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrFrom1); ?>
            </ul>
        </div>
        <div class="wrap-form f50">
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrFrom2); ?>
            </ul>
        </div>
        <?php echo $MXFRM->closeForm(); ?>
    </form>
</div>