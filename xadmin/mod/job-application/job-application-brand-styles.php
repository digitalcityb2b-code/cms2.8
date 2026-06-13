<style>
    /* Veridian-style teal brand (no blue) — shared job-application modals */
    :root {
        --ja-teal: #0d9488;
        --ja-teal-dark: #0f766e;
        --ja-teal-light: #2dd4bf;
        --ja-teal-mint: #ccfbf1;
        --ja-teal-pale: #f0fdfa;
        --ja-teal-border: #99f6e4;
        --ja-header-grad: linear-gradient(135deg, #2dd4bf 0%, #0d9488 55%, #0f766e 100%);
        --ja-text: #1e293b;
        --ja-text-muted: #64748b;
    }

    /* Status badges */
    .ja-status {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        line-height: 1.25;
        white-space: nowrap;
        border: 1px solid transparent;
        vertical-align: middle;
    }
    .ja-status--lg { font-size: 12px; padding: 6px 14px; }
    .ja-status--sm { font-size: 10px; padding: 2px 8px; }
    .ja-status--list { font-size: 11px; }
    .ja-status--pending { background: #f1f5f9; color: #475569; border-color: #e2e8f0; }
    .ja-status--shortlisted { background: var(--ja-teal-pale); color: var(--ja-teal-dark); border-color: var(--ja-teal-border); }
    .ja-status--selected { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
    .ja-status--rejected { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    .ja-status--on_hold { background: #fffbeb; color: #b45309; border-color: #fde68a; }

    .ja-list-interviewer-name {
        display: block;
        font-weight: 600;
        color: var(--ja-teal-dark, #0f766e);
        line-height: 1.35;
    }
    .ja-list-interviewer-time {
        display: block;
        margin-top: 2px;
        font-size: 10px;
        font-weight: 500;
        color: var(--ja-text-muted, #64748b);
        line-height: 1.3;
    }
    .ja-interviewer-cell .ja-na { color: #94a3b8; }

    .ja-list-actions { display: flex; flex-wrap: wrap; gap: 6px; justify-content: center; }
    .ja-btn-view,
    .ja-btn-followup {
        display: inline-block;
        padding: 6px 11px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 6px;
        cursor: pointer;
        white-space: nowrap;
        font-family: inherit;
        text-decoration: none !important;
    }
    .ja-btn-view {
        border: none;
        background: var(--ja-teal);
        color: #fff !important;
    }
    .ja-btn-view:hover { background: var(--ja-teal-dark); }
    .ja-btn-followup {
        border: 1px solid #cbd5e1;
        background: #fff;
        color: var(--ja-text) !important;
    }
    .ja-btn-followup:hover { background: var(--ja-teal-pale); border-color: var(--ja-teal-border); }

    /* Shared modal overlay + shell */
    #jaFollowupModal.ja-ja-modal,
    #jaApplicationDetailModal.ja-ja-modal {
        display: none !important;
        position: fixed !important;
        inset: 0 !important;
        z-index: 10012;
        padding: 16px !important;
        background: rgba(30, 41, 59, 0.55) !important;
        overflow: auto !important;
        box-sizing: border-box;
    }
    #jaApplicationDetailModal.ja-ja-modal { z-index: 10011; }
    #jaFollowupModal.ja-ja-modal.ja-is-open,
    #jaApplicationDetailModal.ja-ja-modal.ja-is-open {
        display: flex !important;
        align-items: flex-start;
        justify-content: center;
    }

    #jaFollowupModal .ja-ja-shell,
    #jaApplicationDetailModal .ja-ja-shell {
        display: flex !important;
        flex-direction: column !important;
        flex-flow: column nowrap !important;
        float: none !important;
        width: 100% !important;
        max-width: 640px !important;
        min-width: 0 !important;
        max-height: calc(100vh - 32px) !important;
        margin: 8px auto 24px !important;
        padding: 0 !important;
        overflow: hidden !important;
        border-radius: 14px !important;
        background: #fff !important;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.28) !important;
        position: relative !important;
        border: none !important;
    }
    #jaApplicationDetailModal .ja-ja-shell { max-width: 700px !important; }

    #jaFollowupModal .ja-ja-topbar,
    #jaApplicationDetailModal .ja-ja-topbar {
        flex-shrink: 0;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 12px;
        min-height: 0 !important;
        padding: 12px 14px 12px 18px !important;
        background: var(--ja-header-grad) !important;
        border-radius: 14px 14px 0 0;
    }
    #jaFollowupModal .ja-ja-topbar-text,
    #jaApplicationDetailModal .ja-ja-topbar-text {
        flex: 1 1 auto;
        min-width: 0;
        margin: 0 !important;
        padding: 0 !important;
    }
    #jaFollowupModal .ja-ja-topbar-title,
    #jaApplicationDetailModal .ja-ja-topbar-title {
        display: block !important;
        float: none !important;
        width: auto !important;
        margin: 0 !important;
        padding: 0 !important;
        font-size: 16px !important;
        font-weight: 700 !important;
        color: #fff !important;
        line-height: 1.2 !important;
    }
    #jaFollowupModal .ja-ja-topbar-sub,
    #jaApplicationDetailModal .ja-ja-topbar-sub {
        display: block !important;
        float: none !important;
        width: auto !important;
        margin: 3px 0 0 !important;
        padding: 0 !important;
        font-size: 13px !important;
        font-weight: 400 !important;
        color: rgba(255, 255, 255, 0.95) !important;
        line-height: 1.3 !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #jaFollowupModal .ja-ja-close,
    #jaApplicationDetailModal .ja-ja-close {
        flex-shrink: 0;
        display: flex !important;
        align-items: center;
        justify-content: center;
        float: none !important;
        width: 32px !important;
        height: 32px !important;
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        border-radius: 6px !important;
        background: transparent !important;
        color: #fff !important;
        cursor: pointer;
        font-family: inherit;
        opacity: 0.9;
    }
    #jaFollowupModal .ja-ja-close span,
    #jaApplicationDetailModal .ja-ja-close span {
        font-size: 26px;
        font-weight: 300;
        line-height: 1;
        margin-top: -2px;
    }
    #jaFollowupModal .ja-ja-close:hover,
    #jaApplicationDetailModal .ja-ja-close:hover {
        background: rgba(255, 255, 255, 0.15) !important;
        opacity: 1;
    }

    #jaFollowupModal .ja-ja-scroll,
    #jaApplicationDetailModal .ja-ja-scroll {
        flex: 1 1 auto;
        float: none !important;
        width: 100% !important;
        overflow-x: hidden !important;
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    #jaFollowupModal .ja-ja-scroll ul,
    #jaApplicationDetailModal .ja-ja-scroll ul,
    #jaFollowupModal .ja-ja-scroll form,
    #jaApplicationDetailModal .ja-ja-scroll form,
    #jaFollowupModal .ja-ja-scroll p,
    #jaApplicationDetailModal .ja-ja-scroll p,
    #jaFollowupModal .ja-ja-scroll label,
    #jaApplicationDetailModal .ja-ja-scroll label,
    #jaFollowupModal .ja-ja-scroll h3,
    #jaFollowupModal .ja-ja-scroll h4,
    #jaApplicationDetailModal .ja-ja-scroll h3,
    #jaApplicationDetailModal .ja-ja-scroll h4,
    #jaFollowupModal .ja-ja-scroll textarea,
    #jaApplicationDetailModal .ja-ja-scroll textarea,
    #jaFollowupModal .ja-ja-scroll input,
    #jaApplicationDetailModal .ja-ja-scroll input,
    #jaFollowupModal .ja-ja-scroll button,
    #jaApplicationDetailModal .ja-ja-scroll button,
    #jaFollowupModal .ja-ja-scroll div,
    #jaApplicationDetailModal .ja-ja-scroll div {
        float: none !important;
        box-sizing: border-box;
    }

    #jaFollowupModal .ja-loading,
    #jaApplicationDetailModal .ja-loading {
        padding: 48px 20px;
        text-align: center;
        color: var(--ja-text-muted);
    }
</style>
