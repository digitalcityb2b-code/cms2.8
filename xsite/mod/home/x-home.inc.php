<?php
/**
 * Home page data loader + AJAX endpoints.
 *
 * Page-render path (called by xsite router):
 *   Loads active job postings + grouped details and exposes them to x-home.php
 *   via $MXJOBS_GROUPS. Also seeds session vars for the job-application form
 *   (table name, primary key, upload directory) so the AJAX submit flow has
 *   everything it needs.
 *
 * AJAX path (xAction posted directly to this script):
 *   - APPLY_JOB   Validates + persists a new row into mx_job_application.
 */

// =========================================================================
// AJAX endpoints (handled before any page-render code).
// =========================================================================
if (isset($_REQUEST["xAction"])) {
    require_once "../../../core/core.inc.php";

    $MXRES = mxCheckRequest(false, true); // public form: no admin login, no JWT requirement

    if ($MXRES["err"] == 0) {
        switch ($_REQUEST["xAction"]) {
            case "APPLY_JOB":
                $MXRES = applyJob();
                break;
            case "GET_CAPTCHA":
                $MXRES = array("err" => 0, "captcha" => vjGenerateCaptcha());
                break;
        }
    }
    echo json_encode($MXRES);
    return;
}

/**
 * Generate a fresh math CAPTCHA, persist the answer in $_SESSION, and
 * return the public-facing parts (id + question + svg).
 */
function vjGenerateCaptcha()
{
    $a = mt_rand(1, 9);
    $b = mt_rand(1, 9);
    $op = mt_rand(0, 1) === 0 ? "+" : "-";
    if ($op === "-" && $b > $a) { $tmp = $a; $a = $b; $b = $tmp; } // keep result non-negative
    $answer = ($op === "+") ? ($a + $b) : ($a - $b);

    $id = bin2hex(random_bytes(8));
    if (!isset($_SESSION["MX"])) $_SESSION["MX"] = array();
    if (!isset($_SESSION["MX"]["jobAppCaptchas"])) $_SESSION["MX"]["jobAppCaptchas"] = array();

    // Keep only the latest 5 active CAPTCHAs per session to bound memory.
    $store = &$_SESSION["MX"]["jobAppCaptchas"];
    $store[$id] = array("answer" => (string) $answer, "ts" => time());
    if (count($store) > 5) {
        $store = array_slice($store, -5, null, true);
    }

    return array(
        "id"       => $id,
        "question" => $a . " " . $op . " " . $b . " = ?",
    );
}

/**
 * Verify a CAPTCHA token + user answer; consume the token regardless of
 * outcome so a single token can't be reused.
 */
function vjVerifyCaptcha($id, $userAnswer)
{
    if (!isset($_SESSION["MX"]["jobAppCaptchas"][$id])) return false;
    $rec = $_SESSION["MX"]["jobAppCaptchas"][$id];
    unset($_SESSION["MX"]["jobAppCaptchas"][$id]);
    if ((time() - intval($rec["ts"])) > 1800) return false; // 30 min ttl
    return trim((string) $userAnswer) === $rec["answer"];
}

/**
 * Save a new job application submission.
 * Returns the standard CMS AJAX response shape: {err, msg, ...}.
 */
function applyJob()
{
    global $DB;
    $response = array("err" => 1, "msg" => "Something went wrong. Please try again.");

    // CAPTCHA must be verified before we do any other work.
    $captchaID  = isset($_POST["captchaID"])     ? trim((string) $_POST["captchaID"])     : "";
    $captchaAns = isset($_POST["captchaAnswer"]) ? trim((string) $_POST["captchaAnswer"]) : "";
    if (!vjVerifyCaptcha($captchaID, $captchaAns)) {
        $response["msg"]            = "CAPTCHA check failed. Please try the new question.";
        $response["captchaInvalid"] = 1;
        $response["captcha"]        = vjGenerateCaptcha();
        return $response;
    }

    $jobPostingID = isset($_POST["jobPostingID"]) ? intval($_POST["jobPostingID"]) : 0;
    if ($jobPostingID < 1) {
        $response["msg"] = "Invalid job posting.";
        return $response;
    }

    // Make sure the posting still exists and is active.
    $DB->vals  = array(1, $jobPostingID);
    $DB->types = "ii";
    $DB->sql   = "SELECT jobPostingID FROM `" . $DB->pre . "job_posting` WHERE status=? AND jobPostingID=?";
    $DB->dbRow();
    if ($DB->numRows < 1) {
        $response["msg"] = "This job posting is no longer available.";
        return $response;
    }

    // Resume: mxFileUpload (invoked from mxCheckRequest) has already moved
    // the file into uploads/job_application/ and populated $MXRES.
    // The return shape varies:
    //   - admin file widget (name="resumeFile[]") => array: ["resumeFile" => [0 => "saved.pdf"]]
    //   - plain single <input type=file name="resumeFile"> => scalar string "saved.pdf"
    global $MXRES;
    $resumeFile = "";
    if (isset($MXRES["data"]["fileName"])) {
        $payload = $MXRES["data"]["fileName"];
        if (is_array($payload)) {
            if (isset($payload["resumeFile"])) {
                $rf = $payload["resumeFile"];
                if (is_array($rf)) {
                    $vals = array();
                    array_walk_recursive($rf, function ($v) use (&$vals) {
                        if ($v !== "" && $v !== null) $vals[] = $v;
                    });
                    $resumeFile = trim(implode(",", $vals));
                } else {
                    $resumeFile = trim((string) $rf);
                }
            }
        } else {
            $resumeFile = trim((string) $payload);
        }
    }
    if ($resumeFile === "") {
        $response["msg"] = "Please attach your resume (PDF/DOC).";
        return $response;
    }

    $arrIn = array(
        "jobPostingID"      => $jobPostingID,
        "fullName"          => cleanTitle(trim(isset($_POST["fullName"])         ? $_POST["fullName"]         : "")),
        "email"             => cleanTitle(trim(isset($_POST["email"])            ? $_POST["email"]            : "")),
        "mobile"            => cleanTitle(trim(isset($_POST["mobile"])           ? $_POST["mobile"]           : "")),
        "currentLocation"   => cleanTitle(trim(isset($_POST["currentLocation"])  ? $_POST["currentLocation"]  : "")),
        "totalExperience"   => cleanTitle(trim(isset($_POST["totalExperience"])  ? $_POST["totalExperience"]  : "")),
        "currentCompany"    => cleanTitle(trim(isset($_POST["currentCompany"])   ? $_POST["currentCompany"]   : "")),
        "currentCTC"        => cleanTitle(trim(isset($_POST["currentCTC"])       ? $_POST["currentCTC"]       : "")),
        "expectedCTC"       => cleanTitle(trim(isset($_POST["expectedCTC"])      ? $_POST["expectedCTC"]      : "")),
        "noticePeriod"      => cleanTitle(trim(isset($_POST["noticePeriod"])     ? $_POST["noticePeriod"]     : "")),
        "linkedinUrl"       => cleanTitle(trim(isset($_POST["linkedinUrl"])      ? $_POST["linkedinUrl"]      : "")),
        "githubUrl"         => cleanTitle(trim(isset($_POST["githubUrl"])        ? $_POST["githubUrl"]        : "")),
        "resumeFile"        => $resumeFile,
        "willingToRelocate" => (isset($_POST["willingToRelocate"]) && intval($_POST["willingToRelocate"]) === 1) ? 1 : 0,
        "ipAddress"         => substr((string) getIpAddress(), 0, 45),
        "userAgent"         => isset($_SERVER["HTTP_USER_AGENT"]) ? substr($_SERVER["HTTP_USER_AGENT"], 0, 255) : "",
        "createdAt"         => date("Y-m-d H:i:s"),
        "applicationStatus" => "pending",
        "status"            => 1,
    );

    $required = array(
        "fullName"         => "Full Name",
        "email"            => "Email",
        "mobile"           => "Mobile",
        "currentLocation"  => "Current Location",
        "totalExperience"  => "Total Experience",
        "currentCompany"   => "Current Company",
        "currentCTC"       => "Current CTC",
        "expectedCTC"      => "Expected CTC",
        "noticePeriod"     => "Notice Period",
        "linkedinUrl"      => "LinkedIn URL",
    );
    foreach ($required as $f => $label) {
        if ($arrIn[$f] === "") {
            $response["msg"] = $label . " is required.";
            return $response;
        }
    }
    if (!filter_var($arrIn["email"], FILTER_VALIDATE_EMAIL)) {
        $response["msg"] = "Please enter a valid email address.";
        return $response;
    }

    $DB->table = $DB->pre . "job_application";
    $DB->data  = $arrIn;
    if ($DB->dbInsert()) {
        $response["err"] = 0;
        $response["msg"] = "Thanks! Your application has been submitted. We'll be in touch.";
        $response["applicationID"] = $DB->insertID;
    } else {
        $response["msg"] = "Could not save your application. Please try again.";
    }
    return $response;
}

// =========================================================================
// Page-render path: load groups + seed session vars for the form.
// =========================================================================
global $DB, $MXJOBS_GROUPS;
$MXJOBS_GROUPS = array();

// 1. Active postings joined to their platform name, ordered by platform then ID.
$DB->vals  = array(1, 1);
$DB->types = "ii";
$DB->sql   = "SELECT M.*, T.jobtypeTitle AS platformName, T.xOrder AS platformOrder"
    . " FROM `" . $DB->pre . "job_posting` AS M"
    . " LEFT JOIN `" . $DB->pre . "jobtype` AS T ON T.jobtypeID = M.jobTypeID AND T.status=?"
    . " WHERE M.status=?"
    . " ORDER BY platformOrder ASC, M.jobTypeID ASC, M.jobPostingID ASC";
$postings = $DB->dbRows();

if (count($postings) > 0) {
    // 2. Single batched fetch for all detail rows.
    $ids = array();
    foreach ($postings as $p) $ids[] = intval($p["jobPostingID"]);
    $placeholders = implode(",", array_fill(0, count($ids), "?"));

    $DB->vals  = $ids;
    $DB->types = str_repeat("i", count($ids));
    $DB->sql   = "SELECT jobPostingID, sectionType, detailTitle, xOrder"
        . " FROM `" . $DB->pre . "job_posting_detail`"
        . " WHERE jobPostingID IN(" . $placeholders . ")"
        . " ORDER BY jobPostingID ASC, sectionType ASC, xOrder ASC, detailID ASC";
    $details = $DB->dbRows();

    // 3. Index detail rows per posting + section.
    $detailsByPosting = array();
    foreach ($details as $d) {
        $pid = intval($d["jobPostingID"]);
        $sec = $d["sectionType"];
        if (!isset($detailsByPosting[$pid])) {
            $detailsByPosting[$pid] = array("snapshot" => array(), "skill" => array(), "benefit" => array());
        }
        if (isset($detailsByPosting[$pid][$sec])) {
            $detailsByPosting[$pid][$sec][] = $d["detailTitle"];
        }
    }

    // 4. Group postings by jobTypeID, attach detail arrays + theme class.
    $byPlatform = array();
    foreach ($postings as $p) {
        $pid = intval($p["jobPostingID"]);
        $key = intval($p["jobTypeID"]);

        $p["snapshots"] = isset($detailsByPosting[$pid]["snapshot"]) ? $detailsByPosting[$pid]["snapshot"] : array();
        $p["skills"]    = isset($detailsByPosting[$pid]["skill"])    ? $detailsByPosting[$pid]["skill"]    : array();
        $p["benefits"]  = isset($detailsByPosting[$pid]["benefit"])  ? $detailsByPosting[$pid]["benefit"]  : array();
        $p["themeKey"]  = mxJobThemeKey($p);

        if (!isset($byPlatform[$key])) {
            $byPlatform[$key] = array(
                "jobTypeID"    => $key,
                "platformName" => trim($p["platformName"] ?: "Other Openings"),
                "postings"     => array(),
            );
        }
        $byPlatform[$key]["postings"][] = $p;
    }
    $MXJOBS_GROUPS = array_values($byPlatform);
}

// Seed module-level session vars so the AJAX submit can:
//   - resolve the upload directory for resumeFile via mxFileUpload
//   - know which table/PK applies in case other helpers look it up
if (function_exists("setModVars")) {
    setModVars(array(
        "TBL"  => "job_application",
        "PK"   => "applicationID",
        "UDIR" => array("resumeFile" => "job_application"),
    ));
}

/**
 * Map a posting (master + jobDepartment + jobTitle) to a card theme css class.
 * Keys correspond to .theme-<key> rules in xsite/mod/home/inc/home.css.
 */
function mxJobThemeKey($p)
{
    $dept  = strtolower($p["jobDepartment"]);
    $title = strtolower($p["jobTitle"]);

    if (strpos($title, '.net') !== false)                                 return 'dotnet';
    if (strpos($title, 'react') !== false)                                return 'react';

    $map = array(
        'cloud'        => 'cloud',
        'database'     => 'database',
        'infrastructure qa' => 'infra-qa',
        'quality'      => 'qa',
        'frontend'     => 'react',
        'platform'     => 'platform',
        'architecture' => 'arch',
        'application'  => 'app-eng',
        'infrastructure' => 'linux',
        'software'     => 'dotnet',
    );
    foreach ($map as $needle => $theme) {
        if (strpos($dept, $needle) !== false) return $theme;
    }
    return 'cloud';
}
