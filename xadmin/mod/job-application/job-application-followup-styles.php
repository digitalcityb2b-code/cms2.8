<style>
    /* Follow-up panel content (shell in job-application-brand-styles.php) */
    .ja-followup-panel {
        display: block;
        width: 100%;
        padding: 0;
    }

    .ja-fp-summary {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
        padding: 16px 20px;
        background: var(--ja-teal-pale, #f0fdfa);
        border-bottom: 1px solid var(--ja-teal-border, #99f6e4);
    }
    @media (min-width: 520px) {
        .ja-fp-summary {
            grid-template-columns: 1fr auto;
            align-items: start;
        }
        .ja-fp-summary-item--status { text-align: right; }
    }
    .ja-fp-kicker {
        display: block;
        margin-bottom: 5px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--ja-text-muted, #64748b);
    }
    .ja-fp-job {
        margin: 0;
        font-size: 14px;
        font-weight: 600;
        color: var(--ja-text, #1e293b);
        line-height: 1.45;
        word-break: break-word;
    }

    .ja-fp-form {
        display: block;
        width: 100%;
        padding: 18px 20px 0;
        border-bottom: 1px solid #e2e8f0;
    }
    .ja-fp-fieldset {
        display: block;
        width: 100%;
        margin: 0 0 18px;
        padding: 0;
        border: 0;
        min-width: 0;
    }
    .ja-fp-legend {
        display: block;
        width: 100%;
        margin: 0 0 10px;
        padding: 0;
        font-size: 13px;
        font-weight: 700;
        color: var(--ja-text, #334155);
    }

    .ja-fp-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        width: 100%;
    }
    .ja-fp-chip {
        display: inline-block;
        margin: 0;
        padding: 9px 14px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.25;
        color: #475569;
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        cursor: pointer;
        font-family: inherit;
        transition: all 0.15s ease;
    }
    .ja-fp-chip--outcome {
        border-radius: 10px;
        white-space: normal;
        text-align: left;
        flex: 1 1 calc(50% - 4px);
        min-width: 140px;
    }
    @media (max-width: 400px) {
        .ja-fp-chip--outcome { flex: 1 1 100%; }
    }
    .ja-fp-chip:hover {
        border-color: var(--ja-teal-light, #2dd4bf);
        color: var(--ja-teal-dark, #0f766e);
    }
    .ja-fp-chip.is-active {
        background: var(--ja-teal, #0d9488);
        border-color: var(--ja-teal, #0d9488);
        color: #fff;
    }
    .ja-fp-hidden {
        position: absolute !important;
        width: 1px !important;
        height: 1px !important;
        overflow: hidden !important;
        clip: rect(0, 0, 0, 0) !important;
        border: 0 !important;
        padding: 0 !important;
        margin: -1px !important;
    }

    .ja-fp-schedule {
        display: block;
        width: 100%;
        margin: 0 0 18px;
        padding: 14px 16px;
        background: var(--ja-teal-pale, #f0fdfa);
        border: 1px solid var(--ja-teal-border, #99f6e4);
        border-radius: 10px;
    }
    .ja-fp-schedule[hidden] { display: none !important; }
    .ja-fp-schedule .ja-fp-legend { color: var(--ja-teal-dark, #0f766e); margin-bottom: 8px; }
    .ja-fp-datetime {
        display: block;
        width: 100%;
        padding: 10px 12px;
        font-size: 14px;
        border: 1px solid var(--ja-teal-border, #99f6e4);
        border-radius: 8px;
        background: #fff;
        color: var(--ja-text, #1e293b);
        font-family: inherit;
    }
    .ja-fp-interview-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
        margin-top: 8px;
    }
    @media (min-width: 560px) {
        .ja-fp-interview-grid { grid-template-columns: 1fr 1fr 1fr; }
    }
    .ja-fp-field { display: block; }
    .ja-fp-field > span {
        display: block;
        margin-bottom: 6px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--ja-text-muted, #64748b);
    }
    .ja-fp-field select,
    .ja-fp-field .ja-fp-date {
        display: block;
        width: 100%;
        padding: 10px 12px;
        font-size: 13px;
        border: 1px solid var(--ja-teal-border, #99f6e4);
        border-radius: 8px;
        background: #fff;
        font-family: inherit;
    }
    .ja-fp-interview-hint {
        margin: 10px 0 0;
        font-size: 11px;
        color: var(--ja-text-muted, #64748b);
        line-height: 1.45;
    }

    .ja-fp-fieldset--notes { margin-bottom: 0; }
    .ja-fp-notes {
        display: block;
        width: 100%;
        min-height: 96px;
        height: auto !important;
        padding: 12px 14px;
        font-size: 13px;
        font-family: inherit;
        line-height: 1.5;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        resize: vertical;
        color: var(--ja-text, #1e293b);
        background: #fff;
    }
    .ja-fp-notes:focus {
        outline: none;
        border-color: var(--ja-teal, #0d9488);
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
    }

    .ja-fp-actionbar {
        display: block;
        width: calc(100% + 40px);
        margin: 16px -20px 0;
        padding: 14px 20px 18px;
        background: #f1f5f9;
        border-top: 1px solid #e2e8f0;
        clear: both;
    }
    .ja-fp-msg {
        display: block;
        width: 100%;
        margin: 0 0 10px;
        padding: 8px 12px;
        font-size: 12px;
        border-radius: 8px;
    }
    .ja-fp-msg.is-ok { color: #047857; background: #ecfdf5; }
    .ja-fp-msg.is-err { color: #b91c1c; background: #fef2f2; }
    .ja-fp-save {
        display: block;
        width: 100%;
        margin: 0;
        padding: 12px 20px;
        font-size: 14px;
        font-weight: 700;
        font-family: inherit;
        color: #fff !important;
        background: var(--ja-teal, #0d9488);
        border: none;
        border-radius: 10px;
        cursor: pointer;
        text-align: center;
        line-height: 1.3;
        height: auto;
        min-height: 0;
        float: none !important;
    }
    .ja-fp-save:hover { background: var(--ja-teal-dark, #0f766e); }

    .ja-fp-history {
        display: block;
        width: 100%;
        padding: 18px 20px 22px;
    }
    .ja-fp-history-title {
        margin: 0 0 12px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--ja-text-muted, #64748b);
    }
    .ja-fp-empty {
        margin: 0;
        padding: 20px;
        text-align: center;
        font-size: 13px;
        color: #94a3b8;
        background: #f8fafc;
        border-radius: 10px;
        border: 1px dashed #e2e8f0;
    }
    .ja-fp-history-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: 100%;
    }
    .ja-fp-history-card {
        display: block;
        width: 100%;
        padding: 14px 16px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid var(--ja-teal, #0d9488);
        border-radius: 10px;
    }
    .ja-fp-history-card-head {
        display: block;
        width: 100%;
        margin-bottom: 8px;
        line-height: 1.4;
    }
    .ja-fp-history-card-head strong {
        display: inline;
        font-size: 13px;
        color: var(--ja-text, #0f172a);
        margin-right: 8px;
    }
    .ja-fp-history-card-head time {
        display: block;
        margin-top: 6px;
        font-size: 11px;
        color: #94a3b8;
    }
    @media (min-width: 480px) {
        .ja-fp-history-card-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .ja-fp-history-card-head time {
            display: inline;
            margin-top: 0;
            margin-left: auto;
        }
    }
    .ja-fp-history-sched {
        margin: 0 0 8px;
        padding: 6px 10px;
        font-size: 12px;
        font-weight: 600;
        color: var(--ja-teal-dark, #0f766e);
        background: var(--ja-teal-pale, #f0fdfa);
        border-radius: 6px;
    }
    .ja-fp-history-note {
        margin: 0 0 6px;
        font-size: 13px;
        color: #475569;
        line-height: 1.5;
        word-break: break-word;
    }
    .ja-fp-history-meta {
        margin: 0;
        font-size: 11px;
        color: #94a3b8;
    }
    .ja-fp-history-meta::before { content: "Logged by "; }

    #jaFollowupModal ul,
    #jaFollowupModal .ja-followup-panel ul {
        display: block !important;
        width: 100% !important;
        list-style: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    #jaFollowupModal ul li {
        display: block !important;
        width: 100% !important;
        float: none !important;
    }

    body.dark .ja-fp-summary,
    body.dark .ja-fp-schedule { background: #0f172a; border-color: #334155; }
    body.dark .ja-fp-chip { background: #1e293b; border-color: #475569; color: #cbd5e1; }
    body.dark .ja-fp-notes,
    body.dark .ja-fp-datetime { background: #0f172a; border-color: #475569; color: #f1f5f9; }
    body.dark .ja-fp-history-card { background: #0f172a; border-color: #334155; }
</style>
