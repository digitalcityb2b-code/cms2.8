<script language="javascript" type="text/javascript" src="<?php echo $TPL->modUrl; ?>/x-demo.inc.js"></script>
<?php

$D = array(
    "mxdatedob" => "", 
    "mxcheckboxC" => "", 
    "mxcheckboxL" => "", 
    "mxcheckboxS" => "", 
    "mxeditorF" => "", 
    "mxeditorM" => "", 
    "mxeditorB" => "",
    "mxfile" => "",
    "mxtext" => "",
    "mxselect" => "",
    "mxdate" => "",
    "mxdatetime" => "",
    "mxtime" => "",
    "mxradio" => "",
    "mxfileP" => "",
    "mxtextarea" => ""
);
$id = 0;

$arr = array("1" => "One", "2" => "Two", "3" => "Three", "4" => "Four", "5" => "Five", "6" => "Six", "7" => "Seven", "8" => "Eight", "9" => "Nine", "10" => "Ten");
$arrD = array();
$arrTag = array();
if ($TPL->pageType == "edit" || $TPL->pageType == "view") {
    $id = intval($_GET["id"]);
    $DB->vals = array($MXSTATUS, $id);
    $DB->types = "ii";
    $DB->sql = "SELECT * FROM `" . $DB->pre . $MXMOD["TBL"] . "` WHERE status=? AND `" . $MXMOD["PK"] . "` = ?";
    $DTmp = $DB->dbRow();
    $D= array_merge($D,$DTmp);
    $DB->vals = array($id);
    $DB->types = "i";
    $DB->sql = "SELECT * FROM `" . $DB->pre . "demo_detail` WHERE " . $MXMOD["PK"] . "=?";
    $data = $DB->dbRows();
    // $DB->numRows();
    foreach ($data as $k => $v) {
        $v["typeG"] = getArrayDD($arr, $v["typeG"]);
        $v["validationG"] = array($arr, explode(",", $v["validationG"]));
        $v["fileG"] = array($v["fileG"], $v["demoDID"]);
        $v["imageG"] = array($v["imageG"], $v["demoDID"]);
        $v["genderG"] = array($arr, $v["genderG"]);
        $v["mxcheckboxLUL"] = array($arr);
        $v["mxradioUL"] = array($arr);
        $arrD[$k] = $v;
    }
    $arrTag = array('<span>TITLE TO SHOW 1</span><input type="hidden" name="sampleHidden[]" value="1">', '<span>TITLE TO SHOW 2</span><input type="hidden" name="sampleHidden[]" value="2">',  '<span>TITLE TO SHOW 3</span><input type="hidden" name="sampleHidden[]" value="3">');
    $arrD[0]["mxmxstring"] = '<ul class="mx-tag-wrap full" id="mytagwrap1">' . setAutocompleteVal($arrTag) . '</ul>';
}

//$arrTag = array('<span>TITLE TO SHOW 1</span><input type="hidden" name="sampleHidden[]" value="1">', '<span>TITLE TO SHOW 2</span><input type="hidden" name="sampleHidden[]" value="2">',  '<span>TITLE TO SHOW 3</span><input type="hidden" name="sampleHidden[]" value="3">');

if (count($arrD) < 1) {
    $v = array();
    $v["typeG"] = getArrayDD($arr);
    $v["validationG"] = array($arr);
    $v["genderG"] = array($arr);
    $v["mxcheckboxLUL"] = array($arr);
    $v["mxradioUL"] = array($arr);
    $v["mxmxstring"] = '<ul class="mx-tag-wrap full" id="mytagwrap1">' . setAutocompleteVal($arrTag) . '</ul>';
    $arrD[] = $v;
}

$strFile = getFile(array("path" => "demo/" . $D["mxfile"], "title" => "File title", "w" => 50, "h" => 50, "attr" => ' rel="' . $D["mxfile"] . '"'));

$arrFrmCommon = array(
    array("type" => "text", "name" => "mxtext", "value" => $D["mxtext"], "title" => "Input Sample", "validate" => "required,minlen:2,maxlen:5", "msg" => "This is custom message", "attrp"=> ' class="myclass11"', "info" => '<span class="info">Custom error message</span>'),
    array("type" => "textarea", "name" => "mxtextarea", "value" => $D["mxtextarea"], "title" => "textarea", "validate" => "required,minlen:5,maxlen:100", "attr" => ' rows="8" maxlength="100"', "info" => '<span class="info">(5 to 100 chars)</span>'),
    array("type" => "select", "name" => "mxselect", "value" => getArrayDD($arr, $D["mxselect"]), "title" => "select", "validate" => "required", "attrp" => ' class="c2"'),
    array("type" => "select", "name" => "mxselectNB", "value" => getArrayDD($arr, $D["mxselect"]), "title" => "select default", "attrp" => ' class="c2"')
);

$arrDateTime = array(
    array("type" => "date", "name" => "mxdate", "value" => $D["mxdate"], "title" => "date"),
    array("type" => "time", "name" => "mxtime", "value" => $D["mxtime"], "title" => "Only Time", "validate" => "required"),
    array("type" => "datetime", "name" => "mxdatetime", "value" => $D["mxdatetime"], "title" => "date and time"),
    array("type" => "date", "name" => "mxdatedob", "value" => $D["mxdatedob"], "title" => "date of birth", "params" => array("changeMonth" => true, "changeYear" => true, "yearRange" => "-100y:c+nn", "maxDate" => "-1d")),
);

$arrFrmChkRdo = array(
    array("type" => "radio", "name" => "mxradio", "value" => array($arr, $D["mxradio"]), "title" => "radio", "validate" => "checked:1", "attrp" => ' class="c2"'),
    array("type" => "checkbox", "name" => "mxcheckboxC", "value" => array($arr, explode(",", $D["mxcheckboxC"])), "title" => "Checkbox Linear", "attrp" => ' class="c2"'),
    array("type" => "checkbox", "name" => "mxcheckboxL", "value" => array($arr, explode(",", $D["mxcheckboxL"])), "title" => "Checkbox Multi Column", "validate" => "required,checked:2", "class" => "c2 small", "attrp" => ' class="c2"',"info" => '<span class="info">Classes: c2, c3, c4, c5</span>'),
    array("type" => "checkbox", "name" => "mxcheckboxS", "value" => $D["mxcheckboxS"], "title" => "single checkbox", "validate" => "checked:1", "attrp" => ' class="c2"')
);

$arrFile = array(
    array("type" => "file", "name" => "mxfile", "value" => array($D["mxfile"], $id), "title" => "Default Params"),
    array("type" => "file", "name" => "mxfileP", "value" => array($D["mxfileP"], $id), "title" => "Custom Params", "validate" => "required", "params" => array("EXT" => "jpg|png|pdf|zip|HEIC", "MAXSIZE" => 20, "MAXFILES" => 2), "info" => '<span class="info">Max 2 files, Max Size 20 Mb, File type jpg,png,pdf,zip,HEIC</span>')
);

$arrFromGTD1 = array(
    array("type" => "text", "name" => "mxorderG", "title" => "Order", "validate" => "required"),
    array("type" => "date", "name" => "mxdateG", "title" => "date"),
    array("type" => "hidden", "name" => "demoDID1"),
    array("type" => "radio", "name" => "mxgenderG", "title" => "Gender", "validate" => "checked:1"),
    array("type" => "checkbox", "name" => "mxcheckboxG", "title" => "Validation", "validate" => "checked:1"),
    array("type" => "editor", "name" => "mxeditorG1", "title" => "Title", "validate" => "required", "params" => array("toolbar" => "basic", "height" => 150), "attrp" => ' width="40%"'),
    array("type" => "file", "name" => "mxfileG1", "title" => "file Limit 3", "params" => array("MAXFILES" => 3)),
    array("type" => "select", "name" => "mxselectG1", "title" => "Select", "validate" => "required")
);

$arrFromGUL = array(
    array("type" => "hidden", "name" => "demoDID3"),
    array("type" => "editor", "name" => "mxeditor3", "title" => "Title", "validate" => "required", "params" => array("toolbar" => "basic", "height" => 150),  "class" => "c2", "attrp" => ' class="c2"'),
    array("type" => "file", "name" => "mximageG3", "title" => "file Limit 3", "params" => array("MAXFILES" => 3), "attrp" => ' class="c2"'),
    array("type" => "select", "name" => "mxselectG3", "title" => "Select", "validate" => "required", "attrp" => ' class="c2"'),
    array("type" => "checkbox", "name" => "mxcheckboxLUL", "title" => "Checkbox Linear", "validate" => ""),
    array("type" => "radio", "name" => "mxradioUL", "title" => "radio", "validate" => "checked:1",  "class" => "c2", "attrp" => ' class="c2"')
);

$arrFrmEditors = array(
    array("type" => "editor", "name" => "mxeditorF", "value" => $D["mxeditorF"], "title" => "editor full", "validate" => "required", "params" => array("toolbar" => "full")),
    array("type" => "editor", "name" => "mxeditorM", "value" => $D["mxeditorM"], "title" => "editor medium", "attrp" => ' class="c2"', "params" => array("height" => 150), "info" => '<span class="info">(Default)</span>'),
    array("type" => "editor", "name" => "mxeditorS", "value" => $D["mxeditorB"], "title" => "editor basic", "attrp" => ' class="c2"', "params" => array("toolbar" => "basic", "height" => 188))
);

$MXFRM = new mxForm();
$MXFRM->skip = array("mxtextarea", "validationG"); // for removing fields from other languages
$MXFRM->errMsg["mxtext"] = "SAMPLE ERROR MESSAGE NORMAL";
$MXFRM->errMsg["validationG"] = "SAMPLE ERROR MESSAGE FOR GROUP";
?>
<div class="wrap-right">
    <?php echo getPageNav(' <a href="#" class="button alert">ALERT</a> <a href="#" class="button popup">POPUP</a> <a href="#" class="button confirm">CONFIRM</a>'); ?>
    <form class="wrap-data" name="frmAddEdit" id="frmAddEdit" action="" method="post" enctype="multipart/form-data">
        <div class="wrap-form f40">
            <h2 class="form-head">GENERAL FIELDS <span class="info">validation, info message,custom error message,parent attributes,element attribute</span></h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrFrmCommon); ?>
            </ul>
        </div>
        <div class="wrap-form f30">
            <h2 class="form-head">DATE TIME: <span class="info">with tag:true param fieldName is mandatory else only pk is mandatory. Don't pass value if there is tagwrap params</span></h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrDateTime); ?>
            </ul>
        </div>
        <div class="wrap-form f30">
            <h2 class="form-head">FILE UPLOAD SAMPLE <span class="info">Params: EXT, W, H, MAXSIZE, MAXFILES All optional<br />Default is taken from settings</span></h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrFile); ?>
            </ul>
        </div>
        <div class="wrap-form">
            <h2 class="form-head">CHECKBOX AND RADIO</h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrFrmChkRdo); ?>
            </ul>
        </div>
        <div class="wrap-form">
            <h2 class="form-head">ADD ROWS WITH TABLE</h2>
            <?php echo $MXFRM->getFormG($arrFromGTD1); ?>
        </div>
        <div class="wrap-form">
            <h2 class="form-head">ADD ROWS WITH UL LI</h2>
            <?php //echo $MXFRM->getFormG($arrFromGUL, $arrD, 1); ?>
            <?php echo $MXFRM->getFormG(array("flds" => $arrFromGUL, "vals" => $arrD, "type" => 1)); ?>
        </div>
        <div class="wrap-form">
            <h2 class="form-head">EDITORS <span class="info">All parameters are optional, default is meduim</span></h2>
            <ul class="tbl-form">
                <?php echo $MXFRM->getForm($arrFrmEditors); ?>
            </ul>
        </div>
        <?php echo $MXFRM->closeForm(); ?>
    </form>
</div>
