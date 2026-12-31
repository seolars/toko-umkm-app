<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Dokumen TokoKita')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1f2937;
            margin: 0;
            padding: 18px 22px;
        }
        .header {
            width: 100%;
            border-bottom: 2px solid #059669;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header table { width: 100%; border-collapse: collapse; }
        .brand-box {
            display: inline-block;
            width: 32px;
            height: 32px;
            background: #059669;
            color: #ffffff;
            text-align: center;
            line-height: 32px;
            font-weight: bold;
            font-size: 16px;
            border-radius: 6px;
            vertical-align: middle;
        }
        .brand-name {
            display: inline-block;
            font-size: 18px;
            font-weight: bold;
            color: #111827;
            vertical-align: middle;
            margin-left: 6px;
        }
        .brand-name span { color: #059669; }
        .doc-meta { text-align: right; font-size: 9px; color: #4b5563; line-height: 1.5; }
        .doc-title { font-size: 14px; font-weight: bold; color: #111827; margin: 0 0 3px 0; }
        .doc-subtitle { font-size: 10px; color: #059669; font-weight: bold; margin: 0; }
        .kpi-table { width: 100%; border-collapse: separate; border-spacing: 6px; margin: 0 -6px 12px -6px; }
        .kpi-card {
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-left: 3px solid #059669;
            padding: 7px 9px;
            border-radius: 4px;
        }
        .kpi-label { font-size: 8px; text-transform: uppercase; color: #6b7280; margin-bottom: 2px; }
        .kpi-value { font-size: 11px; font-weight: bold; color: #111827; }
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.data-table th {
            background: #059669;
            color: #ffffff;
            text-align: left;
            padding: 6px 7px;
            font-size: 9px;
            border: 1px solid #047857;
        }
        table.data-table td {
            padding: 5px 7px;
            border: 1px solid #e5e7eb;
            font-size: 9px;
            vertical-align: top;
        }
        table.data-table tr:nth-child(even) td { background: #f9fafb; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #111827;
            margin: 12px 0 6px 0;
            border-bottom: 1px solid #d1d5db;
            padding-bottom: 3px;
        }
        .footer {
            position: fixed;
            bottom: 8px;
            left: 22px;
            right: 22px;
            border-top: 1px solid #e5e7eb;
            padding-top: 5px;
            font-size: 8px;
            color: #6b7280;
        }
        .footer table { width: 100%; border-collapse: collapse; }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            background: #d1fae5;
            color: #065f46;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td style="width: 45%;">
                    <span class="brand-box">T</span>
                    <span class="brand-name">Toko<span>Kita</span></span>
                    <div style="font-size: 8px; color: #6b7280; margin-top: 4px;">
                        Platform E-Commerce UMKM Indonesia
                    </div>
                </td>
                <td class="doc-meta" style="width: 55%;">
                    <p class="doc-title">@yield('doc_title')</p>
                    <p class="doc-subtitle">@yield('doc_subtitle')</p>
                    <div>Dicetak pada: {{ now()->format('d M Y H:i') }} WIB</div>
                </td>
            </tr>
        </table>
    </div>

    @yield('content')

    <div class="footer">
        <table>
            <tr>
                <td>Dokumen resmi dicetak oleh sistem <strong>TokoKita</strong></td>
                <td class="text-right">@yield('footer_right', 'Confidential')</td>
            </tr>
        </table>
    </div>
</body>
</html>
