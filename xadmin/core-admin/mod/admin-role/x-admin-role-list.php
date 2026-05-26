<?php
$MXNOTRASHID = array(1);
$arrSearch = array(
    array("type" => "text", "name" => "roleID", "value" => "", "title" => "#ID", "where" => "AND roleID=?","dtype"=>"i"),
    array("type" => "text", "name" => "roleName", "title" => "Role Name", "where" => "AND roleName LIKE CONCAT('%',?,'%')","dtype"=>"s")
);
$MXFRM = new mxForm();
$strSearch = $MXFRM->getFormS($arrSearch);

$DB->vals = $MXFRM->vals;
array_unshift($DB->vals, $MXSTATUS);
$DB->types = "i" . $MXFRM->types;
$DB->sql = "SELECT " . $MXMOD["PK"] . " FROM `" . $DB->pre . $MXMOD["TBL"] . "` WHERE  status= ? " . $MXFRM->where;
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
                array("#ID", "roleID", ' width="1%" align="center" align="left"'),
                array("Role Name", "roleName", ' align="left"', true),
                array("Role Email", "roleEmail", ' align="left" width="1%" nowrap'),
                array("Landing Page", "rolePage", ' align="left" width="1%" nowrap'),
                array("Role Kay", "roleKey", ' align="left" width="1%" nowrap')
            );
            $DB->vals = $MXFRM->vals;
            array_unshift($DB->vals, $MXSTATUS);
            $DB->types = "i" . $MXFRM->types;

            $DB->sql = "SELECT * FROM `" . $DB->pre . $MXMOD["TBL"] . "` WHERE  status=? $MXFRM->where " . mxOrderBy("roleID DESC ") . mxQryLimit();
            $DB->dbRows();
        ?>
            <table border="0" width="100%" cellspacing="0" cellpadding="8" class="tbl-list no-resp">
                <thead>
                    <tr>
                        <?php echo getListTitle($MXCOLS); ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($DB->rows as $d) { ?>
                        <tr>
                            <?php echo getMAction("mid", $d["roleID"]); ?>
                            <?php foreach ($MXCOLS as $v) { ?>
                                <td<?php echo $v[2]; ?> title="<?php echo $v[0]; ?>">
                                    <?php
                                    if (isset($v[3])) {
                                        echo getViewEditUrl("id=" . $d["roleID"], $d[$v[1]]);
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
            <div class="no-records">No roles found</div>
        <?php } ?>
    </div>
</div>