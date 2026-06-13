<?php
/**
 * Job Application — full-page read-only view (optional; list modal is primary).
 */
global $MXFORCENAV;
$MXFORCENAV = "view";

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$D  = jaLoadApplicationById($id);

include __DIR__ . "/job-application-detail-styles.php";
?>
<div class="wrap-right">
    <?php echo getPageNav("", "", array("add", "edit")); ?>
    <div class="wrap-data no-bg column">
        <?php
        if (!$D) {
            echo '<div class="no-records">Application not found.</div>';
        } else {
            echo jaRenderApplicationDetailHtml($D);
        }
        ?>
    </div>
</div>
