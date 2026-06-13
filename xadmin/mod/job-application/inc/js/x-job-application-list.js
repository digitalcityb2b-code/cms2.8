/**
 * Job Applications list — View Details + Followup Details modals.
 */
(function ($) {
    "use strict";

    var incUrl = typeof MODINCURL !== "undefined"
        ? MODINCURL
        : (typeof ADMINURL !== "undefined" ? ADMINURL + "/mod/job-application/x-job-application.inc.php" : "");

    var $detailModal = null;
    var $followupModal = null;

    function portalModal($m) {
        if ($m.length && !$m.data("ja-portaled")) {
            $m.appendTo(document.body);
            $m.data("ja-portaled", true);
        }
    }

    function getDetailModal() {
        if (!$detailModal || !$detailModal.length) {
            $detailModal = $("#jaApplicationDetailModal");
            portalModal($detailModal);
        }
        return $detailModal;
    }

    function getFollowupModal() {
        if (!$followupModal || !$followupModal.length) {
            $followupModal = $("#jaFollowupModal");
            portalModal($followupModal);
        }
        return $followupModal;
    }

    function closeDetailModal() {
        var $m = getDetailModal();
        if ($m.length) {
            $m.removeClass("ja-is-open").attr("aria-hidden", "true");
        }
    }

    function closeFollowupModal() {
        var $m = getFollowupModal();
        if ($m.length) {
            $m.removeClass("ja-is-open").attr("aria-hidden", "true");
        }
    }

    function closeAllModals() {
        closeDetailModal();
        closeFollowupModal();
    }

    function modPayload(xAction, id) {
        return {
            xAction: xAction,
            id: id,
            modName: $("#modName").val() || "job-application",
            pageType: $("#pageType").val() || "list"
        };
    }

    function openDetailModal(applicationID) {
        var $m = getDetailModal();
        var $body = $("#jaApplicationDetailBody");

        if (!$m.length || !applicationID) {
            return false;
        }

        closeFollowupModal();
        $body.html('<div class="ja-loading">Loading&hellip;</div>');
        var cName = $("#jaModalSubtitle").data("candidate-name") || "";
        $("#jaModalSubtitle").text(cName ? cName + " · #" + applicationID : "Loading…");
        $m.addClass("ja-is-open").attr("aria-hidden", "false");

        $.mxajax({
            url: incUrl,
            type: "POST",
            data: modPayload("GET_DETAIL", applicationID),
            dataType: "json"
        }).then(function (json) {
            if (json && json.err == 0 && json.html) {
                $body.html(json.html);
                var appId = $body.find(".ja-view--modal").data("application-id");
                var name = $("#jaModalSubtitle").data("candidate-name") || "";
                $("#jaModalSubtitle").text(
                    name ? name + " · #" + (appId || applicationID) : "Application #" + applicationID
                );
            } else {
                var msg = (json && json.msg) ? json.msg : "Could not load application details.";
                $body.html('<div class="no-records">' + msg + "</div>");
            }
        }).fail(function () {
            $body.html('<div class="no-records">Request failed. Please try again.</div>');
        });

        return false;
    }

    function bindFollowupForm($root) {
        var $form = $root.find("#jaFollowupForm");
        if (!$form.length) {
            $form = $root.is("#jaFollowupForm") ? $root : $("#jaFollowupForm");
        }

        var $panel = $form.closest(".ja-followup-panel");
        if (!$panel.length) {
            $panel = $root.hasClass("ja-followup-panel") ? $root : $root;
        }

        var $status = $form.find("#jaFpStatus");
        var $type = $form.find("#jaFpType");
        var $callbackWrap = $form.find("#jaFpCallbackWrap");
        var $interviewWrap = $form.find("#jaFpInterviewWrap");
        var $schedLabel = $form.find("#jaFpScheduleLabel");
        var $sched = $form.find("#jaFpScheduled");
        var $ivUser = $form.find("#jaFpInterviewer");
        var $ivDate = $form.find("#jaFpInterviewDate");
        var $ivSlot = $form.find("#jaFpInterviewSlot");
        var $currentBadge = $panel.find("#jaFpCurrentBadge");
        var slotsLoading = false;

        function syncChips($select, group) {
            var val = $select.val();
            $form.find('.ja-fp-chip[data-chip-group="' + group + '"]').each(function () {
                $(this).toggleClass("is-active", $(this).data("value") === val);
            });
        }

        function isInterviewBooking() {
            return $status.val() === "interview scheduled" && $type.val() === "interview_scheduled";
        }

        function resetSlotSelect(msg) {
            $ivSlot.prop("disabled", true).html(
                '<option value="">' + (msg || "Select date & interviewer first…") + "</option>"
            );
        }

        function loadInterviewSlots() {
            if (!$interviewWrap.length || !isInterviewBooking()) {
                return;
            }
            var ivId = parseInt($ivUser.val(), 10);
            var ivDate = $ivDate.val();
            var appId = parseInt($form.find("[name=applicationID]").val(), 10);
            if (!ivId || !ivDate) {
                resetSlotSelect();
                return;
            }
            if (slotsLoading) {
                return;
            }
            slotsLoading = true;
            resetSlotSelect("Loading slots…");
            $.mxajax({
                url: incUrl,
                type: "POST",
                data: {
                    xAction: "GET_INTERVIEWER_SLOTS",
                    interviewerUserID: ivId,
                    interviewDate: ivDate,
                    applicationID: appId,
                    modName: $("#modName").val() || "job-application",
                    pageType: $("#pageType").val() || "list"
                },
                dataType: "json"
            }).then(function (json) {
                slotsLoading = false;
                if (!json || json.err != 0 || !json.slots || !json.slots.length) {
                    resetSlotSelect("No slots available for this day");
                    return;
                }
                var html = '<option value="">Select time slot…</option>';
                json.slots.forEach(function (s) {
                    html += '<option value="' + s.value + '">' + s.label + "</option>";
                });
                $ivSlot.prop("disabled", false).html(html);
            }).fail(function () {
                slotsLoading = false;
                resetSlotSelect("Could not load slots");
            });
        }

        function toggleSchedule() {
            var t = $type.val();
            if (isInterviewBooking() && $interviewWrap.length) {
                $callbackWrap.prop("hidden", true);
                $interviewWrap.prop("hidden", false);
                $sched.prop("required", false).val("");
                $ivUser.prop("required", true);
                $ivDate.prop("required", true);
                $ivSlot.prop("required", true);
                loadInterviewSlots();
                return;
            }
            if ($interviewWrap.length) {
                $interviewWrap.prop("hidden", true);
                $ivUser.prop("required", false);
                $ivDate.prop("required", false);
                $ivSlot.prop("required", false);
                resetSlotSelect();
            }
            if (t === "callback_requested") {
                $callbackWrap.prop("hidden", false);
                $schedLabel.text("Callback date & time");
                $sched.prop("required", true);
            } else if (t === "interview_scheduled") {
                $callbackWrap.prop("hidden", false);
                $schedLabel.text("Interview date & time");
                $sched.prop("required", true);
            } else {
                $callbackWrap.prop("hidden", true);
                $sched.prop("required", false).val("");
            }
        }

        $form.find(".ja-fp-chip").off("click.ja").on("click.ja", function () {
            var $chip = $(this);
            var group = $chip.data("chip-group");
            var val = $chip.data("value");
            if (group === "status") {
                $status.val(val);
                syncChips($status, "status");
                toggleSchedule();
            } else if (group === "type") {
                $type.val(val);
                syncChips($type, "type");
                toggleSchedule();
            }
        });

        $status.off("change.ja").on("change.ja", function () {
            syncChips($status, "status");
            toggleSchedule();
        });
        $type.off("change.ja").on("change.ja", toggleSchedule);
        $ivUser.add($ivDate).off("change.jaIv").on("change.jaIv", loadInterviewSlots);
        syncChips($status, "status");
        syncChips($type, "type");
        toggleSchedule();

        $form.off("submit.ja").on("submit.ja", function (e) {
            e.preventDefault();
            var $msg = $form.find("#jaFpFormMsg");
            var appId = parseInt($form.find("[name=applicationID]").val(), 10);
            $msg.hide().removeClass("is-ok is-err");

            if (!$type.val()) {
                $msg.addClass("is-err").text("Please select a follow-up outcome.").show();
                return false;
            }

            if (isInterviewBooking() && $interviewWrap.length) {
                if (!$ivUser.val()) {
                    $msg.addClass("is-err").text("Please select an interviewer.").show();
                    return false;
                }
                if (!$ivDate.val()) {
                    $msg.addClass("is-err").text("Please select an interview date.").show();
                    return false;
                }
                if (!$ivSlot.val()) {
                    $msg.addClass("is-err").text("Please select an interview time slot.").show();
                    return false;
                }
            }

            $.mxajax({
                url: incUrl,
                type: "POST",
                data: $form.serialize() + "&xAction=SAVE_FOLLOWUP",
                dataType: "json"
            }).then(function (json) {
                if (json && json.err == 0) {
                    $msg.addClass("is-ok").text(json.msg || "Saved.").show();
                    if (json.html) {
                        $("#jaFollowupBody").html(json.html);
                        bindFollowupForm($("#jaFollowupBody").find(".ja-followup-panel"));
                    }
                    if (json.statusBadge && appId) {
                        $('.ja-status-cell[data-application-id="' + appId + '"]').html(json.statusBadge);
                        $("#jaFpCurrentBadge").html(
                            json.statusBadge.replace(/ja-status--list/g, "ja-status--lg")
                        );
                    }
                } else {
                    $msg.addClass("is-err").text((json && json.msg) ? json.msg : "Could not save.").show();
                }
            }).fail(function () {
                $msg.addClass("is-err").text("Request failed. Please try again.").show();
            });
            return false;
        });
    }

    function openFollowupModal(applicationID) {
        var $m = getFollowupModal();
        var $body = $("#jaFollowupBody");

        if (!$m.length || !applicationID) {
            return false;
        }

        closeDetailModal();
        $body.html('<div class="ja-loading">Loading&hellip;</div>');
        var cName = $("#jaFollowupSubtitle").data("candidate-name") || "";
        $("#jaFollowupSubtitle").text(cName ? cName + " · #" + applicationID : "Loading…");
        $m.addClass("ja-is-open").attr("aria-hidden", "false");

        $.mxajax({
            url: incUrl,
            type: "POST",
            data: modPayload("GET_FOLLOWUP", applicationID),
            dataType: "json"
        }).then(function (json) {
            if (json && json.err == 0 && json.html) {
                $body.html(json.html);
                var name = $("#jaFollowupSubtitle").data("candidate-name") || "";
                $("#jaFollowupSubtitle").text(
                    name ? name + " · #" + applicationID : "Application #" + applicationID
                );
                var $panel = $body.find(".ja-followup-panel");
                bindFollowupForm($panel);
            } else {
                var msg = (json && json.msg) ? json.msg : "Could not load follow-up.";
                $body.html('<div class="no-records">' + msg + "</div>");
            }
        }).fail(function () {
            $body.html('<div class="no-records">Request failed. Please try again.</div>');
        });

        return false;
    }

    $(function () {
        getDetailModal();
        getFollowupModal();

        $(document).on("click", ".ja-btn-view", function (e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            var id = parseInt($(this).data("application-id"), 10);
            var candidateName = $(this).data("candidate-name") || $(this).attr("data-candidate-name") || "";
            $("#jaModalSubtitle").data("candidate-name", candidateName);
            openDetailModal(id);
            return false;
        });

        $(document).on("click", ".ja-btn-followup", function (e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            var id = parseInt($(this).data("application-id"), 10);
            var candidateName = $(this).data("candidate-name") || $(this).attr("data-candidate-name") || "";
            $("#jaFollowupSubtitle").data("candidate-name", candidateName);
            openFollowupModal(id);
            return false;
        });

        $(document).on("click", "[data-ja-modal-close], [data-ja-followup-close]", function (e) {
            e.preventDefault();
            e.stopPropagation();
            if ($(this).is("[data-ja-followup-close]")) {
                closeFollowupModal();
            } else {
                closeDetailModal();
            }
            return false;
        });

        $(document).on("click", "#jaApplicationDetailModal.ja-is-open", function (e) {
            if ($(e.target).is("#jaApplicationDetailModal")) {
                closeDetailModal();
            }
        });

        $(document).on("click", "#jaFollowupModal.ja-is-open", function (e) {
            if ($(e.target).is("#jaFollowupModal")) {
                closeFollowupModal();
            }
        });

        $(document).on("keydown", function (e) {
            if (e.key === "Escape" || e.keyCode === 27) {
                closeAllModals();
            }
        });
    });
})(jQuery);
