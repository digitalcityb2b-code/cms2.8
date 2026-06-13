<?php
/** @var array $D @var array $followups @var int $appId @var string $curStatus @var array $statuses @var array $types @var array $jaInterviewers @var bool $jaHrCanSchedule */
$jaInterviewers = isset($jaInterviewers) ? $jaInterviewers : array();
$jaHrCanSchedule = isset($jaHrCanSchedule) ? $jaHrCanSchedule : true;
$jaAssignedIv = isset($D["interviewerUserID"]) ? intval($D["interviewerUserID"]) : 0;
$jaAssignedAt = isset($D["interviewScheduledAt"]) ? trim((string) $D["interviewScheduledAt"]) : "";
$jobLine = isset($D["jobTitle"]) && trim($D["jobTitle"]) !== "" ? trim($D["jobTitle"]) : "";
?>
<div class="ja-followup-panel" data-application-id="<?php echo $appId; ?>">

    <div class="ja-fp-summary">
        <?php if ($jobLine !== ""): ?>
            <div class="ja-fp-summary-item">
                <span class="ja-fp-kicker">Position</span>
                <p class="ja-fp-job"><?php echo jaVal($jobLine); ?></p>
            </div>
        <?php endif; ?>
        <div class="ja-fp-summary-item ja-fp-summary-item--status">
            <span class="ja-fp-kicker">Current status</span>
            <div id="jaFpCurrentBadge"><?php echo jaStatusBadgeHtml($curStatus, "ja-status--lg"); ?></div>
        </div>
    </div>

    <form id="jaFollowupForm" class="ja-fp-form" autocomplete="off">
        <input type="hidden" name="applicationID" value="<?php echo $appId; ?>" />

        <fieldset class="ja-fp-fieldset">
            <legend class="ja-fp-legend">Update application status</legend>
            <div class="ja-fp-chips" role="group" aria-label="Application status">
                <?php foreach ($statuses as $code => $lbl): ?>
                    <button type="button" class="ja-fp-chip ja-fp-chip--status<?php echo $code === $curStatus ? ' is-active' : ''; ?>"
                        data-chip-group="status" data-value="<?php echo htmlspecialchars($code, ENT_QUOTES, "UTF-8"); ?>">
                        <?php echo htmlspecialchars($lbl, ENT_QUOTES, "UTF-8"); ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <select name="applicationStatus" id="jaFpStatus" class="ja-fp-hidden" required tabindex="-1" aria-hidden="true">
                <?php foreach ($statuses as $code => $lbl): ?>
                    <option value="<?php echo htmlspecialchars($code, ENT_QUOTES, "UTF-8"); ?>"<?php echo $code === $curStatus ? ' selected' : ''; ?>>
                        <?php echo htmlspecialchars($lbl, ENT_QUOTES, "UTF-8"); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </fieldset>

        <fieldset class="ja-fp-fieldset">
            <legend class="ja-fp-legend">Follow-up outcome</legend>
            <div class="ja-fp-chips ja-fp-chips--outcome" role="group" aria-label="Follow-up type">
                <?php foreach ($types as $code => $lbl): ?>
                    <button type="button" class="ja-fp-chip ja-fp-chip--outcome" data-chip-group="type"
                        data-value="<?php echo htmlspecialchars($code, ENT_QUOTES, "UTF-8"); ?>">
                        <?php echo htmlspecialchars($lbl, ENT_QUOTES, "UTF-8"); ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <select name="followupType" id="jaFpType" class="ja-fp-hidden" required tabindex="-1" aria-hidden="true">
                <option value="">Select type…</option>
                <?php foreach ($types as $code => $lbl): ?>
                    <option value="<?php echo htmlspecialchars($code, ENT_QUOTES, "UTF-8"); ?>">
                        <?php echo htmlspecialchars($lbl, ENT_QUOTES, "UTF-8"); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </fieldset>

        <?php if ($jaHrCanSchedule): ?>
        <div class="ja-fp-schedule" id="jaFpCallbackWrap" hidden>
            <label class="ja-fp-legend" for="jaFpScheduled" id="jaFpScheduleLabel">Callback date &amp; time</label>
            <input type="datetime-local" name="scheduledAt" id="jaFpScheduled" class="ja-fp-datetime" />
        </div>

        <div class="ja-fp-schedule ja-fp-interview-book" id="jaFpInterviewWrap" hidden>
            <span class="ja-fp-legend">Interview schedule</span>
            <div class="ja-fp-interview-grid">
                <label class="ja-fp-field">
                    <span>Interviewer</span>
                    <select name="interviewerUserID" id="jaFpInterviewer">
                        <option value="">Select interviewer…</option>
                        <?php foreach ($jaInterviewers as $iv): ?>
                            <option value="<?php echo intval($iv["userID"]); ?>"<?php echo ($jaAssignedIv === intval($iv["userID"])) ? ' selected' : ''; ?>>
                                <?php echo htmlspecialchars($iv["displayName"], ENT_QUOTES, "UTF-8"); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="ja-fp-field">
                    <span>Date</span>
                    <input type="date" name="interviewDate" id="jaFpInterviewDate" class="ja-fp-date"
                        min="<?php echo date("Y-m-d"); ?>" />
                </label>
                <label class="ja-fp-field">
                    <span>Time slot (1 hour)</span>
                    <select name="interviewSlotHour" id="jaFpInterviewSlot" disabled>
                        <option value="">Select date &amp; interviewer first…</option>
                    </select>
                </label>
            </div>
            <p class="ja-fp-interview-hint">Slots are 10:00 AM – 6:00 PM based on each interviewer’s weekly availability.</p>
        </div>
        <?php endif; ?>

        <fieldset class="ja-fp-fieldset ja-fp-fieldset--notes">
            <legend class="ja-fp-legend" for="jaFpNotes">Notes</legend>
            <textarea name="notes" id="jaFpNotes" class="ja-fp-notes" rows="4"
                placeholder="What happened on the call? Add details and next steps…" required></textarea>
        </fieldset>

        <div class="ja-fp-actionbar">
            <p class="ja-fp-msg" id="jaFpFormMsg" style="display:none;" role="status"></p>
            <button type="submit" class="ja-fp-save">Save follow-up</button>
        </div>
    </form>

    <section class="ja-fp-history" aria-labelledby="jaFpHistoryTitle">
        <h3 class="ja-fp-history-title" id="jaFpHistoryTitle">Follow-up history</h3>
        <?php if (count($followups) < 1): ?>
            <p class="ja-fp-empty">No follow-ups logged yet.</p>
        <?php else: ?>
            <div class="ja-fp-history-list" id="jaFpTimeline">
                <?php foreach ($followups as $f):
                    $fType = isset($f["followupType"]) ? $f["followupType"] : "";
                    $fStatus = isset($f["applicationStatus"]) ? $f["applicationStatus"] : "pending";
                    $sched = jaFormatScheduled(isset($f["scheduledAt"]) ? $f["scheduledAt"] : "");
                    $when = jaDate(isset($f["createdAt"]) ? $f["createdAt"] : "");
                    $by = isset($f["adminUserName"]) && trim($f["adminUserName"]) !== "" ? $f["adminUserName"] : "Admin";
                ?>
                    <article class="ja-fp-history-card">
                        <header class="ja-fp-history-card-head">
                            <strong><?php echo htmlspecialchars(jaFollowupTypeLabel($fType), ENT_QUOTES, "UTF-8"); ?></strong>
                            <?php echo jaStatusBadgeHtml($fStatus, "ja-status--sm"); ?>
                            <time><?php echo $when; ?></time>
                        </header>
                        <?php if ($sched !== ""): ?>
                            <p class="ja-fp-history-sched">Scheduled: <?php echo htmlspecialchars($sched, ENT_QUOTES, "UTF-8"); ?></p>
                        <?php endif; ?>
                        <p class="ja-fp-history-note"><?php echo nl2br(htmlspecialchars(isset($f["notes"]) ? $f["notes"] : "", ENT_QUOTES, "UTF-8")); ?></p>
                        <footer class="ja-fp-history-meta">Logged by <?php echo htmlspecialchars($by, ENT_QUOTES, "UTF-8"); ?></footer>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
