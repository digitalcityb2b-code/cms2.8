<?php
/**
 * Admin dashboard — Veridian careers & CMS overview.
 */
$MXTOTREC = 0;

require_once __DIR__ . "/x-dashboard.inc.php";
$dash = dashLoadDashboard();
$stats = $dash["stats"];

include __DIR__ . "/dashboard-styles.php";

$navSkip = array("trash", "add", "print", "export", "search", "paging");

function dashPipelineFillClass($code)
{
    $code = preg_replace('/[^a-z0-9_]/', '', strtolower((string) $code));
    if ($code === "") {
        $code = "pending";
    }
    return "dash-pipeline-fill--" . $code;
}
?>
<div class="wrap-right">
    <?php echo getPageNav("", "", $navSkip); ?>

    <div class="wrap-data dash-wrap">
        <div class="dash-board">

            <header class="dash-hero">
                <div>
                    <h1>Welcome back, <?php echo htmlspecialchars($dash["adminName"], ENT_QUOTES, "UTF-8"); ?></h1>
                    <p>Your hiring pipeline and careers activity at a glance.</p>
                </div>
                <div class="dash-hero-meta">
                    <strong><?php echo htmlspecialchars($dash["today"], ENT_QUOTES, "UTF-8"); ?></strong>
                    Veridian Systems CMS
                </div>
            </header>

            <?php if (!$stats["hasCareers"]): ?>
                <div class="dash-panel">
                    <div class="dash-empty">
                        <strong>Careers modules not detected</strong>
                        Job application tables are not available yet. Once migrations are applied, stats will appear here.
                    </div>
                </div>
            <?php else: ?>

                <div class="dash-kpis">
                    <div class="dash-kpi dash-kpi--accent">
                        <span class="dash-kpi-label">Total applications</span>
                        <span class="dash-kpi-value"><?php echo number_format($stats["applications"]); ?></span>
                        <span class="dash-kpi-hint"><?php echo number_format($stats["applicationsNew"]); ?> in the last 7 days</span>
                    </div>
                    <div class="dash-kpi">
                        <span class="dash-kpi-label">Pending review</span>
                        <span class="dash-kpi-value"><?php echo number_format($stats["pending"]); ?></span>
                        <span class="dash-kpi-hint">Awaiting HR action</span>
                    </div>
                    <div class="dash-kpi">
                        <span class="dash-kpi-label">Shortlisted</span>
                        <span class="dash-kpi-value"><?php echo number_format($stats["shortlisted"]); ?></span>
                        <span class="dash-kpi-hint">Active candidates</span>
                    </div>
                    <div class="dash-kpi">
                        <span class="dash-kpi-label">Active job postings</span>
                        <span class="dash-kpi-value"><?php echo number_format($stats["postings"]); ?></span>
                        <span class="dash-kpi-hint"><?php echo number_format($stats["openings"]); ?> open positions listed</span>
                    </div>
                    <div class="dash-kpi">
                        <span class="dash-kpi-label">Follow-ups (7 days)</span>
                        <span class="dash-kpi-value"><?php echo number_format($stats["followupsNew"]); ?></span>
                        <span class="dash-kpi-hint">HR call log entries</span>
                    </div>
                </div>

                <div class="dash-grid">
                    <section class="dash-panel">
                        <div class="dash-panel-head">
                            <h2>Applications by HR status</h2>
                            <a class="dash-link" href="<?php echo ADMINURL; ?>/job-application-list/">View all</a>
                        </div>
                        <div class="dash-panel-body">
                            <?php if (count($dash["statusRows"]) < 1): ?>
                                <div class="dash-empty">No applications yet.</div>
                            <?php else: ?>
                                <ul class="dash-pipeline">
                                    <?php foreach ($dash["statusRows"] as $row): ?>
                                        <li>
                                            <div class="dash-pipeline-top">
                                                <span><?php echo htmlspecialchars($row["label"], ENT_QUOTES, "UTF-8"); ?></span>
                                                <span><?php echo number_format($row["count"]); ?></span>
                                            </div>
                                            <div class="dash-pipeline-bar">
                                                <div class="dash-pipeline-fill <?php echo dashPipelineFillClass($row["code"]); ?>"
                                                    style="width: <?php echo intval($row["pct"]); ?>%;"></div>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </section>

                    <section class="dash-panel">
                        <div class="dash-panel-head">
                            <h2>Top roles by applications</h2>
                            <a class="dash-link" href="<?php echo ADMINURL; ?>/job-posting-list/">Manage postings</a>
                        </div>
                        <div class="dash-panel-body">
                            <?php if (count($dash["topJobs"]) < 1): ?>
                                <div class="dash-empty">No applications linked to postings yet.</div>
                            <?php else: ?>
                                <ul class="dash-jobs">
                                    <?php foreach ($dash["topJobs"] as $job): ?>
                                        <li>
                                            <div>
                                                <span class="dash-jobs-title"><?php echo htmlspecialchars($job["jobTitle"], ENT_QUOTES, "UTF-8"); ?></span>
                                                <?php if (!empty($job["jobDepartment"])): ?>
                                                    <span class="dash-jobs-dept"><?php echo htmlspecialchars($job["jobDepartment"], ENT_QUOTES, "UTF-8"); ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <span class="dash-jobs-count"><?php echo number_format(intval($job["c"])); ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </section>
                </div>

                <section class="dash-panel" style="margin-bottom: 18px;">
                    <div class="dash-panel-head">
                        <h2>Recent applications</h2>
                        <a class="dash-link" href="<?php echo ADMINURL; ?>/job-application-list/">Open list</a>
                    </div>
                    <div class="dash-panel-body" style="padding-top: 0;">
                        <?php if (count($dash["recentApps"]) < 1): ?>
                            <div class="dash-empty">No applications received yet.</div>
                        <?php else: ?>
                            <div class="dash-table-wrap">
                                <table class="dash-table" cellspacing="0" cellpadding="0">
                                    <thead>
                                        <tr>
                                            <th>Candidate</th>
                                            <th>Role</th>
                                            <th>HR status</th>
                                            <th>Applied</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($dash["recentApps"] as $app): ?>
                                            <?php
                                            $aid = intval($app["applicationID"]);
                                            $st  = isset($app["applicationStatus"]) ? $app["applicationStatus"] : "pending";
                                            $job = isset($app["jobTitle"]) && trim($app["jobTitle"]) !== ""
                                                ? $app["jobTitle"] : "—";
                                            ?>
                                            <tr>
                                                <td>
                                                    <a class="dash-row-link" href="<?php echo ADMINURL; ?>/job-application-list/?applicationID=<?php echo $aid; ?>">
                                                        <?php echo htmlspecialchars($app["fullName"], ENT_QUOTES, "UTF-8"); ?>
                                                    </a>
                                                    <div class="dash-sub"><?php echo htmlspecialchars($app["email"], ENT_QUOTES, "UTF-8"); ?></div>
                                                </td>
                                                <td><?php echo htmlspecialchars($job, ENT_QUOTES, "UTF-8"); ?></td>
                                                <td>
                                                    <?php
                                                    if (function_exists("jaStatusBadgeHtml")) {
                                                        echo jaStatusBadgeHtml($st, "ja-status--sm");
                                                    } else {
                                                        echo htmlspecialchars($st, ENT_QUOTES, "UTF-8");
                                                    }
                                                    ?>
                                                </td>
                                                <td><?php echo dashFormatDate($app["createdAt"]); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <div class="dash-grid">
                    <section class="dash-panel">
                        <div class="dash-panel-head">
                            <h2>Recent HR follow-ups</h2>
                            <a class="dash-link" href="<?php echo ADMINURL; ?>/job-application-list/">Log follow-up</a>
                        </div>
                        <div class="dash-panel-body">
                            <?php if (count($dash["recentFu"]) < 1): ?>
                                <div class="dash-empty">No follow-up notes logged yet.</div>
                            <?php else: ?>
                                <ul class="dash-fu-list">
                                    <?php foreach ($dash["recentFu"] as $fu): ?>
                                        <li>
                                            <div class="dash-fu-head">
                                                <strong>
                                                    <?php
                                                    $name = isset($fu["fullName"]) && trim($fu["fullName"]) !== ""
                                                        ? $fu["fullName"] : ("#" . intval($fu["applicationID"]));
                                                    echo htmlspecialchars($name, ENT_QUOTES, "UTF-8");
                                                    ?>
                                                </strong>
                                                <span class="dash-fu-meta"><?php echo dashFormatDate($fu["createdAt"]); ?></span>
                                            </div>
                                            <div class="dash-fu-meta" style="margin-bottom: 4px;">
                                                <?php echo htmlspecialchars(dashFollowupTypeLabel($fu["followupType"]), ENT_QUOTES, "UTF-8"); ?>
                                                &middot;
                                                <?php echo htmlspecialchars(isset($fu["adminUserName"]) ? $fu["adminUserName"] : "Admin", ENT_QUOTES, "UTF-8"); ?>
                                            </div>
                                            <?php if (!empty($fu["notes"])): ?>
                                                <p class="dash-fu-note"><?php echo htmlspecialchars($fu["notes"], ENT_QUOTES, "UTF-8"); ?></p>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </section>

                    <section class="dash-panel">
                        <div class="dash-panel-head">
                            <h2>Quick actions</h2>
                        </div>
                        <div class="dash-panel-body">
                            <div class="dash-actions">
                                <a class="dash-action dash-action--primary" href="<?php echo ADMINURL; ?>/job-application-list/">
                                    <span class="dash-action-ic" aria-hidden="true">&#128203;</span>
                                    Job applications
                                </a>
                                <a class="dash-action" href="<?php echo ADMINURL; ?>/job-posting-list/">
                                    <span class="dash-action-ic" aria-hidden="true">&#128188;</span>
                                    Job postings
                                </a>
                                <a class="dash-action" href="<?php echo ADMINURL; ?>/job-posting-add/">
                                    <span class="dash-action-ic" aria-hidden="true">&#10133;</span>
                                    New posting
                                </a>
                                <a class="dash-action" href="<?php echo ADMINURL; ?>/jobtype-list/">
                                    <span class="dash-action-ic" aria-hidden="true">&#128196;</span>
                                    Job types
                                </a>
                                <a class="dash-action" href="<?php echo ADMINURL; ?>/page-list/">
                                    <span class="dash-action-ic" aria-hidden="true">&#128196;</span>
                                    Site pages
                                </a>
                            </div>
                        </div>
                    </section>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>
