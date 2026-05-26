<?php
//$MXSETTINGS["MULTILINGUAL"] = 0;
$MXSHOWREC = 10; // this for testing remove later
//$DB->vals = array($MXSTATUS);
//$DB->types = "i";
$D = array("mxtext" => "");
$arrSearch = array(
    array("type" => "text", "name" => "demoID", "value" => "", "title" => "#ID", "where" => "AND demoID=?"),
    array("type" => "text", "name" => "mxtext", "value" => $D["mxtext"], "title" => "Demo Title", "where" => "AND mxtext LIKE CONCAT('%',?,'%')"),
    //array("type" => "autocomplete", "name" => "mxautocomplete1", "value" => $D["mxautocomplete1"], "title" => "Autocomplete 1", "where" => "AND mxtext LIKE CONCAT('%',?,'%')")
);
//array("type" => "text", "name" => "mxtext", "value" => $D["mxtext"], "title" => "Demo Title", "where" => "AND mxtext LIKE CONCAT('%','?','%')"));
$MXFRM = new mxForm();
$strSearch = $MXFRM->getFormS($arrSearch);
$DB->vals = $MXFRM->vals;
array_unshift($DB->vals, $MXSTATUS);
$DB->types = "i" . $MXFRM->types;
$DB->sql = "SELECT " . $MXMOD['PK'] . " FROM `" . $DB->pre . $MXMOD["TBL"] . "` WHERE status=?" . $MXFRM->where . mxLangWhere();
//print_r($DB->vals);
//echo "\n".$DB->types."\n";
$DB->dbQuery();
$MXTOTREC = $DB->numRows;
if ($MXTOTREC < 1) {
    if ((!isset($MXFRM->where) || $MXFRM->where == "")) {
        $strSearch = "";
    }
}
echo $strSearch;
?>
<div class="wrap-right">
    <?php
    //echo getPageNav("",array("search","add","trash","print","paging")); 
    echo getPageNav();
    $strSubTbl = '<table class="tbl-list" border="0" cellspacing="2" cellpadding="6" width="100%">
				<thead>
					<tr>
						<th>Order <em>*</em></th><th>Title</th><th>Select <em>*</em></th><th>Validation</th>
					</tr>
				</thead>
				<tbody>
					<tr class="tbl-row">
						<td>Only text</td>
						<td><input type="text" placeholder="Enter Title"></td>
						<td><div class="select-box"><select><option value="">--SELECT--</option></select></div></td>
						<td><input type="text" placeholder="Enter Title"></td>
					</tr>
					<tr class="tbl-row">
						<td>Only text</td>
						<td><input type="text" placeholder="Enter Title"></td>
						<td><div class="select-box"><select><option value="">--SELECT--</option></select></div></td>
						<td><input type="text" placeholder="Enter Title"></td>
					</tr>
					<tr class="tbl-row">
						<td>Only text</td>
						<td><input type="text" placeholder="Enter Title"></td>
						<td><div class="select-box"><select><option value="">--SELECT--</option></select></div></td>
						<td><input type="text" placeholder="Enter Title"></td>
					</tr>
				</tbody>
			</table>';

    if ($MXTOTREC > 0) {
        $MXCOLS = array(
            array("#ID", "demoID", ' width="1%" align="center"'),
            array("mxfile", "mxfile", ' width="1%" align="center"'),
            array("mxtext", "mxtext", "", true),
            array("mxradio", "mxradio", ""),
            array("mxdate", "mxdate", ' align="center"'),
            array("mxdatetime", "mxdatetime", ' align="center"'),
            array("mxcheckboxs", "mxcheckboxs", ' align="center"'),
            
            array("Sample Subb Table", "subTable", ' align="center"')
        );
        $DB->vals = $MXFRM->vals;
        array_unshift($DB->vals, $MXSTATUS);
        //print_r($DB->vals);
        $DB->types = "i" . $MXFRM->types;

        $DB->sql = "SELECT * FROM `" . $DB->pre . $MXMOD["TBL"] . "` WHERE status = ?" . $MXFRM->where . mxLangWhere() . mxOrderBy("demoID DESC") . mxQryLimit();
        //echo "\nSQL: " . $DB->sql;
        //print_r($DB->vals);
        //echo "\nTYPES: " . $DB->types;
        //exit;
        $DB->dbRows();
        //print_r($DB->rows);
    ?>

        <div class="wrap-data">
            <table border="0" cellspacing="2" cellpadding="6" class="tbl-list">
                <thead>
                    <tr> <?php echo getListTitle($MXCOLS); ?></tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($DB->rows as $d) {
                        $d["subTable"] = $strSubTbl;
                        if ($d["mxfile"] != "") {
                            $arrFile = explode(",", $d["mxfile"]);
                            $d["mxfile"] = getFile(array("path" => $MXMOD["UDIR"]["mxfile"] . "/" . $arrFile[0], "title" => $d["mxtext"], "w" => 50, $d["mxtext"], "h" => 50, "attr" => ' rel="' . $arrFile[0] . '"'));
                        }
                    ?>
                        <tr> <?php echo getMAction("mid", $d["demoID"]); ?>
                            <?php foreach ($MXCOLS as $v) { ?>
                                <td <?php echo $v[2]; ?> title="<?php echo $v[0]; ?>">
                                    <?php
                                    if (isset($v[3])) {
                                        echo getViewEditUrl("id=" . $d["demoID"], $d[$v[1]]);
                                    } else {
                                        echo $d[$v[1]];
                                    }
                                    ?>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <div class="no-records">No records found</div>
    <?php } ?>
</div>