<?php
/**
 * Dashboard data helpers — careers / HR overview.
 */

if (!function_exists("jaApplicationStatuses")) {
    $jaInc = dirname(__DIR__) . "/job-application/job-application-followup.inc.php";
    if (is_file($jaInc)) {
        require_once $jaInc;
    }
}

if (!function_exists("dashTableExists")) {
    function dashTableExists($table = "")
    {
        global $DB;
        $table = preg_replace('/[^a-z0-9_]/', '', (string) $table);
        if ($table === "") {
            return false;
        }
        $full = $DB->pre . $table;
        $DB->vals  = array();
        $DB->types = "";
        $DB->sql   = "SHOW TABLES LIKE '" . $full . "'";
        $DB->dbRow();
        return ($DB->numRows > 0);
    }
}

if (!function_exists("dashAdminDisplayName")) {
    function dashAdminDisplayName()
    {
        if (isset($_SESSION["MX"]["MXNAME"]) && trim($_SESSION["MX"]["MXNAME"]) !== "") {
            return trim($_SESSION["MX"]["MXNAME"]);
        }
        return "Admin";
    }
}

if (!function_exists("dashFormatDate")) {
    function dashFormatDate($v)
    {
        if (!isset($v) || trim((string) $v) === "" || $v === "0000-00-00 00:00:00") {
            return "&mdash;";
        }
        return htmlspecialchars(date("d M Y, H:i", strtotime($v)), ENT_QUOTES, "UTF-8");
    }
}

if (!function_exists("dashLoadStats")) {
    function dashLoadStats()
    {
        global $DB;
        $pre = $DB->pre;
        $stats = array(
            "applications"     => 0,
            "applicationsNew"  => 0,
            "postings"         => 0,
            "openings"         => 0,
            "followupsNew"     => 0,
            "pending"          => 0,
            "shortlisted"      => 0,
            "hasCareers"       => dashTableExists("job_application"),
        );

        if (!$stats["hasCareers"]) {
            return $stats;
        }

        $DB->vals  = array(1);
        $DB->types = "i";
        $DB->sql   = "SELECT COUNT(*) AS c FROM `" . $pre . "job_application` WHERE status=?";
        $DB->dbRow();
        $stats["applications"] = ($DB->numRows > 0) ? intval($DB->row["c"]) : 0;

        $DB->vals  = array(1);
        $DB->types = "i";
        $DB->sql   = "SELECT COUNT(*) AS c FROM `" . $pre . "job_application`"
            . " WHERE status=? AND createdAt >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        $DB->dbRow();
        $stats["applicationsNew"] = ($DB->numRows > 0) ? intval($DB->row["c"]) : 0;

        $DB->vals  = array(1, "pending");
        $DB->types = "is";
        $DB->sql   = "SELECT COUNT(*) AS c FROM `" . $pre . "job_application`"
            . " WHERE status=? AND applicationStatus=?";
        $DB->dbRow();
        $stats["pending"] = ($DB->numRows > 0) ? intval($DB->row["c"]) : 0;

        $DB->vals  = array(1, "shortlisted");
        $DB->types = "is";
        $DB->sql   = "SELECT COUNT(*) AS c FROM `" . $pre . "job_application`"
            . " WHERE status=? AND applicationStatus=?";
        $DB->dbRow();
        $stats["shortlisted"] = ($DB->numRows > 0) ? intval($DB->row["c"]) : 0;

        if (dashTableExists("job_posting")) {
            $DB->vals  = array(1);
            $DB->types = "i";
            $DB->sql   = "SELECT COUNT(*) AS c FROM `" . $pre . "job_posting` WHERE status=?";
            $DB->dbRow();
            $stats["postings"] = ($DB->numRows > 0) ? intval($DB->row["c"]) : 0;

            $DB->vals  = array(1);
            $DB->types = "i";
            $DB->sql   = "SELECT COALESCE(SUM(jobNoOfOpenings), 0) AS s FROM `" . $pre . "job_posting` WHERE status=?";
            $DB->dbRow();
            $stats["openings"] = ($DB->numRows > 0) ? intval($DB->row["s"]) : 0;
        }

        if (dashTableExists("job_application_followup")) {
            $DB->vals  = array(1);
            $DB->types = "i";
            $DB->sql   = "SELECT COUNT(*) AS c FROM `" . $pre . "job_application_followup`"
                . " WHERE status=? AND createdAt >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
            $DB->dbRow();
            $stats["followupsNew"] = ($DB->numRows > 0) ? intval($DB->row["c"]) : 0;
        }

        return $stats;
    }
}

if (!function_exists("dashLoadStatusBreakdown")) {
    function dashLoadStatusBreakdown()
    {
        global $DB;
        $rows = array();
        if (!dashTableExists("job_application")) {
            return $rows;
        }

        $all = function_exists("jaApplicationStatuses") ? jaApplicationStatuses() : array();
        $DB->vals  = array(1);
        $DB->types = "i";
        $DB->sql   = "SELECT applicationStatus, COUNT(*) AS c FROM `" . $DB->pre . "job_application`"
            . " WHERE status=? GROUP BY applicationStatus ORDER BY c DESC";
        $DB->dbRows();
        $max = 0;
        if ($DB->numRows > 0) {
            foreach ($DB->rows as $r) {
                $c = intval($r["c"]);
                if ($c > $max) {
                    $max = $c;
                }
                $code = isset($r["applicationStatus"]) ? trim((string) $r["applicationStatus"]) : "pending";
                if ($code === "") {
                    $code = "pending";
                }
                $label = isset($all[$code]) ? $all[$code] : ucfirst(str_replace("_", " ", $code));
                $rows[] = array("code" => $code, "label" => $label, "count" => $c);
            }
        }
        foreach ($rows as $k => $r) {
            $rows[$k]["pct"] = ($max > 0) ? round(($r["count"] / $max) * 100) : 0;
        }
        return $rows;
    }
}

if (!function_exists("dashLoadRecentApplications")) {
    function dashLoadRecentApplications($limit = 8)
    {
        global $DB;
        $limit = max(1, min(20, intval($limit)));
        if (!dashTableExists("job_application")) {
            return array();
        }

        $DB->vals  = array(1);
        $DB->types = "i";
        $DB->sql   = "SELECT M.applicationID, M.fullName, M.email, M.applicationStatus, M.createdAt,"
            . " P.jobTitle"
            . " FROM `" . $DB->pre . "job_application` AS M"
            . " LEFT JOIN `" . $DB->pre . "job_posting` AS P ON P.jobPostingID = M.jobPostingID"
            . " WHERE M.status=?"
            . " ORDER BY M.createdAt DESC, M.applicationID DESC"
            . " LIMIT " . $limit;
        $DB->dbRows();
        return ($DB->numRows > 0) ? $DB->rows : array();
    }
}

if (!function_exists("dashLoadRecentFollowups")) {
    function dashLoadRecentFollowups($limit = 6)
    {
        global $DB;
        $limit = max(1, min(20, intval($limit)));
        if (!dashTableExists("job_application_followup")) {
            return array();
        }

        $DB->vals  = array(1);
        $DB->types = "i";
        $DB->sql   = "SELECT F.followupID, F.applicationID, F.followupType, F.notes, F.createdAt,"
            . " F.adminUserName, F.applicationStatus, A.fullName"
            . " FROM `" . $DB->pre . "job_application_followup` AS F"
            . " LEFT JOIN `" . $DB->pre . "job_application` AS A ON A.applicationID = F.applicationID"
            . " WHERE F.status=?"
            . " ORDER BY F.createdAt DESC, F.followupID DESC"
            . " LIMIT " . $limit;
        $DB->dbRows();
        return ($DB->numRows > 0) ? $DB->rows : array();
    }
}

if (!function_exists("dashLoadTopJobs")) {
    function dashLoadTopJobs($limit = 5)
    {
        global $DB;
        $limit = max(1, min(15, intval($limit)));
        if (!dashTableExists("job_application") || !dashTableExists("job_posting")) {
            return array();
        }

        $DB->vals  = array(1);
        $DB->types = "i";
        $DB->sql   = "SELECT P.jobPostingID, P.jobTitle, P.jobDepartment, COUNT(M.applicationID) AS c"
            . " FROM `" . $DB->pre . "job_application` AS M"
            . " INNER JOIN `" . $DB->pre . "job_posting` AS P ON P.jobPostingID = M.jobPostingID"
            . " WHERE M.status=?"
            . " GROUP BY P.jobPostingID, P.jobTitle, P.jobDepartment"
            . " ORDER BY c DESC, P.jobTitle ASC"
            . " LIMIT " . $limit;
        $DB->dbRows();
        return ($DB->numRows > 0) ? $DB->rows : array();
    }
}

if (!function_exists("dashFollowupTypeLabel")) {
    function dashFollowupTypeLabel($code = "")
    {
        $all = function_exists("jaFollowupTypes") ? jaFollowupTypes() : array();
        $code = trim((string) $code);
        if ($code === "" || !isset($all[$code])) {
            return "Follow-up";
        }
        return $all[$code];
    }
}

if (!function_exists("dashLoadDashboard")) {
    function dashLoadDashboard()
    {
        return array(
            "adminName"   => dashAdminDisplayName(),
            "stats"       => dashLoadStats(),
            "statusRows"  => dashLoadStatusBreakdown(),
            "recentApps"  => dashLoadRecentApplications(8),
            "recentFu"    => dashLoadRecentFollowups(6),
            "topJobs"     => dashLoadTopJobs(5),
            "today"       => date("l, j F Y"),
        );
    }
}
