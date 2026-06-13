<style>
    /* Veridian admin dashboard — scoped to .dash-board */
    :root {
        --dash-teal: #0d9488;
        --dash-teal-dark: #0f766e;
        --dash-teal-light: #2dd4bf;
        --dash-teal-pale: #f0fdfa;
        --dash-teal-border: #99f6e4;
        --dash-blue: #2563eb;
        --dash-text: #333c4e;
        --dash-muted: #64748b;
        --dash-surface: #ffffff;
        --dash-border: #e2e8f0;
        --dash-grad: linear-gradient(135deg, #2dd4bf 0%, #0d9488 55%, #0f766e 100%);
    }

    body .wrap-data.dash-wrap {
        background: transparent !important;
        box-shadow: none !important;
        padding: 0 !important;
    }

    .dash-board {
        box-sizing: border-box;
        color: var(--dash-text);
        font-size: 13px;
        line-height: 1.5;
        max-width: 1200px;
        margin: 0 auto;
        padding: 4px 8px 28px;
    }
    .dash-board *, .dash-board *::before, .dash-board *::after { box-sizing: border-box; }

    .dash-hero {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 22px 26px;
        margin-bottom: 20px;
        border-radius: 14px;
        background: var(--dash-grad);
        color: #fff;
        box-shadow: 0 12px 28px -10px rgba(13, 148, 136, 0.45);
    }
    .dash-hero h1 {
        margin: 0;
        padding: 0;
        font-size: 22px;
        font-weight: 700;
        line-height: 1.25;
        color: #fff !important;
        float: none !important;
        width: auto !important;
    }
    .dash-hero p {
        margin: 6px 0 0;
        font-size: 14px;
        color: rgba(255, 255, 255, 0.92);
        float: none !important;
    }
    .dash-hero-meta {
        text-align: right;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.88);
    }
    .dash-hero-meta strong {
        display: block;
        font-size: 13px;
        color: #fff;
        margin-bottom: 4px;
    }

    .dash-kpis {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }
    .dash-kpi {
        background: transparent;
        border: 1px solid var(--dash-border);
        border-radius: 12px;
        padding: 16px 18px;
        transition: box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .dash-kpi:hover {
        border-color: var(--dash-teal-border);
        box-shadow: 0 8px 20px -12px rgba(15, 23, 42, 0.15);
    }
    .dash-kpi--accent {
        border-color: var(--dash-teal-border);
        background: var(--dash-teal-pale);
    }
    .dash-kpi-label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--dash-muted);
        margin-bottom: 6px;
    }
    .dash-kpi-value {
        font-size: 28px;
        font-weight: 700;
        line-height: 1.1;
        color: var(--dash-text);
    }
    .dash-kpi--accent .dash-kpi-value { color: var(--dash-teal-dark); }
    .dash-kpi-hint {
        display: block;
        margin-top: 6px;
        font-size: 11px;
        color: var(--dash-muted);
    }

    .dash-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-bottom: 18px;
    }
    @media (max-width: 960px) {
        .dash-grid { grid-template-columns: 1fr; }
    }

    .dash-panel {
        background: transparent;
        border: 1px solid var(--dash-border);
        border-radius: 12px;
        overflow: hidden;
    }
    .dash-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 14px 18px;
        border-bottom: 1px solid var(--dash-border);
        background: #f8fafc;
    }
    .dash-panel-head h2 {
        margin: 0;
        padding: 0;
        font-size: 14px;
        font-weight: 700;
        color: var(--dash-text);
        float: none !important;
        width: auto !important;
    }
    .dash-panel-body { padding: 16px 18px 18px; }

    .dash-link {
        font-size: 12px;
        font-weight: 600;
        color: var(--dash-teal-dark) !important;
        text-decoration: none !important;
    }
    .dash-link:hover { text-decoration: underline !important; }

    .dash-pipeline { list-style: none; margin: 0; padding: 0; }
    .dash-pipeline li {
        margin-bottom: 12px;
        float: none !important;
        width: 100% !important;
    }
    .dash-pipeline li:last-child { margin-bottom: 0; }
    .dash-pipeline-top {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-bottom: 5px;
        font-size: 12px;
    }
    .dash-pipeline-top span:first-child { font-weight: 600; color: var(--dash-text); }
    .dash-pipeline-top span:last-child { color: var(--dash-muted); font-weight: 600; }
    .dash-pipeline-bar {
        height: 8px;
        border-radius: 999px;
        background: #f1f5f9;
        overflow: hidden;
    }
    .dash-pipeline-fill {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--dash-teal-light), var(--dash-teal));
        min-width: 4px;
        transition: width 0.4s ease;
    }
    .dash-pipeline-fill--pending { background: linear-gradient(90deg, #cbd5e1, #94a3b8); }
    .dash-pipeline-fill--shortlisted { background: linear-gradient(90deg, #2dd4bf, #0d9488); }
    .dash-pipeline-fill--selected { background: linear-gradient(90deg, #34d399, #059669); }
    .dash-pipeline-fill--rejected { background: linear-gradient(90deg, #fca5a5, #dc2626); }
    .dash-pipeline-fill--on_hold { background: linear-gradient(90deg, #fcd34d, #d97706); }

    .dash-jobs { list-style: none; margin: 0; padding: 0; }
    .dash-jobs li {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
        float: none !important;
        width: 100% !important;
    }
    .dash-jobs li:last-child { border-bottom: 0; padding-bottom: 0; }
    .dash-jobs-title {
        font-weight: 600;
        color: var(--dash-text);
        font-size: 13px;
        word-break: break-word;
    }
    .dash-jobs-dept {
        display: block;
        font-size: 11px;
        color: var(--dash-muted);
        margin-top: 2px;
    }
    .dash-jobs-count {
        flex-shrink: 0;
        font-size: 12px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        background: var(--dash-teal-pale);
        color: var(--dash-teal-dark);
        border: 1px solid var(--dash-teal-border);
    }

    .dash-table-wrap { overflow-x: auto; }
    .dash-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }
    .dash-table th,
    .dash-table td {
        padding: 10px 8px;
        text-align: left;
        vertical-align: top;
        font-size: 12px;
        border-bottom: 1px solid #f1f5f9;
        float: none !important;
    }
    .dash-table th {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--dash-muted);
        border-bottom: 1px solid var(--dash-border);
    }
    .dash-table tr:last-child td { border-bottom: 0; }
    .dash-table .dash-name { font-weight: 600; color: var(--dash-text); }
    .dash-table .dash-sub { font-size: 11px; color: var(--dash-muted); margin-top: 2px; }
    .dash-table a.dash-row-link {
        color: var(--dash-teal-dark) !important;
        font-weight: 600;
        text-decoration: none !important;
    }
    .dash-table a.dash-row-link:hover { text-decoration: underline !important; }

    .dash-fu-list { list-style: none; margin: 0; padding: 0; }
    .dash-fu-list li {
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
        float: none !important;
        width: 100% !important;
    }
    .dash-fu-list li:last-child { border-bottom: 0; padding-bottom: 0; }
    .dash-fu-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 6px;
        margin-bottom: 4px;
        font-size: 12px;
    }
    .dash-fu-head strong { color: var(--dash-text); }
    .dash-fu-meta { color: var(--dash-muted); font-size: 11px; }
    .dash-fu-note {
        margin: 0;
        font-size: 12px;
        color: var(--dash-muted);
        line-height: 1.45;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .dash-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 4px;
    }
    .dash-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        border: 1px solid var(--dash-border);
        background: var(--dash-surface);
        color: var(--dash-text) !important;
        transition: background 0.15s ease, border-color 0.15s ease;
    }
    .dash-action:hover {
        border-color: var(--dash-teal-border);
        background: var(--dash-teal-pale);
    }
    .dash-action--primary {
        background: var(--dash-teal);
        border-color: var(--dash-teal);
        color: #fff !important;
    }
    .dash-action--primary:hover {
        background: var(--dash-teal-dark);
        border-color: var(--dash-teal-dark);
    }
    .dash-action-ic {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        display: grid;
        place-items: center;
        font-size: 14px;
        background: rgba(13, 148, 136, 0.12);
        color: var(--dash-teal-dark);
    }
    .dash-action--primary .dash-action-ic {
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    .dash-empty {
        text-align: center;
        padding: 28px 16px;
        color: var(--dash-muted);
        font-size: 13px;
    }
    .dash-empty strong {
        display: block;
        color: var(--dash-text);
        margin-bottom: 6px;
    }

    .dash-board .ja-status {
        display: inline-block;
        font-size: 10px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 999px;
        line-height: 1.25;
        border: 1px solid transparent;
    }
    .dash-board .ja-status--pending { background: #f1f5f9; color: #475569; border-color: #e2e8f0; }
    .dash-board .ja-status--shortlisted { background: var(--dash-teal-pale); color: var(--dash-teal-dark); border-color: var(--dash-teal-border); }
    .dash-board .ja-status--selected { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
    .dash-board .ja-status--rejected { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    .dash-board .ja-status--on_hold { background: #fffbeb; color: #b45309; border-color: #fde68a; }

    body.dark .dash-kpi,
    body.dark .dash-panel { background: rgba(255, 255, 255, 0.08); border-color: rgba(255, 255, 255, 0.12); }
    body.dark .dash-panel-head { background: rgba(0, 0, 0, 0.2); }
    body.dark .dash-kpi-value,
    body.dark .dash-panel-head h2,
    body.dark .dash-jobs-title,
    body.dark .dash-table .dash-name { color: #f1f5f9; }
    body.dark .dash-table th,
    body.dark .dash-table td { border-color: rgba(255, 255, 255, 0.08); }
</style>
