<?php
/**
 * Job application HR status + follow-up helpers.
 */

$jaInterviewerInc = dirname(__DIR__, 2) . "/core-admin/mod/admin-user/interviewer.inc.php";
if (is_file($jaInterviewerInc)) {
    require_once $jaInterviewerInc;
}

if (!function_exists("jaApplicationStatuses")) {
    function jaApplicationStatuses()
    {
        return array(
            "pending"      => "Pending",
            "interview scheduled"      => "interview scheduled",
            "shortlisted"  => "Shortlisted",
            "selected"     => "Selected",
            "rejected"     => "Rejected",
            "on_hold"      => "On hold",
        );
    }
}

if (!function_exists("jaFollowupTypes")) {
    function jaFollowupTypes()
    {
        return array(
            "no_response"          => "Candidate not responding",
            "callback_requested" => "Candidate asked to call back",
            "interview_scheduled"=> "Interview scheduled",
            "general_note"       => "General note",
        );
    }
}

if (!function_exists("jaStatusLabel")) {
    function jaStatusLabel($code = "")
    {
        $all = jaApplicationStatuses();
        $code = isset($code) ? trim((string) $code) : "";
        if ($code === "" || !isset($all[$code])) {
            return "Pending";
        }
        return $all[$code];
    }
}

if (!function_exists("jaStatusBadgeHtml")) {
    function jaStatusBadgeHtml($code = "", $extraClass = "")
    {
        $code = isset($code) && trim((string) $code) !== "" ? trim((string) $code) : "pending";
        $label = jaStatusLabel($code);
        $cls = "ja-status ja-status--" . preg_replace('/[^a-z0-9_]/', '', $code);
        if ($extraClass !== "") {
            $cls .= " " . $extraClass;
        }
        return '<span class="' . htmlspecialchars($cls, ENT_QUOTES, "UTF-8") . '" data-status="'
            . htmlspecialchars($code, ENT_QUOTES, "UTF-8") . '">'
            . htmlspecialchars($label, ENT_QUOTES, "UTF-8") . '</span>';
    }
}

if (!function_exists("jaInterviewerUserId")) {
    function jaInterviewerUserId()
    {
        if (!function_exists("ivIsInterviewerSession") || !ivIsInterviewerSession()) {
            return 0;
        }
        if (!isset($_SESSION["MX"]["MXID"]) || $_SESSION["MX"]["MXID"] === "SUPER") {
            return 0;
        }
        return intval($_SESSION["MX"]["MXID"]);
    }
}

if (!function_exists("jaCanAccessApplication")) {
    function jaCanAccessApplication($applicationID = 0)
    {
        $applicationID = intval($applicationID);
        if ($applicationID < 1) {
            return false;
        }
        if (!function_exists("ivIsInterviewerSession") || !ivIsInterviewerSession()) {
            return true;
        }
        $uid = jaInterviewerUserId();
        if ($uid < 1) {
            return false;
        }
        global $DB;
        $DB->vals  = array($applicationID, $uid, 1);
        $DB->types = "iii";
        $DB->sql   = "SELECT applicationID FROM `" . $DB->pre . "job_application`"
            . " WHERE applicationID=? AND interviewerUserID=? AND status=?";
        $DB->dbRow();
        return ($DB->numRows > 0);
    }
}

if (!function_exists("jaIsInterviewBooking")) {
    function jaIsInterviewBooking($status = "", $type = "")
    {
        return trim((string) $status) === "interview scheduled"
            && trim((string) $type) === "interview_scheduled";
    }
}

if (!function_exists("jaGetAdminMeta")) {
    function jaGetAdminMeta()
    {
        $uid = 0;
        $name = "Admin";
        if (isset($_SESSION["MX"]["MXID"])) {
            if ($_SESSION["MX"]["MXID"] === "SUPER") {
                $uid = 0;
                $name = "Super Admin";
            } else {
                $uid = intval($_SESSION["MX"]["MXID"]);
                if (isset($_SESSION["MX"]["MXNAME"]) && trim($_SESSION["MX"]["MXNAME"]) !== "") {
                    $name = $_SESSION["MX"]["MXNAME"];
                }
            }
        }
        return array("adminUserID" => $uid, "adminUserName" => $name);
    }
}

if (!function_exists("jaLoadFollowups")) {
    function jaLoadFollowups($applicationID = 0)
    {
        global $DB;
        $applicationID = intval($applicationID);
        if ($applicationID < 1) {
            return array();
        }
        $DB->vals  = array($applicationID, 1);
        $DB->types = "ii";
        $DB->sql   = "SELECT * FROM `" . $DB->pre . "job_application_followup`"
            . " WHERE applicationID=? AND status=?"
            . " ORDER BY createdAt DESC, followupID DESC";
        return $DB->dbRows();
    }
}

if (!function_exists("jaFollowupTypeLabel")) {
    function jaFollowupTypeLabel($type = "")
    {
        $all = jaFollowupTypes();
        return isset($all[$type]) ? $all[$type] : $type;
    }
}

if (!function_exists("jaFormatScheduled")) {
    function jaFormatScheduled($dt = "")
    {
        if (!isset($dt) || trim((string) $dt) === "" || $dt === "0000-00-00 00:00:00") {
            return "";
        }
        return date("d M Y, H:i", strtotime($dt));
    }
}

if (!function_exists("jaInterviewerListHtml")) {
    function jaInterviewerListHtml($row = array())
    {
        $name = isset($row["interviewerName"]) ? trim((string) $row["interviewerName"]) : "";
        $at   = isset($row["interviewScheduledAt"]) ? trim((string) $row["interviewScheduledAt"]) : "";
        $sched = jaFormatScheduled($at);

        if ($name === "" && $sched === "") {
            return '<span class="ja-na">&mdash;</span>';
        }

        $html = "";
        if ($name !== "") {
            $html .= '<span class="ja-list-interviewer-name">'
                . htmlspecialchars($name, ENT_QUOTES, "UTF-8") . '</span>';
        }
        if ($sched !== "") {
            $html .= '<span class="ja-list-interviewer-time">'
                . htmlspecialchars($sched, ENT_QUOTES, "UTF-8") . '</span>';
        }
        return $html;
    }
}

if (!function_exists("jaParseDatetimeLocal")) {
    function jaParseDatetimeLocal($raw = "")
    {
        $raw = trim((string) $raw);
        if ($raw === "") {
            return "";
        }
        $ts = strtotime($raw);
        if ($ts === false) {
            return "";
        }
        return date("Y-m-d H:i:s", $ts);
    }
}

if (!function_exists("jaSaveFollowup")) {
    function jaSaveFollowup($applicationID = 0, $data = array())
    {
        global $DB;
        $applicationID = intval($applicationID);
        if ($applicationID < 1) {
            return array("err" => 1, "msg" => "Invalid application.");
        }

        $D = jaLoadApplicationById($applicationID);
        if (!$D) {
            return array("err" => 1, "msg" => "Application not found.");
        }

        $types    = jaFollowupTypes();
        $statuses = jaApplicationStatuses();
        $type     = isset($data["followupType"]) ? trim((string) $data["followupType"]) : "";
        $notes    = isset($data["notes"]) ? trim((string) $data["notes"]) : "";
        $newStatus = isset($data["applicationStatus"]) ? trim((string) $data["applicationStatus"]) : "";

        if (!isset($types[$type])) {
            return array("err" => 1, "msg" => "Please select a follow-up type.");
        }
        if ($notes === "") {
            return array("err" => 1, "msg" => "Please enter notes.");
        }
        if ($newStatus === "" || !isset($statuses[$newStatus])) {
            return array("err" => 1, "msg" => "Please select application status.");
        }

        $scheduledAt = "";
        $interviewerUserID = 0;
        $interviewScheduledAt = "";

        if (jaIsInterviewBooking($newStatus, $type)) {
            if (!function_exists("ivInterviewScheduledDatetime")) {
                return array("err" => 1, "msg" => "Interviewer scheduling is not available. Run the database migration.");
            }
            $interviewerUserID = isset($data["interviewerUserID"]) ? intval($data["interviewerUserID"]) : 0;
            $interviewDate     = isset($data["interviewDate"]) ? trim((string) $data["interviewDate"]) : "";
            $slotHour          = isset($data["interviewSlotHour"]) ? intval($data["interviewSlotHour"]) : 0;
            if ($interviewerUserID < 1) {
                return array("err" => 1, "msg" => "Please select an interviewer.");
            }
            if ($interviewDate === "") {
                return array("err" => 1, "msg" => "Please select an interview date.");
            }
            if (!in_array($slotHour, ivSlotHours(), true)) {
                return array("err" => 1, "msg" => "Please select an interview time slot.");
            }
            if (!ivInterviewerHasSlot($interviewerUserID, $interviewDate, $slotHour)) {
                return array("err" => 1, "msg" => "That slot is not available for the selected interviewer.");
            }
            $interviewScheduledAt = ivInterviewScheduledDatetime($interviewDate, $slotHour);
            if ($interviewScheduledAt === "") {
                return array("err" => 1, "msg" => "Invalid interview date or time.");
            }
            if (ivIsSlotBooked($interviewerUserID, $interviewScheduledAt, $applicationID)) {
                return array("err" => 1, "msg" => "That slot is already booked. Choose another time.");
            }
            $scheduledAt = $interviewScheduledAt;
        } elseif (in_array($type, array("callback_requested", "interview_scheduled"), true)) {
            $scheduledAt = jaParseDatetimeLocal(isset($data["scheduledAt"]) ? $data["scheduledAt"] : "");
            if ($scheduledAt === "") {
                $lbl = ($type === "interview_scheduled") ? "interview date & time" : "callback date & time";
                return array("err" => 1, "msg" => "Please enter " . $lbl . ".");
            }
        } elseif (isset($data["scheduledAt"]) && trim((string) $data["scheduledAt"]) !== "") {
            $scheduledAt = jaParseDatetimeLocal($data["scheduledAt"]);
        }

        $admin = jaGetAdminMeta();
        $now   = date("Y-m-d H:i:s");

        $DB->table = $DB->pre . "job_application_followup";
        $DB->data  = array(
            "applicationID"     => $applicationID,
            "followupType"      => $type,
            "notes"             => $notes,
            "applicationStatus" => $newStatus,
            "adminUserName"     => $admin["adminUserName"],
            "createdAt"         => $now,
            "status"            => 1,
        );
        if ($scheduledAt !== "") {
            $DB->data["scheduledAt"] = $scheduledAt;
        }
        if ($admin["adminUserID"] > 0) {
            $DB->data["adminUserID"] = $admin["adminUserID"];
        }
        if (!$DB->dbInsert()) {
            return array("err" => 1, "msg" => "Could not save follow-up.");
        }

        $DB->table = $DB->pre . "job_application";
        $DB->data  = array("applicationStatus" => $newStatus);
        if ($interviewScheduledAt !== "" && $interviewerUserID > 0) {
            $DB->data["interviewerUserID"]     = $interviewerUserID;
            $DB->data["interviewScheduledAt"] = $interviewScheduledAt;
        }
        $DB->dbUpdate("applicationID='" . $applicationID . "'");

        return array(
            "err"               => 0,
            "msg"               => "Follow-up saved.",
            "applicationStatus" => $newStatus,
            "statusBadge"       => jaStatusBadgeHtml($newStatus, "ja-status--list"),
            "followupID"        => $DB->insertID,
        );
    }
}

if (!function_exists("jaRenderFollowupPanelHtml")) {
    function jaRenderFollowupPanelHtml($D = array(), $followups = array())
    {
        if (!is_array($D) || count($D) === 0) {
            return '<div class="no-records">Application not found.</div>';
        }

        $appId = intval($D["applicationID"]);
        $curStatus = isset($D["applicationStatus"]) && trim($D["applicationStatus"]) !== ""
            ? trim($D["applicationStatus"]) : "pending";
        $statuses = jaApplicationStatuses();
        $types    = jaFollowupTypes();
        $jaInterviewers = function_exists("ivListInterviewers") ? ivListInterviewers() : array();
        $jaHrCanSchedule = !function_exists("ivIsInterviewerSession") || !ivIsInterviewerSession();

        ob_start();
        include __DIR__ . "/job-application-followup-panel.php";
        return ob_get_clean();
    }
}
