<?php

/**

 * Job Applications — admin list view.

 */

if (!function_exists("jaApplicationStatuses")) {
    require_once __DIR__ . "/job-application-followup.inc.php";
}

$jaIvUserFilter = 0;
$jaIvWhere      = "";
if (function_exists("ivIsInterviewerSession") && ivIsInterviewerSession()) {
    $jaIvUserFilter = jaInterviewerUserId();
    if ($jaIvUserFilter > 0) {
        $jaIvWhere = " AND M.interviewerUserID=?";
    }
}
$jaIsInterviewerList = ($jaIvUserFilter > 0);

$jaStatusFilter = isset($_GET["applicationStatus"]) ? trim($_GET["applicationStatus"]) : "";
$jaStatusOpts   = '<option value="">All statuses</option>';
foreach (jaApplicationStatuses() as $code => $lbl) {
    $sel = ($jaStatusFilter === $code) ? ' selected' : '';
    $jaStatusOpts .= '<option value="' . htmlspecialchars($code, ENT_QUOTES, "UTF-8") . '"' . $sel . '>'
        . htmlspecialchars($lbl, ENT_QUOTES, "UTF-8") . '</option>';
}

$arrSearch = array(

    array("type" => "text", "name" => "applicationID", "title" => "#ID",      "where" => "AND M.applicationID=?",                        "dtype" => "i"),

    array("type" => "text", "name" => "fullName",      "title" => "Name",     "where" => "AND M.fullName LIKE CONCAT('%',?,'%')",        "dtype" => "s"),

    array("type" => "text", "name" => "email",         "title" => "Email",    "where" => "AND M.email LIKE CONCAT('%',?,'%')",           "dtype" => "s"),

    array("type" => "text", "name" => "mobile",        "title" => "Mobile",   "where" => "AND M.mobile LIKE CONCAT('%',?,'%')",          "dtype" => "s"),

    array("type" => "text", "name" => "jobTitle",      "title" => "Job",      "where" => "AND P.jobTitle LIKE CONCAT('%',?,'%')",        "dtype" => "s"),

    array("type" => "select", "name" => "applicationStatus", "value" => $jaStatusOpts, "title" => "HR Status", "where" => "AND M.applicationStatus=?", "dtype" => "s"),

);



$MXFRM = new mxForm(false, true);

$strSearch = $MXFRM->getFormS($arrSearch, false, true);



$DB->vals  = $MXFRM->vals;

array_unshift($DB->vals, $MXSTATUS);

$DB->types = "i" . $MXFRM->types;

if ($jaIvWhere !== "") {
    $DB->vals[] = $jaIvUserFilter;
    $DB->types .= "i";
}

$DB->sql   = "SELECT M.applicationID"

    . " FROM `" . $DB->pre . $MXMOD["TBL"] . "` AS M"

    . " LEFT JOIN `" . $DB->pre . "job_posting` AS P ON P.jobPostingID = M.jobPostingID"

    . " WHERE M.status=?" . $MXFRM->where . $jaIvWhere;

$DB->dbQuery();

$MXTOTREC = $DB->numRows;



if ($MXTOTREC < 1) {

    if ((!isset($MXFRM->where) || $MXFRM->where == "")) {

        $strSearch = "";

    }

}

echo $strSearch;



include __DIR__ . "/job-application-brand-styles.php";
include __DIR__ . "/job-application-detail-styles.php";
include __DIR__ . "/job-application-followup-styles.php";

?>

<div class="wrap-right">

    <?php echo getPageNav("", "", $jaIsInterviewerList ? array() : array("add")); ?>

    <div class="wrap-data">

        <?php

        if ($MXTOTREC > 0) {

            $MXCOLS = array(

                array("#ID",        "applicationID",     ' width="1%" align="center" title="ID"'),

                array("Name",       "fullName",          ' align="left" title="Name"'),

                array("Email",      "email",             ' align="left" title="Email"'),

                array("Mobile",     "mobile",            ' align="left" title="Mobile"'),

                array("Job",        "jobTitle",          ' align="left" title="Job"'),

                array("Experience", "totalExperience",   ' align="left" title="Experience"'),

                array("Location",   "currentLocation",   ' align="left" title="Location"'),

                array("Applied On", "createdAtFmt",      ' width="1%" nowrap align="left" title="Applied On"'),

                array("Interviewer", "interviewerFmt",   ' width="1%" nowrap align="left" title="Interviewer"'),

                array("HR Status",  "applicationStatusFmt", ' width="1%" nowrap align="center" title="HR Status"'),

                array("",           "_actions",          ' width="1%" nowrap align="center" title="Actions"'),

            );



            $DB->vals = $MXFRM->vals;

            array_unshift($DB->vals, $MXSTATUS);

            $DB->types = "i" . $MXFRM->types;

            if ($jaIvWhere !== "") {
                $DB->vals[] = $jaIvUserFilter;
                $DB->types .= "i";
            }

            $DB->sql   = "SELECT M.*, P.jobTitle, IV.displayName AS interviewerName"

                . " FROM `" . $DB->pre . $MXMOD["TBL"] . "` AS M"

                . " LEFT JOIN `" . $DB->pre . "job_posting` AS P ON P.jobPostingID = M.jobPostingID"

                . " LEFT JOIN `" . $DB->pre . "x_admin_user` AS IV ON IV.userID = M.interviewerUserID"

                . " WHERE M.status=?" . $MXFRM->where . $jaIvWhere

                . mxOrderBy(" M.createdAt DESC, M.applicationID DESC ")

                . " LIMIT $MXOFFSET,$MXSHOWREC";

            $DB->dbRows();

        ?>

            <table width="100%" border="0" cellspacing="2" cellpadding="6" class="tbl-list">

                <thead>

                    <tr>

                        <?php echo getListTitle($MXCOLS); ?>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($DB->rows as $d) {

                        $d["jobTitle"]     = isset($d["jobTitle"]) && $d["jobTitle"] !== "" ? $d["jobTitle"] : '<em style="color:#999">deleted posting</em>';

                        $d["createdAtFmt"] = isset($d["createdAt"]) && $d["createdAt"] ? date("d M Y, H:i", strtotime($d["createdAt"])) : "&mdash;";

                        $hrStatus = isset($d["applicationStatus"]) && trim($d["applicationStatus"]) !== ""
                            ? trim($d["applicationStatus"]) : "pending";
                        $d["applicationStatusFmt"] = jaStatusBadgeHtml($hrStatus, "ja-status--list");
                        $d["interviewerFmt"]       = jaInterviewerListHtml($d);

                        $aid = intval($d["applicationID"]);
                        $cName = isset($d["fullName"]) ? htmlspecialchars($d["fullName"], ENT_QUOTES, "UTF-8") : "";
                        $d["_actions"] = '<div class="ja-list-actions">'
                            . '<button type="button" class="ja-btn-view" data-application-id="' . $aid . '" data-candidate-name="' . $cName . '" title="View application">View Details</button>';
                        if (!$jaIsInterviewerList) {
                            $d["_actions"] .= '<button type="button" class="ja-btn-followup" data-application-id="' . $aid . '" data-candidate-name="' . $cName . '" title="HR follow-up">Followup Details</button>';
                        }
                        $d["_actions"] .= '</div>';

                    ?>

                        <tr>

                            <?php echo getMAction("mid", $d["applicationID"]); ?>

                            <?php foreach ($MXCOLS as $v) { ?>

                                <td<?php echo $v[2]; ?> title="<?php echo htmlspecialchars($v[0] !== "" ? $v[0] : "Actions", ENT_QUOTES, "UTF-8"); ?>">

                                    <?php

                                    if ($v[1] === "_actions") {

                                        echo $d["_actions"];

                                    } elseif ($v[1] === "applicationStatusFmt") {

                                        echo '<span class="ja-status-cell" data-application-id="' . intval($d["applicationID"]) . '">' . $d["applicationStatusFmt"] . '</span>';

                                    } elseif ($v[1] === "interviewerFmt") {

                                        echo '<span class="ja-interviewer-cell" data-application-id="' . intval($d["applicationID"]) . '">' . $d["interviewerFmt"] . '</span>';

                                    } else {

                                        echo isset($d[$v[1]]) ? $d[$v[1]] : "";

                                    }

                                    ?>

                                </td>

                            <?php } ?>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        <?php } else { ?>

            <div class="no-records">No applications received yet.</div>

        <?php } ?>

    </div>

</div>



<div class="mxdialog ja-ja-modal" id="jaApplicationDetailModal" aria-hidden="true">

    <div class="body ja-ja-shell">

        <header class="ja-ja-topbar">
            <div class="ja-ja-topbar-text">
                <div class="ja-ja-topbar-title">Application details</div>
                <div class="ja-ja-topbar-sub" id="jaModalSubtitle">Select an application to review</div>
            </div>
            <button type="button" class="ja-ja-close" data-ja-modal-close aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </header>

        <div class="ja-ja-scroll" id="jaApplicationDetailBody">
            <div class="ja-loading">Loading&hellip;</div>
        </div>

    </div>

</div>



<div class="mxdialog ja-ja-modal" id="jaFollowupModal" aria-hidden="true">

    <div class="body ja-ja-shell">

        <header class="ja-ja-topbar">
            <div class="ja-ja-topbar-text">
                <div class="ja-ja-topbar-title">Follow-up details</div>
                <div class="ja-ja-topbar-sub" id="jaFollowupSubtitle">HR call log &amp; status</div>
            </div>
            <button type="button" class="ja-ja-close" data-ja-followup-close aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </header>

        <div class="ja-ja-scroll" id="jaFollowupBody">
            <div class="ja-loading">Loading&hellip;</div>
        </div>

    </div>

</div>



<script type="text/javascript" src="<?php echo mxGetUrl(ADMINURL . '/mod/job-application/inc/js/x-job-application-list.js'); ?>"></script>


