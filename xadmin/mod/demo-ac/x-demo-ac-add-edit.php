<?php
$D = array(
    "mxautocomplete1" => "", 
    "mxautocomplete2" => "", 
);

$arr = array("1" => "One", "2" => "Two", "3" => "Three", "4" => "Four", "5" => "Five", "6" => "Six", "7" => "Seven", "8" => "Eight", "9" => "Nine", "10" => "Ten");
$arrD = array();
$arrTag = array();
if ($TPL->pageType == "edit" || $TPL->pageType == "view") {
    $id = intval($_GET["id"]);

    $DB->vals = array($id);
    $DB->types = "i";
    $DB->sql = "SELECT * FROM `" . $DB->pre . "demo_detail` WHERE " . $MXMOD["PK"] . "=?";
    $data = $DB->dbRows();
    foreach ($data as $k => $v) {
        $v["typeG"] = getArrayDD($arr, $v["typeG"]);
        $v["validationG"] = array($arr, explode(",", $v["validationG"]));
        $v["fileG"] = array($v["fileG"], $v["demoDID"]);
        $v["imageG"] = array($v["imageG"], $v["demoDID"]);
        $v["genderG"] = array($arr, $v["genderG"]);
        $arrD[$k] = $v;
    }
    $arrTag = array('<span>TITLE TO SHOW 1</span><input type="hidden" name="sampleHidden[]" value="1">', '<span>TITLE TO SHOW 2</span><input type="hidden" name="sampleHidden[]" value="2">',  '<span>TITLE TO SHOW 3</span><input type="hidden" name="sampleHidden[]" value="3">');
}

$arrD[0]["mxmxstring"] = '<ul class="mx-tag-wrap mytagwrap1 full">' . setAutocompleteVal($arrTag) . '</ul>';
$arrD[0]["mxmxstring1"] = '<ul class="mx-tag-wrap mytagwrap2 full">' . setAutocompleteVal($arrTag) . '</ul>';

//$arrTag = array('<span>TITLE TO SHOW 1</span><input type="hidden" name="sampleHidden[]" value="1">', '<span>TITLE TO SHOW 2</span><input type="hidden" name="sampleHidden[]" value="2">',  '<span>TITLE TO SHOW 3</span><input type="hidden" name="sampleHidden[]" value="3">');

if (count($arrD) < 1) {
    $v = array();
    $v["typeG"] = getArrayDD($arr);
    $v["validationG"] = array($arr);
    $v["genderG"] = array($arr);
    $arrD[] = $v;
}

$arrFrmAc1 = array(
    array("type" => "autocomplete", "name" => "mxautocomplete3", "value" => $arrTag, "title" => "Autocomplete 3", "validate" => "required,minlen:2,maxlen:5", "params" => array("tag" => true, "xAction" => "getAutocomplete3"), "info" => '<span class="info">Tag with inline auto wrapper</span>'),
    array("type" => "autocomplete", "name" => "mxautocomplete4", "value" => "", "title" => "autocomplete 4", "params" => array("tag" => true, "full" => true, "xAction" => "getAutocomplete4", "tagwrap" => "#mytagwrap"), "info" => '<span class="info">Tag with outside wrapper and full param</span>')
);

$arrFrmAc2 = array(
    array("type" => "autocomplete", "name" => "mxautocomplete1", "value" => $D["mxautocomplete1"], "title" => "Autocomplete 1", "validate" => "required", "info" => '<span class="info">Basic with no param</span>', "attrp" => ' class="c2"'),
    array("type" => "autocomplete", "name" => "mxautocomplete2", "value" => $D["mxautocomplete2"], "title" => "Autocomplete 2", "params" => array("xAction" => "getAutocomplete2", "send" => "mxtext,mxselect", "callback" => "callbackTest"), "info" => '<span class="info">send and receive fields</span>', "attrp" => ' class="c2"'),
    array("type" => "mxstring", "title" => "External wrapper", "value" => '<ul class="mx-tag-wrap full" id="mytagwrap">' . setAutocompleteVal($arrTag) . '</ul>', "info" => '<span class="info">Custom Autocomplete wrapper for autocomplete 4</span>')
);



$arrFromGAC = array(
    array("type" => "hidden", "name" => "demoDID"),
    array("type" => "autocomplete", "name" => "mxautocomplete5", "title" => "Autocomplete 5", "validate" => "required", "info" => '<span class="info">Basic with no param</span>'),
    array("type" => "autocomplete", "name" => "mxautocomplete6", "title" => "Autocomplete 6", "validate" => "required", "info" => '<span class="info">Basic with no param</span>'),
    array("type" => "autocomplete", "name" => "mxautocomplete7", "title" => "Autocomplete 7", "validate" => "required", "params" => array("tag" => true, "xAction" => "getAutocomplete3"), "info" => '<span class="info">Tag with inline auto wrapper</span>'),
    array("type" => "autocomplete", "name" => "mxautocomplete8", "title" => "autocomplete 8", "params" => array("tag" => true, "full" => true, "xAction" => "getAutocomplete4", "tagwrap" => ".mytagwrap1"), "info" => '<span class="info">Tag with outside wrapper and full param</span>'),
    array("type" => "mxstring", "name" => "mxmxstring", "title" => "Custom Autocomplete wrapper")
);

$arrFromGUL = array(
    array("type" => "autocomplete", "name" => "mxautocomplete9", "title" => "Autocomplete 9", "validate" => "required", "attrp" => ' class="c2"', "info" => '<span class="info">Basic with no param</span>'),
    array("type" => "autocomplete", "name" => "mxautocomplete10", "title" => "Autocomplete 10", "validate" => "required", "attrp" => ' class="c2"', "info" => '<span class="info">Basic with no param</span>'),
    array("type" => "autocomplete", "name" => "mxautocomplete11", "title" => "Autocomplete 11", "validate" => "required", "attrp" => ' class="c2"', "params" => array("tag" => true, "xAction" => "getAutocomplete3"), "info" => '<span class="info">Tag with inline auto wrapper</span>'),
    array("type" => "autocomplete", "name" => "mxautocomplete12", "title" => "autocomplete 12", "params" => array("tag" => true, "full" => true, "xAction" => "getAutocomplete4", "tagwrap" => ".mytagwrap2"), "attrp" => ' class="c2"', "info" => '<span class="info">Tag with outside wrapper and full param</span>'),
    array("type" => "mxstring", "name" => "mxmxstring1", "title" => "Custom Autocomplete wrapper", "attrp" => ' class="c2"')
);

$MXFRM = new mxForm();
?>
<div class="wrap-right">
    <?php echo getPageNav(' <a href="#" class="button alert">ALERT</a> <a href="#" class="button popup">POPUP</a> <a href="#" class="button confirm">CONFIRM</a>'); ?>
    <form class="wrap-data" name="frmAddEdit" id="frmAddEdit" action="" method="post" enctype="multipart/form-data">
        <div class="wrap-form f50">
            <h2 class="form-head">AUTOCOMPLETE: <span class="info"> Without tag:true</span></h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrFrmAc1); ?>
            </ul>
        </div>
        <div class="wrap-form f50">
            <h2 class="form-head">AUTOCOMPLETE: <span class="info">With tag:true</span></h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrFrmAc2); ?>
            </ul>
        </div>

        <div class="wrap-form">
            <h2 class="form-head">ADD ROWS AUTOCOMPLETE</h2>
            <?php echo $MXFRM->getFormG($arrFromGAC, $arrD); ?>
        </div>
        <div class="wrap-form">
            <h2 class="form-head">ADD ROWS AUTOCOMPLETE</h2>
            <?php echo $MXFRM->getFormG($arrFromGUL, $arrD, 1); ?>
        </div>
</div>
<?php echo $MXFRM->closeForm(); ?>
</form>
</div>
<div class="mxdialog sample-popup" style="display: none;">
    <div class="body" style="width: 500px;">
        <a href="#" class="close del rl"></a>
        <h2>Popup Title</h2>
        <div class="content">
            <ul class="attndt-info">
                <li>
                    <label>Name:</label>
                    <input type="text" placeholder="Enter Name">
                </li>
                <li>
                    <label>Date:</label>
                    <input type="text" placeholder="Enter Name">
                </li>
                <li class="late-mark">
                    <label>Reason:</label>
                    <textarea class="text" title="Reason" name="inReason" id="inReason"></textarea>
                </li>
                <li class="late-mark">
                    <label>Reason:</label>
                    <textarea class="text" title="Reason" name="inReason" id="inReason"></textarea>
                </li>
                <li>
                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
                </li>
                <li class="cta">
                    <input type="button" class="button" value="Cancel" />
                    <input type="submit" class="button" value="Present" />
                </li>
            </ul>
        </div>
    </div>
</div>