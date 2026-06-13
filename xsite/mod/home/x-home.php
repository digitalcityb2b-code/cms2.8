<?php
/**
 * Home page template — Veridian-style job listings (redesigned).
 * Data is pre-loaded into $MXJOBS_GROUPS by x-home.inc.php.
 */
global $MXJOBS_GROUPS, $MXSETTINGS;
if (!isset($MXJOBS_GROUPS)) $MXJOBS_GROUPS = array();

$pageTagline = isset($MXSETTINGS["HOMETAGLINE"]) && $MXSETTINGS["HOMETAGLINE"] !== ""
    ? $MXSETTINGS["HOMETAGLINE"]
    : "Build what's next with us &mdash; explore current openings.";
$companyName = "Veridian Systems";
$companySub  = "Careers &middot; We hire curious, accountable engineers.";
$logoUrl     = mxGetUrl($TPL->modUrl . '/inc/veridian-logo.png');

// Aggregate stats for the hero strip.
$totalOpenings  = 0;
$totalPostings  = 0;
$totalPlatforms = count($MXJOBS_GROUPS);
$locSet         = array();
foreach ($MXJOBS_GROUPS as $g) {
    foreach ($g["postings"] as $p) {
        $totalPostings++;
        $n = intval($p["jobNoOfOpenings"]);
        $totalOpenings += ($n > 0 ? $n : 1);
        $loc = trim($p["jobLocation"]);
        if ($loc !== "") $locSet[strtolower($loc)] = true;
    }
}
$totalLocations = count($locSet);

function vjOpeningsLabel($n)
{
    $n = intval($n);
    if ($n <= 0) return "Open";
    return $n . " " . ($n === 1 ? "Opening" : "Openings");
}

function vjCardCompany($jobDepartment)
{
    $dept = trim($jobDepartment);
    if ($dept === "") return "Veridian Systems";
    return "Veridian Systems &middot; " . htmlspecialchars($dept, ENT_QUOTES, "UTF-8");
}

function vjSlug($s)
{
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-');
}

// ---------------------------------------------------------------------------
// Build the job-application form once, render it inside a global modal.
// Values are blank for a new submission; jobPostingID is set client-side
// from the "Apply Now" button the user clicked.
// ---------------------------------------------------------------------------
$arrExperience = array(
    "Fresher"      => "Fresher",
    "0-1 years"    => "0 – 1 years",
    "1-3 years"    => "1 – 3 years",
    "3-5 years"    => "3 – 5 years",
    "5-8 years"    => "5 – 8 years",
    "8-12 years"   => "8 – 12 years",
    "12+ years"    => "12+ years",
);
$arrNotice = array(
    "Immediate"   => "Immediate joiner",
    "15 days"     => "15 days",
    "30 days"     => "30 days",
    "45 days"     => "45 days",
    "60 days"     => "60 days",
    "90 days"     => "90 days",
);

// Bootstrap a fresh CAPTCHA for this page render.
if (!function_exists("vjGenerateCaptcha")) {
    require_once dirname(__FILE__) . "/x-home.inc.php";
}
$vjCaptcha = vjGenerateCaptcha();

$arrApplyForm = array(
    array("type" => "hidden",   "name" => "jobPostingID",     "value" => "0"),
    array("type" => "hidden",   "name" => "captchaID",        "value" => $vjCaptcha["id"]),

    array("type" => "text",     "name" => "fullName",         "title" => "Full Name",         "validate" => "required"),
    array("type" => "text",     "name" => "email",            "title" => "Email Address",     "validate" => "required,email"),
    array("type" => "text",     "name" => "mobile",           "title" => "Mobile Number",     "validate" => "required,minlen:7,maxlen:20"),
    array("type" => "text",     "name" => "currentLocation",  "title" => "Current Location",  "validate" => "required"),

    array("type" => "select",   "name" => "totalExperience",  "value" => getArrayDD($arrExperience, ""), "title" => "Total Experience", "validate" => "required"),
    array("type" => "text",     "name" => "currentCompany",   "title" => "Current Company",   "validate" => "required"),
    array("type" => "text",     "name" => "currentCTC",       "title" => "Current CTC",       "validate" => "required", "info" => '<span class="info">e.g. 12 LPA</span>'),
    array("type" => "text",     "name" => "expectedCTC",      "title" => "Expected CTC",      "validate" => "required", "info" => '<span class="info">e.g. 18 LPA</span>'),
    array("type" => "select",   "name" => "noticePeriod",     "value" => getArrayDD($arrNotice, ""), "title" => "Notice Period", "validate" => "required"),

    array("type" => "text",     "name" => "linkedinUrl",      "title" => "LinkedIn URL",      "validate" => "required,url"),
    array("type" => "text",     "name" => "githubUrl",        "title" => "GitHub / Portfolio URL (optional)"),

    array("type" => "file",     "name" => "resumeFile",       "value" => array("", 0),        "title" => "Resume",
        "validate" => "required",
        "params"   => array("EXT" => "pdf|doc|docx", "MAXSIZE" => 5, "MAXFILES" => 1),
        "info"     => '<span class="info">PDF / DOC / DOCX, up to 5 MB</span>'),

    array("type" => "checkbox", "name" => "willingToRelocate","value" => 0, "title" => "I'm open to relocating for this role"),
);

$MXFRM = new mxForm();
$MXFRM->xAction = "APPLY_JOB";
?>
<link rel="stylesheet" type="text/css" href="<?php echo mxGetUrl($TPL->modUrl . '/inc/home.css'); ?>" />

<section class="veridian-jobs">

    <!-- Hero / Page header -->
    <header class="page-header">
        <div class="logo-row">
            <img class="logo-img" src="<?php echo htmlspecialchars($logoUrl, ENT_QUOTES, "UTF-8"); ?>"
                alt="<?php echo htmlspecialchars($companyName, ENT_QUOTES, "UTF-8"); ?>" width="508" height="138" />
        </div>

        <h1 class="page-tagline">
            Join our <span class="accent">growing team</span>.<br />
            <?php echo $pageTagline; ?>
        </h1>
        <p class="page-subhead">
            Discover open roles across engineering, platform and product.
            Apply directly to the hiring team &mdash; no recruiters, no noise.
        </p>

        <?php if ($totalPostings > 0): ?>
            <div class="stats-strip">
                <div class="stat-card">
                    <div class="stat-num"><?php echo $totalOpenings; ?></div>
                    <div class="stat-label">Open Positions</div>
                </div>
                <div class="stat-card">
                    <div class="stat-num"><?php echo $totalPostings; ?></div>
                    <div class="stat-label">Active Roles</div>
                </div>
                <div class="stat-card">
                    <div class="stat-num"><?php echo $totalPlatforms; ?></div>
                    <div class="stat-label">Teams</div>
                </div>
                <div class="stat-card">
                    <div class="stat-num"><?php echo $totalLocations; ?></div>
                    <div class="stat-label">Locations</div>
                </div>
            </div>
        <?php endif; ?>
    </header>

    <?php if (count($MXJOBS_GROUPS) === 0): ?>
        <div class="vj-empty">
            <div class="ic">&#128188;</div>
            <h3>No open positions right now</h3>
            <div>We're not actively hiring this week. Check back soon &mdash; new roles are posted regularly.</div>
        </div>
    <?php else: ?>

        <!-- Sticky platform filter -->
        <nav class="platform-nav" role="tablist" aria-label="Filter by team">
            <button type="button" class="chip is-active" data-platform="all">
                All <span class="count"><?php echo $totalPostings; ?></span>
            </button>
            <?php foreach ($MXJOBS_GROUPS as $group):
                $platformSlug = vjSlug($group["platformName"]);
                $platformCnt  = count($group["postings"]);
            ?>
                <button type="button" class="chip" data-platform="<?php echo $platformSlug; ?>">
                    <?php echo htmlspecialchars($group["platformName"], ENT_QUOTES, "UTF-8"); ?>
                    <span class="count"><?php echo $platformCnt; ?></span>
                </button>
            <?php endforeach; ?>
        </nav>

        <?php foreach ($MXJOBS_GROUPS as $group):
            $platformSlug = vjSlug($group["platformName"]);
            $platformCnt  = count($group["postings"]);
            $platformName = htmlspecialchars($group["platformName"], ENT_QUOTES, "UTF-8");
        ?>

            <section class="platform-section" data-platform="<?php echo $platformSlug; ?>" id="team-<?php echo $platformSlug; ?>">
                <div class="section-divider">
                    <h2>
                        <span class="dot" aria-hidden="true"></span>
                        <?php echo $platformName; ?>
                    </h2>
                    <span class="pill"><?php echo $platformCnt; ?> <?php echo $platformCnt === 1 ? "role" : "roles"; ?></span>
                    <div class="line"></div>
                </div>

                <div class="cards-grid">
                    <?php foreach ($group["postings"] as $p):
                        $theme       = "theme-" . $p["themeKey"];
                        $emailHref   = trim($p["jobEmail"]) !== "" ? $p["jobEmail"] : "talent@veridiansystemsinc.com";
                        $emailLabel  = htmlspecialchars($emailHref, ENT_QUOTES, "UTF-8");
                        $jobTitleRaw = $p["jobTitle"];
                        $jobTitle    = htmlspecialchars($jobTitleRaw, ENT_QUOTES, "UTF-8");
                        $department  = htmlspecialchars($p["jobDepartment"], ENT_QUOTES, "UTF-8");
                        $experience  = htmlspecialchars($p["jobExperience"], ENT_QUOTES, "UTF-8");
                        $location    = htmlspecialchars($p["jobLocation"], ENT_QUOTES, "UTF-8");
                        $employment  = "Full-time";
                        $qualif      = htmlspecialchars($p["jobQualification"], ENT_QUOTES, "UTF-8");
                    ?>
                        <article class="card <?php echo $theme; ?>">

                            <div class="card-header">
                                <div class="card-company"><?php echo vjCardCompany($p["jobDepartment"]); ?></div>
                                <div class="card-title"><?php echo $jobTitle; ?></div>
                                <div class="card-tagline-badge"><span aria-hidden="true">&#10022;</span> Join Our Growing Team</div>
                            </div>

                            <div class="card-body">

                                <div class="info-grid">
                                    <div class="info-pill">
                                        <div class="ic" aria-hidden="true">&#127970;</div>
                                        <div>
                                            <div class="info-pill-label">Department</div>
                                            <div class="info-pill-value"><?php echo $department ?: '&mdash;'; ?></div>
                                        </div>
                                    </div>
                                    <div class="info-pill">
                                        <div class="ic" aria-hidden="true">&#128197;</div>
                                        <div>
                                            <div class="info-pill-label">Experience</div>
                                            <div class="info-pill-value"><?php echo $experience ?: '&mdash;'; ?></div>
                                        </div>
                                    </div>
                                    <div class="info-pill">
                                        <div class="ic" aria-hidden="true">&#128205;</div>
                                        <div>
                                            <div class="info-pill-label">Location</div>
                                            <div class="info-pill-value"><?php echo $location ?: '&mdash;'; ?></div>
                                        </div>
                                    </div>
                                    <div class="info-pill">
                                        <div class="ic" aria-hidden="true">&#128188;</div>
                                        <div>
                                            <div class="info-pill-label">Employment</div>
                                            <div class="info-pill-value"><?php echo $employment; ?></div>
                                        </div>
                                    </div>
                                    <?php if ($qualif !== ""): ?>
                                        <div class="info-pill" style="grid-column:1/-1">
                                            <div class="ic" aria-hidden="true">&#127891;</div>
                                            <div>
                                                <div class="info-pill-label">Qualification</div>
                                                <div class="info-pill-value"><?php echo $qualif; ?></div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <?php if (count($p["snapshots"]) > 0): ?>
                                    <hr class="card-section-sep" />
                                    <div class="section-title"><span aria-hidden="true">&#9889;</span> Quick Role Snapshot</div>
                                    <ul class="snapshot-list">
                                        <?php foreach ($p["snapshots"] as $s): ?>
                                            <li><?php echo htmlspecialchars($s, ENT_QUOTES, "UTF-8"); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>

                                <?php if (count($p["skills"]) > 0): ?>
                                    <hr class="card-section-sep" />
                                    <div class="section-title"><span aria-hidden="true">&#128295;</span> Required Skills</div>
                                    <div class="skills-wrap">
                                        <?php foreach ($p["skills"] as $sk): ?>
                                            <span class="skill-tag"><?php echo htmlspecialchars($sk, ENT_QUOTES, "UTF-8"); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (count($p["benefits"]) > 0): ?>
                                    <hr class="card-section-sep" />
                                    <div class="section-title"><span aria-hidden="true">&#128640;</span> Why Join Us</div>
                                    <div class="why-list">
                                        <?php
                                        $whyIcons = array('&#128200;', '&#129309;', '&#127919;', '&#128161;');
                                        foreach ($p["benefits"] as $idx => $b):
                                            $ic = $whyIcons[$idx % count($whyIcons)];
                                        ?>
                                            <div class="why-item">
                                                <div class="wi" aria-hidden="true"><?php echo $ic; ?></div>
                                                <div><?php echo htmlspecialchars($b, ENT_QUOTES, "UTF-8"); ?></div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                            </div>

                            <div class="card-footer">
                                <div class="cta-icon" aria-hidden="true">&#128233;</div>
                                <div class="cta-meta">
                                    <div class="cta-text">Share your resume</div>
                                    <a class="cta-email" href="mailto:<?php echo $emailLabel; ?>?subject=<?php echo rawurlencode('Application: ' . $jobTitleRaw); ?>"><?php echo $emailLabel; ?></a>
                                </div>
                                <div class="positions-badge"><?php echo vjOpeningsLabel($p["jobNoOfOpenings"]); ?></div>

                                <button type="button"
                                        class="apply-btn"
                                        data-job-id="<?php echo intval($p["jobPostingID"]); ?>"
                                        data-job-title="<?php echo $jobTitle; ?>"
                                        data-job-platform="<?php echo $platformName; ?>"
                                        data-job-location="<?php echo $location; ?>">
                                    <span aria-hidden="true">&#128640;</span> Apply Now
                                </button>
                            </div>

                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

        <?php endforeach; ?>

    <?php endif; ?>

</section>

<!-- =====================================================================
     Job Application Modal
     ===================================================================== -->
<?php if (count($MXJOBS_GROUPS) > 0): ?>
<div class="vj-modal" id="vjApplyModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="vjApplyModalTitle">
    <div class="vj-modal-backdrop" data-vj-close></div>

    <div class="vj-modal-dialog" role="document">
        <button type="button" class="vj-modal-close" data-vj-close aria-label="Close">&times;</button>

        <div class="vj-modal-header">
            <div class="vj-modal-eyebrow">Apply for</div>
            <h2 id="vjApplyModalTitle" class="vj-modal-title" data-vj-title>Job Application</h2>
            <div class="vj-modal-meta">
                <span data-vj-platform></span>
                <span class="sep" data-vj-sep-loc>&middot;</span>
                <span data-vj-location></span>
            </div>
        </div>

        <div class="vj-modal-body">
            <div class="vj-modal-success" id="vjApplySuccess" hidden>
                <div class="vj-success-ic" aria-hidden="true">&#10003;</div>
                <h3>Application received!</h3>
                <p data-vj-success-msg>Thanks &mdash; our hiring team will be in touch soon.</p>
                <button type="button" class="vj-btn vj-btn-secondary" data-vj-close>Close</button>
            </div>

            <form class="vj-apply-form wrap-form" id="frmJobApplication" name="frmJobApplication" action="" method="post" auto="false" enctype="multipart/form-data">
                <ul class="tbl-form">
                    <?php echo $MXFRM->getForm($arrApplyForm); ?>

                    <li class="vj-captcha-row">
                        <label>Security Check <em>*</em></label>
                        <div class="vj-captcha-box">
                            <div class="vj-captcha-question" data-vj-captcha-q><?php echo htmlspecialchars($vjCaptcha["question"], ENT_QUOTES, "UTF-8"); ?></div>
                            <input type="text"
                                   name="captchaAnswer"
                                   id="captchaAnswer"
                                   class="vj-captcha-input"
                                   inputmode="numeric"
                                   autocomplete="off"
                                   placeholder="Your answer"
                                   data-vj-required="1" />
                            <button type="button" class="vj-captcha-refresh" data-vj-captcha-refresh title="Get a new question" aria-label="Refresh CAPTCHA">
                                &#x21bb;
                            </button>
                        </div>
                        <span class="info">Solve the math to confirm you&rsquo;re human.</span>
                    </li>

                    <li class="vj-form-actions">
                        <button type="button" class="vj-btn vj-btn-secondary" data-vj-close>Cancel</button>
                        <a href="javascript:void(0)"
                           class="vj-btn vj-btn-primary fa-save is-disabled"
                           id="vjApplySubmitBtn"
                           rel="frmJobApplication"
                           aria-disabled="true">
                            <span aria-hidden="true">&#128640;</span> Submit Application
                        </a>
                    </li>
                </ul>
                <?php echo $MXFRM->closeForm(); ?>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="<?php echo mxGetUrl($TPL->modUrl . '/inc/js/x-home.inc.js'); ?>"></script>
