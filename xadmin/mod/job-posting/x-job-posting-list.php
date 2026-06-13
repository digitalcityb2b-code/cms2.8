<?php
$arrSearch = array(
    array("type" => "text", "name" => "jobPostingID",  "title" => "#ID",         "where" => "AND jobPostingID=?",                       "dtype" => "i"),
    array("type" => "text", "name" => "jobTitle",      "title" => "Job Title",   "where" => "AND jobTitle LIKE CONCAT('%',?,'%')",      "dtype" => "s"),
    array("type" => "text", "name" => "jobDepartment", "title" => "Department",  "where" => "AND jobDepartment LIKE CONCAT('%',?,'%')", "dtype" => "s"),
    array("type" => "text", "name" => "jobLocation",   "title" => "Location",    "where" => "AND jobLocation LIKE CONCAT('%',?,'%')",   "dtype" => "s"),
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
                array("#ID",         "jobPostingID",    ' width="1%" align="center" title="ID"', true),
                array("Job Title",   "jobTitle",        ' align="left" title="Job Title"'),
                array("Department",  "jobDepartment",   ' align="left" title="Department"'),
                array("Location",    "jobLocation",     ' align="left" title="Location"'),
                array("Type",        "jobTypeName",   ' align="left" title="Job Type"'),
                array("Openings",    "jobNoOfOpenings", ' width="1%" align="center" title="Openings"'),
            );

            $DB->vals = $MXFRM->vals;
            array_unshift($DB->vals, $MXSTATUS);
            $DB->types = "i" . $MXFRM->types;
            $DB->sql   = "SELECT M.*, T.jobtypeTitle AS jobTypeName"
                . " FROM `" . $DB->pre . $MXMOD["TBL"] . "` AS M"
                . " LEFT JOIN `" . $DB->pre . "jobtype` AS T ON T.jobtypeID = M.jobTypeID"
                . " WHERE M.status=?" . $MXFRM->where . mxLangWhere("M.")
                . mxOrderBy(" M.jobPostingID DESC ") . " LIMIT $MXOFFSET,$MXSHOWREC";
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
                            <?php echo getMAction("mid", $d["jobPostingID"]); ?>
                            <?php foreach ($MXCOLS as $v) { ?>
                                <td<?php echo $v[2]; ?> title="<?php echo $v[0]; ?>">
                                    <?php
                                    if (isset($v[3])) {
                                        echo getViewEditUrl("id=" . $d["jobPostingID"], $d[$v[1]], $d["langChild"]);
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
