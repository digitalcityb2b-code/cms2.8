/* ========================================================================
   Veridian Careers — Home page interactions.
   Scope:
     1. Platform filter chips + scroll spy.
     2. "Apply Now" modal: open on click, populate job context, submit form
        through the platform's mxinitform pipeline, show success state.
     3. Visible filename chip + remove button for the resume upload widget.
   ======================================================================== */
(function () {
    "use strict";

    /* --------------------------------------------------------------------
       Platform filter / scroll spy (no jQuery dependency)
       -------------------------------------------------------------------- */
    function initPlatformFilter(root) {
        var nav      = root.querySelector(".platform-nav");
        var chips    = root.querySelectorAll(".platform-nav .chip");
        var sections = root.querySelectorAll(".platform-section");
        if (!nav || !chips.length || !sections.length) return;

        function setActive(platform) {
            chips.forEach(function (c) {
                c.classList.toggle("is-active", c.getAttribute("data-platform") === platform);
            });
            sections.forEach(function (s) {
                if (platform === "all") {
                    s.classList.remove("is-hidden");
                } else {
                    s.classList.toggle("is-hidden", s.getAttribute("data-platform") !== platform);
                }
            });
        }

        chips.forEach(function (chip) {
            chip.addEventListener("click", function () {
                var platform = chip.getAttribute("data-platform");
                setActive(platform);

                if (platform !== "all") {
                    var target = root.querySelector('.platform-section[data-platform="' + platform + '"]');
                    if (target) {
                        requestAnimationFrame(function () {
                            target.scrollIntoView({ behavior: "smooth", block: "start" });
                        });
                    }
                } else {
                    window.scrollTo({ top: 0, behavior: "smooth" });
                }
            });
        });

        var ticking = false;
        window.addEventListener("scroll", function () {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(function () {
                ticking = false;
                var allChip = root.querySelector('.chip[data-platform="all"]');
                if (!allChip || !allChip.classList.contains("is-active")) return;
                var pivot = window.innerHeight * 0.25;
                var current = null;
                sections.forEach(function (s) {
                    var rect = s.getBoundingClientRect();
                    if (rect.top <= pivot && rect.bottom > pivot) current = s;
                });
                if (!current) return;
                var platform = current.getAttribute("data-platform");
                chips.forEach(function (c) {
                    if (c.getAttribute("data-platform") === "all") return;
                    c.classList.toggle("is-section-active", c.getAttribute("data-platform") === platform);
                });
            });
        }, { passive: true });
    }

    /* --------------------------------------------------------------------
       File widget enhancements: visible filename chip + reset helper.
       The CMS file widget (mx-file-upload) appends <li> elements with the
       filename only in the title attr. We observe the <ul> and inject a
       visible label + icon so the user sees what they selected.
       -------------------------------------------------------------------- */
    function getFilenameFromLi(li) {
        var title = li.getAttribute("title") || "";
        // Format set by core/js/form.inc.js: "<size> : <filename>"
        var idx = title.indexOf(" : ");
        var name = idx >= 0 ? title.slice(idx + 3) : title;
        return name.trim();
    }

    function decorateFileLi(li) {
        if (!li || li.classList.contains("vj-decorated")) return;
        li.classList.add("vj-decorated");

        var name = getFilenameFromLi(li);
        if (!name) return;

        var dot = name.lastIndexOf(".");
        var ext = dot > 0 ? name.slice(dot + 1).toUpperCase() : "FILE";

        // Inject a chip with extension badge + filename. Keep the original
        // delete anchor (CMS attaches its own click handler to it).
        var wrap = document.createElement("span");
        wrap.className = "vj-file-chip";
        wrap.innerHTML =
            '<span class="vj-file-ext">' + ext + '</span>' +
            '<span class="vj-file-name"></span>';
        wrap.querySelector(".vj-file-name").textContent = name;

        // Insert right after the existing <a class="del"> so layout is:
        //   [ext-badge] [name] [×]
        var del = li.querySelector("a.del");
        if (del && del.nextSibling) {
            li.insertBefore(wrap, del.nextSibling);
        } else {
            li.appendChild(wrap);
        }
    }

    function initFileWidgetObserver(form) {
        var lists = form.querySelectorAll(".mx-file-upload ul");
        if (!lists.length || typeof MutationObserver === "undefined") return;

        lists.forEach(function (ul) {
            // Decorate anything already present (defensive).
            ul.querySelectorAll("li").forEach(decorateFileLi);

            new MutationObserver(function (mutations) {
                mutations.forEach(function (m) {
                    m.addedNodes.forEach(function (n) {
                        if (n.nodeType === 1 && n.tagName === "LI") {
                            decorateFileLi(n);
                            // Mark the wrapper as "has files" for CSS hooks.
                            ul.closest(".mx-file-upload").classList.add("has-files");
                        }
                    });
                    if (m.removedNodes.length && ul.children.length === 0) {
                        var w = ul.closest(".mx-file-upload");
                        if (w) w.classList.remove("has-files");
                    }
                });
            }).observe(ul, { childList: true });
        });
    }

    /* --------------------------------------------------------------------
       Apply-Now modal + form wiring (jQuery is available at this point)
       -------------------------------------------------------------------- */
    function initApplyModal(root) {
        var modal = document.getElementById("vjApplyModal");
        var form  = document.getElementById("frmJobApplication");
        if (!modal || !form) return;

        var $        = window.jQuery;
        var $form    = $(form);
        var titleEl  = modal.querySelector("[data-vj-title]");
        var platEl   = modal.querySelector("[data-vj-platform]");
        var locEl    = modal.querySelector("[data-vj-location]");
        var success  = modal.querySelector("#vjApplySuccess");
        var successMsgEl = modal.querySelector("[data-vj-success-msg]");
        var hiddenID = form.querySelector('input[name="jobPostingID"]');
        var submitBtn = form.querySelector("#vjApplySubmitBtn");
        var captchaQ   = form.querySelector("[data-vj-captcha-q]");
        var captchaIn  = form.querySelector("#captchaAnswer");
        var captchaIDi = form.querySelector('input[name="captchaID"]');
        var captchaBtn = form.querySelector("[data-vj-captcha-refresh]");

        // Inputs that must be filled (required text/select/url + captcha + file).
        var requiredFields = Array.prototype.slice.call(
            form.querySelectorAll('li[validate*="required"] input, li[validate*="required"] textarea, li[validate*="required"] select')
        );
        if (captchaIn && requiredFields.indexOf(captchaIn) === -1) requiredFields.push(captchaIn);

        function fileWidgetHasFile() {
            var w = form.querySelector(".mx-file-upload");
            if (!w) return true; // no file widget -> not gated by it
            if (w.classList.contains("has-files")) return true;
            return (window.MXFILELIST && window.MXFILELIST[form.id] && window.MXFILELIST[form.id].length > 0) === true;
        }

        function isFormComplete() {
            for (var i = 0; i < requiredFields.length; i++) {
                var el = requiredFields[i];
                if (el.type === "checkbox" || el.type === "radio") {
                    if (!el.checked) return false;
                } else if ((el.value || "").trim() === "") {
                    return false;
                }
            }
            return fileWidgetHasFile();
        }

        function refreshSubmitState() {
            if (!submitBtn) return;
            if (isFormComplete()) {
                submitBtn.classList.remove("is-disabled");
                submitBtn.setAttribute("aria-disabled", "false");
            } else {
                submitBtn.classList.add("is-disabled");
                submitBtn.setAttribute("aria-disabled", "true");
            }
        }

        // Recompute when inputs change.
        form.addEventListener("input",  refreshSubmitState);
        form.addEventListener("change", refreshSubmitState);
        // The file widget mutates a UL after the user picks a file; the
        // observer below also calls refreshSubmitState for both add/remove.
        var fileLists = form.querySelectorAll(".mx-file-upload ul");
        if (fileLists.length && typeof MutationObserver !== "undefined") {
            fileLists.forEach(function (ul) {
                new MutationObserver(refreshSubmitState).observe(ul, { childList: true });
            });
        }

        function setCaptcha(payload) {
            if (!payload) return;
            if (captchaQ   && payload.question) captchaQ.textContent = payload.question;
            if (captchaIDi && payload.id)       captchaIDi.value     = payload.id;
            if (captchaIn) captchaIn.value = "";
            refreshSubmitState();
        }

        function fetchNewCaptcha() {
            if (!captchaBtn) return;
            captchaBtn.classList.add("is-spinning");
            $.ajax({
                url: window.MODINCURL || (window.SITEURL + "/mod/home/x-home.inc.php"),
                type: "post",
                dataType: "json",
                data: { xAction: "GET_CAPTCHA" }
            }).done(function (resp) {
                if (resp && resp.err == 0 && resp.captcha) setCaptcha(resp.captcha);
            }).always(function () {
                setTimeout(function () { captchaBtn.classList.remove("is-spinning"); }, 400);
            });
        }
        if (captchaBtn) captchaBtn.addEventListener("click", fetchNewCaptcha);

        function resetFormState() {
            form.reset();
            $form.find(".err").removeClass("err");
            $form.find("p.e").remove();
            $form.find(".mx-file-upload ul").empty();
            $form.find(".mx-file-upload").removeClass("has-files");
            if (window.MXFILELIST   && window.MXFILELIST[form.id])   window.MXFILELIST[form.id]   = [];
            if (window.MXFIELDNAMES && window.MXFIELDNAMES[form.id]) window.MXFIELDNAMES[form.id] = [];
            // Get a fresh CAPTCHA so the user can't accidentally reuse a
            // consumed token on a re-open.
            fetchNewCaptcha();
            refreshSubmitState();
        }

        function openModal(opts) {
            opts = opts || {};
            resetFormState();
            if (hiddenID && opts.jobID) hiddenID.value = String(opts.jobID);
            if (titleEl)  titleEl.textContent = opts.jobTitle ? "Apply for " + opts.jobTitle : "Job Application";
            if (platEl)   platEl.textContent  = opts.platform || "";
            if (locEl)    locEl.textContent   = opts.location || "";

            if (success) success.hidden = true;
            form.style.display = "";

            modal.classList.add("is-open");
            modal.setAttribute("aria-hidden", "false");
            document.body.classList.add("vj-modal-open");

            setTimeout(function () {
                var first = form.querySelector('input[name="fullName"]');
                if (first) first.focus();
            }, 200);
        }

        function closeModal() {
            modal.classList.remove("is-open");
            modal.setAttribute("aria-hidden", "true");
            document.body.classList.remove("vj-modal-open");
        }

        root.querySelectorAll(".apply-btn").forEach(function (btn) {
            btn.addEventListener("click", function () {
                openModal({
                    jobID:    btn.getAttribute("data-job-id"),
                    jobTitle: btn.getAttribute("data-job-title") || "",
                    platform: btn.getAttribute("data-job-platform") || "",
                    location: btn.getAttribute("data-job-location") || "",
                });
            });
        });

        modal.querySelectorAll("[data-vj-close]").forEach(function (el) {
            el.addEventListener("click", function (e) {
                e.preventDefault();
                closeModal();
            });
        });
        document.addEventListener("keydown", function (e) {
            if (e.key === "Escape" && modal.classList.contains("is-open")) closeModal();
        });

        // Visible filename chips for the resume upload widget.
        initFileWidgetObserver(form);

        // Wire the form through the CMS pipeline (validation + JWT + multipart submit).
        $form.mxinitform({ callback: onSubmit });

        function onSubmit(response) {
            if (typeof window.hideMxLoader === "function") window.hideMxLoader();

            if (response && typeof response === "object" && response.err == 0) {
                form.style.display = "none";
                if (successMsgEl && response.msg) successMsgEl.textContent = response.msg;
                if (success) success.hidden = false;
            } else {
                var msg = (response && response.msg) ? response.msg : "Something went wrong. Please try again.";
                // Server may have issued a fresh CAPTCHA (e.g. after invalid answer).
                if (response && response.captcha) setCaptcha(response.captcha);
                refreshSubmitState();
                if ($ && typeof $.mxalert === "function") {
                    $.mxalert({ msg: msg });
                } else {
                    alert(msg);
                }
            }
            return false;
        }

        // Initial state: button disabled until requirements are satisfied.
        refreshSubmitState();
    }

    /* --------------------------------------------------------------------
       Boot
       -------------------------------------------------------------------- */
    function boot() {
        var root = document.querySelector(".veridian-jobs");
        if (!root) return;
        initPlatformFilter(root);

        if (typeof window.jQuery === "undefined" || typeof window.jQuery.fn.mxinitform !== "function") {
            // jQuery / mxinitform not loaded — modal won't function. Filter still works.
            return;
        }
        initApplyModal(root);
    }

    // Defer the modal init until jQuery's internal $(document).ready queue
    // has flushed — that's when validate.inc.js attaches $.fn.mxvalidateS.
    // Falls back to native DOMContentLoaded if jQuery is missing entirely
    // (in which case only the filter is wired).
    if (typeof window.jQuery !== "undefined") {
        window.jQuery(function () { boot(); });
    } else if (document.readyState !== "loading") {
        boot();
    } else {
        document.addEventListener("DOMContentLoaded", boot);
    }
})();
