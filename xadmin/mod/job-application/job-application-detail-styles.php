<style>
    /* Application detail content (page + view modal) */
    .ja-view {
        box-sizing: border-box;
        color: var(--ja-text, #1e293b);
        font-size: 13px;
        line-height: 1.5;
        width: 100%;
        max-width: 100%;
    }
    .ja-view--page { padding: 4px 6px 24px; }
    .ja-view--modal { padding: 0; }
    .ja-view *, .ja-view *::before, .ja-view *::after { box-sizing: border-box; }
    .ja-na { color: #94a3b8; }

    /* Modal: compact summary (header has name) */
    .ja-dv-summary {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
        padding: 16px 20px;
        background: var(--ja-teal-pale, #f0fdfa);
        border-bottom: 1px solid var(--ja-teal-border, #99f6e4);
    }
    @media (min-width: 520px) {
        .ja-dv-summary { grid-template-columns: 1fr auto; align-items: start; }
        .ja-dv-summary-status { text-align: right; }
    }
    .ja-dv-kicker {
        display: block;
        margin-bottom: 4px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--ja-text-muted, #64748b);
    }
    .ja-dv-job {
        margin: 0;
        font-size: 14px;
        font-weight: 600;
        color: var(--ja-text, #1e293b);
        line-height: 1.45;
        word-break: break-word;
    }
    .ja-dv-meta {
        margin-top: 10px;
        line-height: 1.6;
    }
    .ja-dv-actions {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid var(--ja-teal-border, #99f6e4);
    }
    .ja-dv-actions .ja-m-quick { margin-right: 8px; }

    /* Full-page header */
    .ja-m-head {
        display: block;
        width: 100%;
        padding: 0 0 16px;
        margin: 0 0 16px;
        border-bottom: 1px solid #e2e8f0;
    }
    .ja-m-head-main {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        width: 100%;
    }
    .ja-m-avatar {
        flex-shrink: 0;
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--ja-header-grad, linear-gradient(135deg, #2dd4bf, #0d9488));
        color: #fff;
        font-weight: 700;
        font-size: 18px;
    }
    .ja-m-head-text { flex: 1; min-width: 0; }
    .ja-m-name {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
    }
    .ja-m-job {
        margin: 4px 0 0;
        font-size: 13px;
        color: var(--ja-text-muted, #64748b);
        line-height: 1.45;
    }
    .ja-m-job strong { color: #334155; font-weight: 600; }
    .ja-m-meta { margin-top: 10px; line-height: 1.6; }
    .ja-tag {
        display: inline-block;
        margin: 0 6px 6px 0;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 6px;
        background: var(--ja-teal-pale, #f0fdfa);
        color: var(--ja-teal-dark, #0f766e);
        border: 1px solid var(--ja-teal-border, #99f6e4);
        vertical-align: top;
    }
    .ja-tag--muted { background: #f1f5f9; color: #475569; border-color: #e2e8f0; }
    .ja-tag--ok { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
    .ja-tag--warn { background: #fffbeb; color: #b45309; border-color: #fde68a; }
    .ja-m-head-actions { margin-top: 12px; display: block; width: 100%; }

    .ja-m-quick {
        display: inline-block;
        padding: 7px 14px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 8px;
        background: var(--ja-teal, #0d9488);
        color: #fff !important;
        text-decoration: none !important;
    }
    .ja-m-quick:hover { background: var(--ja-teal-dark, #0f766e); }
    .ja-m-quick--ghost {
        background: #fff;
        color: var(--ja-text, #334155) !important;
        border: 1px solid #cbd5e1;
    }

    .ja-view--modal .ja-dv-panel {
        padding: 16px 20px 20px;
    }

    /* Resume */
    .ja-m-resume {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        margin: 0 0 18px;
        padding: 12px 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }
    .ja-m-resume.is-missing { background: #fef2f2; border-color: #fecaca; }
    .ja-m-resume-icon {
        flex-shrink: 0;
        width: 48px;
        height: 44px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--ja-teal, #0d9488);
        color: #fff;
        font-size: 10px;
        font-weight: 800;
    }
    .ja-m-resume.is-missing .ja-m-resume-icon { background: #dc2626; }
    .ja-m-resume-info { flex: 1; min-width: 0; }
    .ja-m-resume-label {
        display: block;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: var(--ja-text-muted, #64748b);
    }
    .ja-m-resume-file {
        display: block;
        font-weight: 600;
        color: #0f172a;
        word-break: break-word;
        margin-top: 2px;
    }
    .ja-m-resume-meta { display: block; font-size: 11px; color: #94a3b8; margin-top: 2px; }
    .ja-m-resume-btns { flex-shrink: 0; display: flex; gap: 8px; flex-wrap: wrap; }
    .ja-m-btn {
        display: inline-block;
        padding: 7px 12px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 7px;
        background: var(--ja-teal, #0d9488);
        color: #fff !important;
        text-decoration: none !important;
    }
    .ja-m-btn:hover { background: var(--ja-teal-dark, #0f766e); }
    .ja-m-btn--outline {
        background: #fff;
        color: var(--ja-text, #334155) !important;
        border: 1px solid #cbd5e1;
    }

    /* Sections */
    .ja-m-stack,
    .ja-m-columns,
    .ja-m-col,
    .ja-m-block {
        display: block;
        width: 100%;
        max-width: 100%;
        float: none;
        clear: both;
    }
    .ja-m-columns {
        display: table;
        width: 100%;
        table-layout: fixed;
        border-collapse: separate;
        border-spacing: 24px 0;
    }
    .ja-m-col { display: table-cell; width: 50%; vertical-align: top; }
    .ja-view--modal .ja-m-columns { display: block; }
    .ja-view--modal .ja-m-col { display: block; width: 100%; }
    .ja-m-block { margin-bottom: 18px; }
    .ja-m-section-title {
        margin: 0 0 8px;
        padding: 0 0 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: var(--ja-text-muted, #64748b);
        border-bottom: 1px solid #e2e8f0;
    }
    .ja-data-table {
        width: 100% !important;
        max-width: 100% !important;
        border-collapse: collapse;
        table-layout: fixed;
        margin: 0;
    }
    .ja-data-table .ja-th,
    .ja-data-table .ja-td {
        display: table-cell !important;
        padding: 8px 0;
        font-size: 13px;
        line-height: 1.45;
        text-align: left;
        vertical-align: top;
        word-break: break-word;
        white-space: normal !important;
        float: none !important;
    }
    .ja-data-table .ja-th {
        width: 38%;
        padding-right: 14px;
        font-size: 12px;
        font-weight: 600;
        color: var(--ja-text-muted, #64748b);
    }
    .ja-data-table .ja-td { color: var(--ja-text, #1e293b); font-weight: 500; }
    .ja-data-table .ja-td a {
        color: var(--ja-teal-dark, #0f766e);
        text-decoration: none;
        word-break: break-word;
    }
    .ja-data-table .ja-td a:hover { text-decoration: underline; }
    .ja-data-table tr + tr .ja-th,
    .ja-data-table tr + tr .ja-td { border-top: 1px solid #f1f5f9; }
    .ja-mono { font-size: 11px; color: var(--ja-text-muted, #64748b); line-height: 1.4; }

    .ja-m-system {
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px solid #e2e8f0;
    }
    .ja-m-system summary {
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        color: var(--ja-teal-dark, #0f766e);
        padding: 6px 0 10px;
        list-style: none;
    }
    .ja-m-system summary::-webkit-details-marker { display: none; }
    .ja-m-system .ja-m-block { margin-top: 4px; }
    .ja-m-system .ja-m-section-title { display: none; }

    #jaApplicationDetailModal .ja-view--modal h3,
    #jaApplicationDetailModal .ja-view--modal p {
        float: none !important;
        width: auto !important;
        margin-bottom: 0;
    }

    body.dark .ja-dv-summary { background: #0f172a; border-color: #334155; }
    body.dark .ja-m-name, body.dark .ja-m-resume-file, body.dark .ja-data-table .ja-td { color: #f1f5f9; }
</style>
