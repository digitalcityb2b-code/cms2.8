(function ($) {
    "use strict";

    function interviewerRoleId() {
        var id = window.IV_INTERVIEWER_ROLE_ID;
        return id ? String(id) : "";
    }

    function isInterviewerRole(roleId) {
        var target = interviewerRoleId();
        if (target && String(roleId) === target) {
            return true;
        }
        var map = window.IV_ROLE_KEYS || {};
        var key = map[String(roleId)] || map[roleId] || "";
        return String(key).toLowerCase() === String(window.IV_ROLE_INTERVIEWER).toLowerCase();
    }

    function $roleSelect() {
        var $s = $("#roleID");
        if ($s.length) {
            return $s;
        }
        return $('select[name="roleID"]');
    }

    function toggleProfile() {
        var $wrap = $("#ivProfileWrap");
        if (!$wrap.length) {
            return;
        }
        var roleId = $roleSelect().val();
        if (isInterviewerRole(roleId)) {
            $wrap.addClass("is-visible").show();
        } else {
            $wrap.removeClass("is-visible").hide();
        }
        stripIvValidateG();
    }

    function stripIvValidateG() {
        $("#ivProfileWrap").find("li[validateG]").removeAttr("validateG");
    }

    function bindSlotPills() {
        $("#ivProfileWrap .iv-hour-pill").each(function () {
            var $pill = $(this);
            var on = $pill.find("input[type=checkbox]").prop("checked");
            $pill.toggleClass("is-on", !!on);
        });
        $(document).off("change.ivPill", "#ivProfileWrap .iv-hour-pill input").on(
            "change.ivPill",
            "#ivProfileWrap .iv-hour-pill input",
            function () {
                $(this).closest(".iv-hour-pill").toggleClass("is-on", this.checked);
            }
        );
    }

    /** Re-bind save so validation runs after stripping interviewer validateG rules. */
    function rebindSaveButton() {
        var $frm = $("#frmAddEdit");
        if (!$frm.length) {
            return;
        }
        var frmID = $frm.attr("id");
        var fileEl = $frm.find("div.mx-file-upload");
        var url = typeof MODINCURL !== "undefined" ? MODINCURL : "";
        var $btn = $('a.fa-save[rel="' + frmID + '"]');

        if (typeof MXFILELIST[frmID] === "undefined") {
            MXFILELIST[frmID] = [];
        }
        if (typeof MXFIELDNAMES[frmID] === "undefined") {
            MXFIELDNAMES[frmID] = [];
        }

        $frm.mxvalidateS();
        $btn.off("click").on("click", function (e) {
            e.preventDefault();
            stripIvValidateG();
            mxSubmitForm($frm, fileEl, { button: "a.fa-save", url: url });
            return false;
        });
    }

    $(function () {
        if (window.IV_SHOW_PROFILE) {
            $("#ivProfileWrap").addClass("is-visible").show();
        }
        toggleProfile();
        bindSlotPills();
        $roleSelect().on("change.iv", function () {
            toggleProfile();
            bindSlotPills();
        });
        stripIvValidateG();
        rebindSaveButton();
    });
})(jQuery);
