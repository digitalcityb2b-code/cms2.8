<?php
/**
 * Interviewer skills (repeater) + weekly 1-hour slot picker.
 */
if (!function_exists("ivWeekdays")) {
    require_once __DIR__ . "/interviewer.inc.php";
}
if (!isset($IVFRM) || !is_object($IVFRM)) {
    $IVFRM = new mxForm();
}
if (empty($ivWeekdays) || !is_array($ivWeekdays)) {
    $ivWeekdays = ivWeekdays();
}
if (empty($ivSlotHours) || !is_array($ivSlotHours)) {
    $ivSlotHours = ivSlotHours();
}
if (!is_array($ivSlotMatrix)) {
    $ivUid = isset($id) ? intval($id) : 0;
    $ivSlotMatrix = ivLoadSlotMatrix($ivUid);
}
$ivSkills = isset($ivSkills) && is_array($ivSkills) ? $ivSkills : array();
$ivPanelVisible = !empty($ivShowProfile);
?>
<div class="iv-profile-wrap<?php echo $ivPanelVisible ? ' is-visible' : ''; ?>" id="ivProfileWrap">
    <div class="iv-profile-card">
        <header class="iv-profile-head">
            <h2 class="iv-profile-title">Interviewer profile</h2>
            <p class="iv-profile-sub">Add skills and mark weekly availability in 1-hour slots (10:00 AM – 6:00 PM).</p>
        </header>

        <section class="iv-block iv-block--skills">
            <h3 class="iv-block-title">Skills</h3>
            <p class="iv-block-hint">One skill per row. Leave blank rows empty — they are ignored on save.</p>
            <div class="iv-skills-repeater">
                <?php
                $arrFrmSkill = array(
                    array("type" => "hidden", "name" => "interviewerSkillDID"),
                    array("type" => "text", "name" => "interviewerSkillTitle", "title" => "Skill", "attrp" => ' class="c1"'),
                );
                $skillVals = array();
                if (count($ivSkills) > 0) {
                    foreach ($ivSkills as $s) {
                        $skillVals[] = array(
                            "interviewerSkillDID"   => isset($s["skillID"]) ? $s["skillID"] : "",
                            "interviewerSkillTitle" => isset($s["skillName"]) ? $s["skillName"] : "",
                        );
                    }
                } else {
                    $skillVals[] = array("interviewerSkillDID" => "", "interviewerSkillTitle" => "");
                }
                echo $IVFRM->getFormG(array(
                    "flds" => $arrFrmSkill,
                    "vals" => $skillVals,
                    "type" => 1,
                ));
                ?>
            </div>
        </section>

        <section class="iv-block iv-block--slots">
            <h3 class="iv-block-title">Weekly time slots</h3>
            <p class="iv-block-hint">Tap an hour to mark availability. Each slot is one hour (e.g. 10:00 AM = 10:00–11:00).</p>

            <div class="iv-slots-legend" aria-hidden="true">
                <span><i class="iv-legend-box"></i> Available</span>
            </div>

            <div class="iv-days-wrap">
                <?php foreach ($ivWeekdays as $dayNum => $dayLabel):
                    $dayNum = intval($dayNum);
                ?>
                    <div class="iv-day-row" data-day="<?php echo $dayNum; ?>">
                        <div class="iv-day-label"><?php echo htmlspecialchars($dayLabel, ENT_QUOTES, "UTF-8"); ?></div>
                        <div class="iv-hours" role="group" aria-label="<?php echo htmlspecialchars($dayLabel, ENT_QUOTES, "UTF-8"); ?> hours">
                            <?php foreach ($ivSlotHours as $h):
                                $h = intval($h);
                                $checked = !empty($ivSlotMatrix[$dayNum][$h]);
                                $lbl = function_exists("ivFormatSlotLabel")
                                    ? ivFormatSlotLabel($h)
                                    : (sprintf("%02d:00", $h) . " – " . sprintf("%02d:00", $h + 1));
                                $short = date("g A", strtotime(sprintf("%02d:00", $h)));
                            ?>
                                <label class="iv-hour-pill<?php echo $checked ? ' is-on' : ''; ?>" title="<?php echo htmlspecialchars($lbl, ENT_QUOTES, "UTF-8"); ?>">
                                    <input type="checkbox"
                                        name="ivSlot[<?php echo $dayNum; ?>][<?php echo $h; ?>]"
                                        value="1"<?php echo $checked ? ' checked="checked"' : ''; ?> />
                                    <span class="iv-hour-pill-text"><?php echo htmlspecialchars($short, ENT_QUOTES, "UTF-8"); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</div>
