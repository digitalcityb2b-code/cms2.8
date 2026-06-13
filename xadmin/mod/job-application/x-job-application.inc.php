<?php
/**
 * Job Application admin module.
 * - Page render: registers table/PK for trash & list queries.
 * - AJAX: GET_DETAIL, GET_FOLLOWUP, SAVE_FOLLOWUP
 */

require_once __DIR__ . "/job-application-followup.inc.php";

if (!function_exists("jaVal")) {
    function jaVal($v)
    {
        if (!isset($v) || trim((string) $v) === "") return '<span class="ja-na">&mdash;</span>';
        return htmlspecialchars($v, ENT_QUOTES, "UTF-8");
    }
}

if (!function_exists("jaLink")) {
    function jaLink($url)
    {
        if (!isset($url) || trim((string) $url) === "") return '<span class="ja-na">&mdash;</span>';
        $safe = htmlspecialchars($url, ENT_QUOTES, "UTF-8");
        return '<a href="' . $safe . '" target="_blank" rel="noopener noreferrer">' . $safe . '</a>';
    }
}

if (!function_exists("jaDate")) {
    function jaDate($v)
    {
        if (!isset($v) || trim((string) $v) === "" || $v === "0000-00-00 00:00:00") return '<span class="ja-na">&mdash;</span>';
        return date("d M Y, H:i:s", strtotime($v));
    }
}

/**
 * Load one application row joined to its job posting.
 */
function jaLoadApplicationById($id = 0)
{
    global $DB, $MXMOD;
    $id = intval($id);
    if ($id < 1) return null;

    $DB->vals  = array($id);
    $DB->types = "i";
    $DB->sql   = "SELECT M.*, P.jobTitle, P.jobDepartment, P.jobLocation AS postingLocation, P.seoUri AS postingSlug,"
        . " IV.displayName AS interviewerName"
        . " FROM `" . $DB->pre . $MXMOD["TBL"] . "` AS M"
        . " LEFT JOIN `" . $DB->pre . "job_posting` AS P ON P.jobPostingID = M.jobPostingID"
        . " LEFT JOIN `" . $DB->pre . "x_admin_user` AS IV ON IV.userID = M.interviewerUserID"
        . " WHERE M.applicationID=?";
    $DB->dbRow();
    if ($DB->numRows < 1) return null;
    return $DB->row;
}

/**
 * Render the detail markup (used by view page + list modal).
 */
function jaRenderApplicationDetailHtml($D = array(), $context = "page")
{
    if (!is_array($D) || count($D) === 0) {
        return '<div class="no-records">Application not found.</div>';
    }

    $context = ($context === "modal") ? "modal" : "page";

    $resumePath = "";
    $resumeURL  = "";
    $resumeName = isset($D["resumeFile"]) ? trim($D["resumeFile"]) : "";
    if ($resumeName !== "") {
        $resumePath = UPLOADPATH . "/job_application/" . $resumeName;
        $resumeURL  = UPLOADURL  . "/job_application/" . rawurlencode($resumeName);
    }
    $resumeExists = ($resumeName !== "" && file_exists($resumePath));
    $resumeExt    = $resumeName !== "" ? strtoupper(pathinfo($resumeName, PATHINFO_EXTENSION)) : "";
    $resumeSize   = $resumeExists ? formatFileSize(filesize($resumePath)) : "";

    $initials = "";
    if (isset($D["fullName"]) && trim($D["fullName"]) !== "") {
        $parts = preg_split('/\s+/', trim($D["fullName"]));
        foreach (array_slice($parts, 0, 2) as $p) {
            $initials .= strtoupper(substr($p, 0, 1));
        }
    }
    if ($initials === "") {
        $initials = "?";
    }

    $statusVal = isset($D["status"]) ? intval($D["status"]) : 0;
    $applicationStatus = isset($D["applicationStatus"]) && trim($D["applicationStatus"]) !== ""
        ? trim($D["applicationStatus"]) : "pending";
    $jaDetailContext = $context;

    ob_start();
    include __DIR__ . "/job-application-detail-body.php";
    return ob_get_clean();
}

// -------------------------------------------------------------------------
// AJAX
// -------------------------------------------------------------------------
if (isset($_REQUEST["xAction"])) {
    require_once("../../../core/core.inc.php");

    global $MXMOD, $TPL;
    if (!isset($TPL) || !is_object($TPL)) {
        $TPL = new stdClass();
        $TPL->modName = isset($_REQUEST["modName"]) ? preg_replace('/[^a-z0-9\-]/', '', $_REQUEST["modName"]) : "job-application";
    }
    if (function_exists("setModVars")) {
        setModVars(array(
            "TBL" => "job_application",
            "PK"  => "applicationID",
        ));
    } else {
        $MXMOD = array("TBL" => "job_application", "PK" => "applicationID");
    }

    $MXRES = mxCheckRequest();
    if ($MXRES["err"] == 0) {
        switch ($_REQUEST["xAction"]) {
            case "GET_INTERVIEWER_SLOTS":
                $ivUser = isset($_REQUEST["interviewerUserID"]) ? intval($_REQUEST["interviewerUserID"]) : 0;
                $ivDate = isset($_REQUEST["interviewDate"]) ? trim((string) $_REQUEST["interviewDate"]) : "";
                $appId  = isset($_REQUEST["applicationID"]) ? intval($_REQUEST["applicationID"]) : 0;
                if (!function_exists("ivGetBookableSlots")) {
                    $MXRES["err"] = 1;
                    $MXRES["msg"] = "Interviewer scheduling is not available.";
                    break;
                }
                $MXRES["err"]   = 0;
                $MXRES["msg"]   = "";
                $MXRES["slots"] = ivGetBookableSlots($ivUser, $ivDate, $appId);
                break;

            case "GET_DETAIL":
                $id = isset($_REQUEST["id"]) ? intval($_REQUEST["id"]) : 0;
                if ($id > 0 && !jaCanAccessApplication($id)) {
                    $MXRES["err"] = 1;
                    $MXRES["msg"] = "You do not have access to this application.";
                    break;
                }
                $D    = jaLoadApplicationById($id);
                if ($D) {
                    $MXRES["err"]  = 0;
                    $MXRES["msg"]  = "";
                    $MXRES["html"] = jaRenderApplicationDetailHtml($D, "modal");
                } else {
                    $MXRES["err"] = 1;
                    $MXRES["msg"] = "Application not found.";
                }
                break;

            case "GET_FOLLOWUP":
                $id = isset($_REQUEST["id"]) ? intval($_REQUEST["id"]) : 0;
                if ($id > 0 && !jaCanAccessApplication($id)) {
                    $MXRES["err"] = 1;
                    $MXRES["msg"] = "You do not have access to this application.";
                    break;
                }
                if (function_exists("ivIsInterviewerSession") && ivIsInterviewerSession()) {
                    $MXRES["err"] = 1;
                    $MXRES["msg"] = "Follow-up is available to HR only.";
                    break;
                }
                $D  = jaLoadApplicationById($id);
                if ($D) {
                    $followups = jaLoadFollowups($id);
                    $MXRES["err"]  = 0;
                    $MXRES["msg"]  = "";
                    $MXRES["html"] = jaRenderFollowupPanelHtml($D, $followups);
                } else {
                    $MXRES["err"] = 1;
                    $MXRES["msg"] = "Application not found.";
                }
                break;

            case "SAVE_FOLLOWUP":
                if (function_exists("ivIsInterviewerSession") && ivIsInterviewerSession()) {
                    $MXRES["err"] = 1;
                    $MXRES["msg"] = "Follow-up is available to HR only.";
                    break;
                }
                $id = isset($_REQUEST["applicationID"]) ? intval($_REQUEST["applicationID"]) : 0;
                $save = jaSaveFollowup($id, $_REQUEST);
                $MXRES["err"] = $save["err"];
                $MXRES["msg"] = $save["msg"];
                if ($save["err"] == 0) {
                    $MXRES["applicationStatus"] = $save["applicationStatus"];
                    $MXRES["statusBadge"]       = $save["statusBadge"];
                    $D = jaLoadApplicationById($id);
                    $MXRES["html"] = jaRenderFollowupPanelHtml($D, jaLoadFollowups($id));
                }
                break;
        }
    }
    echo json_encode($MXRES);
    exit;
}

// -------------------------------------------------------------------------
// Page render bootstrap
// -------------------------------------------------------------------------
if (function_exists("setModVars")) {
    setModVars(array(
        "TBL" => "job_application",
        "PK"  => "applicationID",
    ));
}
