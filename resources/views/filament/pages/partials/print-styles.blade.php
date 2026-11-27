<style>
    .simpeg-kop {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 12px 18px 14px;
        margin-bottom: 16px;
        border-bottom: 3px double #065f46;
        background: #ffffff;
        border-radius: 10px 10px 0 0;
    }
    .dark .simpeg-kop {
        background: #18181b;
        border-bottom-color: #10b981;
    }
    .simpeg-kop-logo {
        width: 68px;
        height: 68px;
        object-fit: contain;
        flex-shrink: 0;
    }
    .simpeg-kop-logo-rs {
        border-radius: 8px;
        background: #ffffff;
        padding: 2px;
    }
    .simpeg-kop-text {
        text-align: center;
        flex: 1;
        line-height: 1.3;
    }
    .simpeg-kop-pemda { font-size: 13px; font-weight: 700; letter-spacing: 0.05em; }
    .simpeg-kop-dinas { font-size: 14px; font-weight: 700; letter-spacing: 0.04em; }
    .simpeg-kop-rs { font-size: 17px; font-weight: 800; color: #065f46; letter-spacing: 0.03em; }
    .dark .simpeg-kop-rs { color: #34d399; }
    .simpeg-kop-addr { font-size: 11px; opacity: 0.8; }

    .simpeg-summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }
    .simpeg-stat-box {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-left: 4px solid #047857;
        border-radius: 10px;
        padding: 12px 16px;
    }
    .dark .simpeg-stat-box {
        background: #18181b;
        border-color: #3f3f46;
        border-left-color: #10b981;
    }
    .simpeg-stat-box.info { border-left-color: #0284c7; }
    .simpeg-stat-box.warning { border-left-color: #d97706; }
    .simpeg-stat-box.dark-box { border-left-color: #0f172a; }
    .simpeg-stat-label { font-size: 11px; font-weight: 600; text-transform: uppercase; opacity: 0.7; }
    .simpeg-stat-value { font-size: 26px; font-weight: 800; margin: 2px 0; }
    .simpeg-stat-sub { font-size: 11px; opacity: 0.75; }

    .simpeg-print-header {
        text-align: center;
        margin-bottom: 14px;
    }
    .simpeg-print-header h2 {
        font-size: 16px;
        font-weight: 700;
        text-transform: uppercase;
        margin: 0;
        letter-spacing: 0.02em;
    }
    .simpeg-print-header p {
        font-size: 12px;
        font-weight: 600;
        opacity: 0.75;
        margin: 4px 0 0;
    }
    .simpeg-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }
    .simpeg-controls {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .simpeg-input,
    .simpeg-select {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 7px 12px;
        font-size: 13px;
        background-color: #ffffff;
        color: #0f172a;
    }
    .simpeg-select {
        padding-right: 34px;
        background-repeat: no-repeat !important;
        background-position: right 10px center !important;
    }
    .dark .simpeg-input,
    .dark .simpeg-select {
        background-color: #18181b;
        border-color: #3f3f46;
        color: #f4f4f5;
    }
    .simpeg-pill {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        cursor: pointer;
        transition: background 0.15s;
    }
    .simpeg-pill.active {
        background: #047857;
        border-color: #047857;
        color: #ffffff;
    }
    .dark .simpeg-pill:not(.active) {
        background: #18181b;
        border-color: #3f3f46;
        color: #e4e4e7;
    }
    .simpeg-card {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        overflow-x: auto;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }
    .dark .simpeg-card {
        background: #18181b;
        border-color: #3f3f46;
    }
    .simpeg-group-header {
        background: #ecfdf5;
        border-bottom: 1px solid #cbd5e1;
        padding: 8px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .dark .simpeg-group-header {
        background: rgba(6, 78, 59, 0.35);
        border-color: #3f3f46;
    }
    .simpeg-group-title {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        color: #064e3b;
        margin: 0;
    }
    .dark .simpeg-group-title {
        color: #a7f3d0;
    }
    .simpeg-badge {
        font-size: 11px;
        font-weight: 700;
        background: #047857;
        color: #ffffff;
        padding: 2px 10px;
        border-radius: 9999px;
    }
    .simpeg-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
    }
    .simpeg-table th,
    .simpeg-table td {
        border: 1px solid #cbd5e1;
        padding: 6px 8px;
        vertical-align: middle;
    }
    .dark .simpeg-table th,
    .dark .simpeg-table td {
        border-color: #3f3f46;
    }
    .simpeg-table thead th {
        background: #f1f5f9;
        color: #1e293b;
        font-weight: 700;
        text-align: center;
    }
    .dark .simpeg-table thead th {
        background: #27272a;
        color: #f4f4f5;
    }
    .simpeg-table tbody tr:hover {
        background: rgba(16, 185, 129, 0.06);
    }
    .simpeg-center { text-align: center; }
    .simpeg-left { text-align: left; }
    .simpeg-bold { font-weight: 600; }
    .simpeg-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; }
    .simpeg-emerald { color: #065f46; font-weight: 700; }
    .dark .simpeg-emerald { color: #34d399; }
    .simpeg-muted { opacity: 0.7; font-size: 10px; }

    @media print {
        @page {
            size: landscape;
            margin: 10mm;
        }
        html,
        body,
        .fi-body,
        .fi-layout,
        .fi-main-ctn,
        .fi-main,
        .fi-page,
        .fi-page > section {
            display: block !important;
            position: static !important;
            overflow: visible !important;
            width: 100% !important;
            max-width: 100% !important;
            min-height: 0 !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
            opacity: 1 !important;
            transform: none !important;
            background: #ffffff !important;
            color: #000000 !important;
        }
        .fi-sidebar,
        .fi-main-sidebar,
        .fi-sidebar-close-overlay,
        .fi-topbar,
        .fi-header,
        .fi-breadcrumbs,
        .no-print {
            display: none !important;
        }
        .simpeg-kop {
            display: flex !important;
            background: #ffffff !important;
            border-bottom: 3px double #000000 !important;
            border-radius: 0 !important;
            padding: 4px 0 10px !important;
            margin-bottom: 12px !important;
        }
        .simpeg-kop-rs {
            color: #000000 !important;
        }
        .simpeg-card {
            display: block !important;
            background: #ffffff !important;
            color: #000000 !important;
            border: none !important;
            box-shadow: none !important;
            overflow: visible !important;
            border-radius: 0 !important;
        }
        .simpeg-table {
            width: 100% !important;
            font-size: 9.5px !important;
            border-collapse: collapse !important;
        }
        .simpeg-table thead {
            display: table-header-group !important;
        }
        .simpeg-table tr {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
        .simpeg-table th,
        .simpeg-table td {
            border: 1px solid #334155 !important;
            padding: 3px 5px !important;
            color: #000000 !important;
        }
        .simpeg-table thead th {
            background: #e2e8f0 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .simpeg-emerald {
            color: #000000 !important;
        }
    }
</style>
