<?php
/**
 * Job application detail markup.
 * @var array  $D
 * @var string $initials
 * @var string $resumeName
 * @var bool   $resumeExists
 * @var string $resumeURL
 * @var string $resumeExt
 * @var string $resumeSize
 * @var int    $statusVal
 * @var string $applicationStatus
 * @var string $jaDetailContext  'modal' | 'page'
 */
if (!isset($applicationStatus) || trim($applicationStatus) === "") {
    $applicationStatus = "pending";
}
$isModal = (isset($jaDetailContext) && $jaDetailContext === "modal");
$viewCls = "ja-view" . ($isModal ? " ja-view--modal" : " ja-view--page");

$jobTitle = isset($D["jobTitle"]) && trim($D["jobTitle"]) !== "" ? $D["jobTitle"] : "";
$appliedAt = jaDate(isset($D["createdAt"]) ? $D["createdAt"] : "");
$appId = isset($D["applicationID"]) ? intval($D["applicationID"]) : 0;

if (!function_exists("jaDetailCell")) {
    function jaDetailCell($html)
    {
        return '<td class="ja-td">' . $html . '</td>';
    }
    function jaDetailRow($label, $html)
    {
        return '<tr><th class="ja-th" scope="row">' . htmlspecialchars($label, ENT_QUOTES, "UTF-8") . '</th>' . jaDetailCell($html) . '</tr>';
    }
    function jaDetailTableOpen()
    {
        return '<table class="ja-data-table" cellspacing="0" cellpadding="0"><tbody>';
    }
    function jaDetailTableClose()
    {
        return '</tbody></table>';
    }
    function jaDetailSection($title, $rowsHtml)
    {
        $heading = ($title !== "")
            ? '<h4 class="ja-m-section-title">' . htmlspecialchars($title, ENT_QUOTES, "UTF-8") . '</h4>'
            : '';
        return '<div class="ja-m-block">' . $heading
            . jaDetailTableOpen() . $rowsHtml . jaDetailTableClose()
            . '</div>';
    }
}

$emailCell = !empty($D["email"])
    ? '<a href="mailto:' . htmlspecialchars($D["email"], ENT_QUOTES, "UTF-8") . '">' . htmlspecialchars($D["email"], ENT_QUOTES, "UTF-8") . '</a>'
    : '<span class="ja-na">&mdash;</span>';
$mobileCell = !empty($D["mobile"])
    ? '<a href="tel:' . htmlspecialchars(preg_replace('/[^\d+]/', '', $D["mobile"]), ENT_QUOTES, "UTF-8") . '">' . htmlspecialchars($D["mobile"], ENT_QUOTES, "UTF-8") . '</a>'
    : '<span class="ja-na">&mdash;</span>';
$postingCell = !empty($D["jobPostingID"])
    ? '<a href="' . ADMINURL . '/job-posting-view/?id=' . intval($D["jobPostingID"]) . '">View posting #' . intval($D["jobPostingID"]) . '</a>'
    : '<span class="ja-na">&mdash;</span>';

$contactRows = jaDetailRow("Email", $emailCell)
    . jaDetailRow("Mobile", $mobileCell)
    . jaDetailRow("Location", jaVal(isset($D["currentLocation"]) ? $D["currentLocation"] : ""));

$professionalRows = jaDetailRow("Experience", jaVal(isset($D["totalExperience"]) ? $D["totalExperience"] : ""))
    . jaDetailRow("Current company", jaVal(isset($D["currentCompany"]) ? $D["currentCompany"] : ""))
    . jaDetailRow("Current CTC", jaVal(isset($D["currentCTC"]) ? $D["currentCTC"] : ""))
    . jaDetailRow("Expected CTC", jaVal(isset($D["expectedCTC"]) ? $D["expectedCTC"] : ""))
    . jaDetailRow("Notice period", jaVal(isset($D["noticePeriod"]) ? $D["noticePeriod"] : ""));

$positionRows = jaDetailRow("Job title", jaVal($jobTitle))
    . jaDetailRow("Department", jaVal(isset($D["jobDepartment"]) ? $D["jobDepartment"] : ""))
    . jaDetailRow("Posting", $postingCell);

$linksRows = jaDetailRow("LinkedIn", jaLink(isset($D["linkedinUrl"]) ? $D["linkedinUrl"] : ""))
    . jaDetailRow("GitHub / portfolio", jaLink(isset($D["githubUrl"]) ? $D["githubUrl"] : ""));

$systemRows = jaDetailRow("IP address", jaVal(isset($D["ipAddress"]) ? $D["ipAddress"] : ""))
    . jaDetailRow("User agent", '<span class="ja-mono">' . jaVal(isset($D["userAgent"]) ? $D["userAgent"] : "") . '</span>');
?>
<div class="<?php echo $viewCls; ?>" data-application-id="<?php echo $appId; ?>">

    <?php if ($isModal): ?>
        <div class="ja-dv-summary">
            <div class="ja-dv-summary-item">
                <?php if ($jobTitle !== ""): ?>
                    <span class="ja-dv-kicker">Position applied for</span>
                    <p class="ja-dv-job"><?php echo jaVal($jobTitle); ?></p>
                <?php endif; ?>
                <div class="ja-dv-meta">
                    <?php if ($appId > 0): ?><span class="ja-tag">#<?php echo $appId; ?></span><?php endif; ?>
                    <span class="ja-tag ja-tag--muted"><?php echo $appliedAt; ?></span>
                    <?php if (!empty($D["jobDepartment"])): ?>
                        <span class="ja-tag ja-tag--muted"><?php echo htmlspecialchars($D["jobDepartment"], ENT_QUOTES, "UTF-8"); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($D["willingToRelocate"]) && intval($D["willingToRelocate"]) === 1): ?>
                        <span class="ja-tag ja-tag--ok">Open to relocate</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="ja-dv-summary-item ja-dv-summary-status">
                <span class="ja-dv-kicker">HR status</span>
                <?php echo jaStatusBadgeHtml($applicationStatus, "ja-status--lg"); ?>
                <?php
                $jaIvAt = isset($D["interviewScheduledAt"]) ? trim((string) $D["interviewScheduledAt"]) : "";
                if ($jaIvAt !== "" && $jaIvAt !== "0000-00-00 00:00:00" && function_exists("jaFormatScheduled")):
                    $jaIvName = isset($D["interviewerName"]) ? trim((string) $D["interviewerName"]) : "";
                ?>
                    <p class="ja-dv-interview-line">
                        <?php if ($jaIvName !== ""): ?>
                            <strong><?php echo htmlspecialchars($jaIvName, ENT_QUOTES, "UTF-8"); ?></strong> ·
                        <?php endif; ?>
                        <?php echo htmlspecialchars(jaFormatScheduled($jaIvAt), ENT_QUOTES, "UTF-8"); ?>
                    </p>
                <?php endif; ?>
            </div>
            <?php if (!empty($D["email"]) || !empty($D["mobile"])): ?>
                <div class="ja-dv-actions" style="grid-column:1/-1;">
                    <?php if (!empty($D["email"])): ?>
                        <a class="ja-m-quick" href="mailto:<?php echo htmlspecialchars($D["email"], ENT_QUOTES, "UTF-8"); ?>">Email</a>
                    <?php endif; ?>
                    <?php if (!empty($D["mobile"])): ?>
                        <a class="ja-m-quick ja-m-quick--ghost" href="tel:<?php echo htmlspecialchars(preg_replace('/[^\d+]/', '', $D["mobile"]), ENT_QUOTES, "UTF-8"); ?>">Call</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="ja-dv-panel">
    <?php else: ?>
        <header class="ja-m-head">
            <div class="ja-m-head-main">
                <div class="ja-m-avatar" aria-hidden="true"><?php echo htmlspecialchars($initials, ENT_QUOTES, "UTF-8"); ?></div>
                <div class="ja-m-head-text">
                    <div class="ja-m-name"><?php echo jaVal(isset($D["fullName"]) ? $D["fullName"] : ""); ?></div>
                    <?php if ($jobTitle !== ""): ?>
                        <div class="ja-m-job">Applied for <strong><?php echo jaVal($jobTitle); ?></strong></div>
                    <?php endif; ?>
                    <div class="ja-m-meta">
                        <?php if ($appId > 0): ?><span class="ja-tag">#<?php echo $appId; ?></span><?php endif; ?>
                        <?php echo jaStatusBadgeHtml($applicationStatus, "ja-status--tag"); ?>
                        <span class="ja-tag ja-tag--muted"><?php echo $appliedAt; ?></span>
                        <?php if (!empty($D["jobDepartment"])): ?>
                            <span class="ja-tag ja-tag--muted"><?php echo htmlspecialchars($D["jobDepartment"], ENT_QUOTES, "UTF-8"); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($D["willingToRelocate"]) && intval($D["willingToRelocate"]) === 1): ?>
                            <span class="ja-tag ja-tag--ok">Open to relocate</span>
                        <?php endif; ?>
                        <?php if ($statusVal !== 1): ?>
                            <span class="ja-tag ja-tag--warn">Trashed</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php if (!empty($D["email"]) || !empty($D["mobile"])): ?>
                <div class="ja-m-head-actions">
                    <?php if (!empty($D["email"])): ?>
                        <a class="ja-m-quick" href="mailto:<?php echo htmlspecialchars($D["email"], ENT_QUOTES, "UTF-8"); ?>">Email</a>
                    <?php endif; ?>
                    <?php if (!empty($D["mobile"])): ?>
                        <a class="ja-m-quick ja-m-quick--ghost" href="tel:<?php echo htmlspecialchars(preg_replace('/[^\d+]/', '', $D["mobile"]), ENT_QUOTES, "UTF-8"); ?>">Call</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </header>
    <?php endif; ?>

    <?php if ($resumeName !== ""): ?>
        <div class="ja-m-resume <?php echo $resumeExists ? '' : 'is-missing'; ?>">
            <div class="ja-m-resume-icon" aria-hidden="true"><?php echo $resumeExt ? htmlspecialchars($resumeExt, ENT_QUOTES, "UTF-8") : "DOC"; ?></div>
            <div class="ja-m-resume-info">
                <span class="ja-m-resume-label">Resume</span>
                <span class="ja-m-resume-file"><?php echo jaVal($resumeName); ?></span>
                <span class="ja-m-resume-meta">
                    <?php
                    if ($resumeExists) {
                        echo htmlspecialchars($resumeSize, ENT_QUOTES, "UTF-8");
                    } else {
                        echo "File missing on server";
                    }
                    ?>
                </span>
            </div>
            <?php if ($resumeExists): ?>
                <div class="ja-m-resume-btns">
                    <a class="ja-m-btn" href="<?php echo htmlspecialchars($resumeURL, ENT_QUOTES, "UTF-8"); ?>" target="_blank" rel="noopener noreferrer">Open</a>
                    <a class="ja-m-btn ja-m-btn--outline" href="<?php echo htmlspecialchars($resumeURL, ENT_QUOTES, "UTF-8"); ?>" download>Download</a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($isModal): ?>
        <div class="ja-m-stack">
            <?php
            echo jaDetailSection("Contact", $contactRows);
            echo jaDetailSection("Professional", $professionalRows);
            echo jaDetailSection("Position", $positionRows);
            echo jaDetailSection("Links", $linksRows);
            ?>
        </div>
    <?php else: ?>
        <div class="ja-m-columns">
            <div class="ja-m-col">
                <?php
                echo jaDetailSection("Contact", $contactRows);
                echo jaDetailSection("Professional", $professionalRows);
                ?>
            </div>
            <div class="ja-m-col">
                <?php
                echo jaDetailSection("Position", $positionRows);
                echo jaDetailSection("Links", $linksRows);
                ?>
            </div>
        </div>
    <?php endif; ?>

    <details class="ja-m-system">
        <summary>Technical details</summary>
        <div class="ja-m-block">
            <?php echo jaDetailTableOpen() . $systemRows . jaDetailTableClose(); ?>
        </div>
    </details>

    <?php if ($isModal): ?>
        </div>
    <?php endif; ?>

</div>
