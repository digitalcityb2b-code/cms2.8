<?php
$arrSearch = array(
    array("type" => "text", "name" => "jobtypeID",    "title" => "#ID",       "where" => "AND jobtypeID=?",                       "dtype" => "i"),
    array("type" => "text", "name" => "jobtypeTitle", "title" => "Job Title", "where" => "AND jobtypeTitle LIKE CONCAT('%',?,'%')", "dtype" => "s"),
);

$MXFRM = new mxForm(false, true);
$strSearch = $MXFRM->getFormS($arrSearch, false, true);

$DB->vals = $MXFRM->vals;
array_unshift($DB->vals, $MXSTATUS);
$DB->types = "i" . $MXFRM->types;
$DB->sql   = "SELECT " . $MXMOD["PK"] . " FROM `" . $DB->pre . $MXMOD["TBL"] . "` WHERE status=?" . $MXFRM->where . mxLangWhere();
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
    <?php echo getPageNav(); ?>
    <div class="wrap-data">
        <?php
        if ($MXTOTREC > 0) {
            $MXCOLS = array(
                array("#ID",           "jobtypeID",    ' width="1%" align="center" title="ID"', true),
                array("Job Type",      "jobtypeTitle", ' align="left" title="Job Type"'),
                array("URI",           "seoUri",       ' align="left" title="URI"'),
                array("Display Order", "xOrder",       ' width="1%" nowrap align="center" title="Display Order"')
            );

            $DB->vals = $MXFRM->vals;
            array_unshift($DB->vals, $MXSTATUS);
            $DB->types = "i" . $MXFRM->types;
            $DB->sql   = "SELECT * FROM `" . $DB->pre . $MXMOD["TBL"] . "` WHERE status=?" . $MXFRM->where . mxLangWhere() . mxOrderBy(" xOrder ASC, jobtypeID DESC ") . " LIMIT $MXOFFSET,$MXSHOWREC";
            $DB->dbRows();
        ?>
            <table width="100%" border="0" cellspacing="2" cellpadding="6" class="tbl-list">
                <thead>
                    <tr>
                        <?php echo getListTitle($MXCOLS); ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($DB->rows as $d) { ?>
                        <tr>
                            <?php echo getMAction("mid", $d["jobtypeID"]); ?>
                            <?php foreach ($MXCOLS as $v) { ?>
                                <td<?php echo $v[2]; ?> title="<?php echo $v[0]; ?>">
                                    <?php
                                    if (isset($v[3])) {
                                        echo getViewEditUrl("id=" . $d["jobtypeID"], $d[$v[1]], $d["langChild"]);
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
        <?php } else { ?>
            <div class="no-records">No records found</div>
        <?php } ?>
    </div>
</div>
