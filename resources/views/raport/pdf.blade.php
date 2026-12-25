@php
    $isPdf = $isPdf ?? false;
    $autoPrint = $autoPrint ?? false;

    $topDecorSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 794 140" width="794" height="140">
        <!-- Left Clouds -->
        <g fill="#F8FCFF" opacity="0.96">
            <circle cx="0" cy="40" r="56"/>
            <circle cx="50" cy="24" r="42"/>
            <circle cx="48" cy="64" r="30"/>
            <circle cx="80" cy="54" r="18"/>
            <circle cx="14" cy="76" r="24"/>
        </g>
        <!-- Right Clouds -->
        <g fill="#F8FCFF" opacity="0.96">
            <circle cx="794" cy="26" r="58"/>
            <circle cx="732" cy="14" r="38"/>
            <circle cx="718" cy="44" r="24"/>
            <circle cx="754" cy="58" r="22"/>
            <circle cx="790" cy="72" r="20"/>
        </g>
        <!-- Left Sparkle & Dots -->
        <path d="M138 30 L141 40 L151 43 L141 46 L138 56 L135 46 L125 43 L135 40 Z" fill="#ECC366"/>
        <circle cx="118" cy="62" r="2.2" fill="#ECC366"/>
        <circle cx="140" cy="76" r="2.8" fill="#ECC366"/>
        <circle cx="164" cy="60" r="2.2" fill="#ECC366"/>
        <!-- Right Sparkle & Dot -->
        <path d="M666 54 L669 63 L678 66 L669 69 L666 78 L663 69 L654 66 L663 63 Z" fill="#ECC366"/>
        <circle cx="639" cy="84" r="2.2" fill="#ECC366"/>
    </svg>';
    $topDecorUri = 'data:image/svg+xml;base64,' . base64_encode($topDecorSvg);

    $bottomWavesSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 794 96" width="794" height="96" preserveAspectRatio="none">
        <!-- Wave 1 (lightest) -->
        <path d="M0 32 C120 12, 220 48, 340 28 C460 8, 560 44, 680 22 C730 14, 765 16, 794 20 L794 96 L0 96 Z" fill="#A6D2EE"/>
        <!-- Wave 2 (medium) -->
        <path d="M0 46 C150 28, 280 62, 430 40 C560 22, 680 50, 794 38 L794 96 L0 96 Z" fill="#77B1D7"/>
        <!-- Wave 3 (darkest footer bar) -->
        <path d="M0 58 C180 78, 350 48, 540 66 C650 76, 730 62, 794 56 L794 96 L0 96 Z" fill="#5294BE"/>
    </svg>';
    $bottomWavesUri = 'data:image/svg+xml;base64,' . base64_encode($bottomWavesSvg);

    $paragraphs = $raport->catatan_paragraphs;
    if (empty($paragraphs)) {
        $paragraphs = ['—'];
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Raport 3 Bulan - {{ $raport->display_nama_santri }} (Periode {{ $raport->periode_ke }})</title>
    @unless($isPdf)
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @endunless
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            background-color: {{ $isPdf ? '#C6E7FD' : '#E2E8F0' }};
            font-family: {!! $isPdf ? "'DejaVu Sans', sans-serif" : "'Poppins', 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif" !!};
            color: #25323D;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        table, td, th, div, p, h1, span, a, button {
            font-family: {!! $isPdf ? "'DejaVu Sans', sans-serif" : "'Poppins', 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif" !!};
        }

        .page {
            position: relative;
            width: 210mm;
            height: 297mm;
            background-color: #C6E7FD;
            overflow: hidden;
            margin: {{ $isPdf ? '0' : '16px auto' }};
            @unless($isPdf)
                box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
            @endunless
        }

        .top-decor {
            position: absolute;
            top: 0;
            left: 0;
            width: 210mm;
            height: 37mm;
            z-index: 1;
        }

        .bottom-waves {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 210mm;
            height: 22mm;
            z-index: 1;
        }

        .footer-url {
            position: absolute;
            bottom: 3.8mm;
            left: 0;
            width: 210mm;
            text-align: center;
            color: #FFFFFF;
            font-size: 7.8pt;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            z-index: 3;
        }

        .content {
            position: relative;
            z-index: 2;
            padding: 9mm 16mm 0 16mm;
        }

        /* Brand Header */
        .brand-table {
            margin: 0 auto;
            border-collapse: collapse;
        }
        .brand-logo {
            width: 14.5mm;
            height: 14.5mm;
            display: block;
        }
        .brand-text-cell {
            padding-left: 3.5mm;
            vertical-align: middle;
            text-align: left;
        }
        .brand-title {
            font-size: 16.5pt;
            font-weight: 700;
            color: #0B598A;
            line-height: 1.1;
            margin: 0;
        }
        .brand-subtitle {
            font-size: 6.4pt;
            font-weight: 500;
            color: #546E7F;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 1.2mm;
        }

        /* Main Title */
        .main-title {
            text-align: center;
            font-size: 25.5pt;
            font-weight: 800;
            color: #0B598A;
            margin: 5.5mm 0 3mm 0;
            line-height: 1.12;
            letter-spacing: -0.3px;
        }

        .badge-wrap {
            text-align: center;
            margin-bottom: 7.5mm;
        }
        .badge-pill {
            display: inline-block;
            background-color: #C89F4E;
            color: #FFFFFF;
            font-size: 7.8pt;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 1.8mm 7mm;
            border-radius: 20px;
        }

        /* Info Pills */
        .info-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 3.4mm;
        }
        .info-pill {
            background-color: #FFFFFF;
            border-radius: 10px;
            padding: 3.1mm 4.8mm;
            font-size: 9.8pt;
            line-height: 1.3;
            color: #25323D;
        }
        .info-label {
            color: #C89F4E;
            font-weight: 700;
        }
        .info-value {
            color: #25323D;
            font-weight: 400;
        }
        .capaian-pill {
            background-color: #FFFFFF;
            border-radius: 10px;
            padding: 3.2mm 4.8mm;
            font-size: 9.8pt;
            line-height: 1.35;
            margin-bottom: 4.5mm;
        }
        .capaian-keyword {
            font-weight: 400;
            color: #25323D;
        }

        /* Score Table */
        .score-header {
            width: 100%;
            border-collapse: collapse;
            background-color: #C89F4E;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 2.2mm;
        }
        .score-header td {
            color: #FFFFFF;
            font-size: 9pt;
            font-weight: 700;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            text-align: center;
            padding: 3.3mm 4mm;
        }
        .score-header .col-aspek {
            width: 56%;
            border-right: 1px solid rgba(255, 255, 255, 0.75);
        }
        .score-header .col-nilai {
            width: 44%;
        }

        .score-body-wrap {
            background-color: #FFFFFF;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 6.5mm;
        }
        .score-body {
            width: 100%;
            border-collapse: collapse;
        }
        .score-body tr td {
            padding: 4.4mm 5mm;
            text-align: center;
            vertical-align: middle;
            border-bottom: 1px solid #E8EFF4;
        }
        .score-body tr:last-child td {
            border-bottom: none;
        }
        .score-aspek {
            width: 56%;
            font-size: 10.6pt;
            color: #22303C;
            font-weight: 400;
            border-right: 1px solid #F1F5F9;
        }
        .score-nilai-cell {
            width: 44%;
        }
        .score-num {
            font-size: 16.5pt;
            font-weight: 800;
            color: #0B598A;
            margin-right: 2.5mm;
        }
        .score-grade {
            font-size: 12.5pt;
            font-weight: 700;
            color: #C89F4E;
        }

        /* Two Column Cards */
        .bottom-cards {
            width: 100%;
            border-collapse: collapse;
        }
        .card-left-col {
            width: 36%;
            vertical-align: top;
        }
        .card-gap-col {
            width: 3.2%;
        }
        .card-right-col {
            width: 60.8%;
            vertical-align: top;
        }
        .card-header-bar {
            background-color: #C89F4E;
            color: #FFFFFF;
            font-size: 8.6pt;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            text-align: center;
            padding: 3.2mm 4mm;
            border-radius: 10px;
            margin-bottom: 2.4mm;
        }
        .card-white-body {
            background-color: #FFFFFF;
            border-radius: 12px;
            padding: 4.5mm 5.5mm;
            height: 44mm;
            overflow: hidden;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        /* Grade Legend */
        .legend-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0.5mm;
        }
        .legend-table td {
            padding: 2.3mm 0;
            vertical-align: middle;
        }
        .legend-letter {
            width: 11mm;
            font-size: 15.5pt;
            font-weight: 800;
            color: #C89F4E;
            text-align: center;
        }
        .legend-range {
            font-size: 9.8pt;
            color: #25323D;
            padding-left: 3mm;
        }

        /* Notes */
        .note-paragraph {
            font-size: 9.2pt;
            line-height: 1.42;
            color: #25323D;
            margin: 0 0 2.6mm 0;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .note-paragraph:last-child {
            margin-bottom: 0;
        }

        /* Signatures */
        .signature-section {
            position: relative;
            width: 100%;
            margin-top: 10mm;
            z-index: 2;
        }
        .sig-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sig-col {
            width: 39%;
            text-align: center;
            vertical-align: bottom;
        }
        .sig-spacer {
            width: 22%;
        }
        .sig-date {
            font-size: 9pt;
            color: #364756;
            margin-bottom: 1.2mm;
        }
        .sig-role {
            font-size: 9.6pt;
            font-weight: 600;
            color: #1F2D3A;
        }
        .sig-space {
            height: 16mm;
        }
        .sig-line {
            border-top: 1.2px solid #0B598A;
            margin-bottom: 2mm;
        }
        .sig-name {
            font-size: 9.5pt;
            font-weight: 700;
            color: #0B598A;
        }

        @unless($isPdf)
        .toolbar {
            max-width: 210mm;
            margin: 14px auto 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 14px;
            background: #FFFFFF;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
        }
        .toolbar-btn {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 12.5px;
            cursor: pointer;
            border: none;
        }
        .btn-back {
            background: #F1F5F9;
            color: #334155;
        }
        .btn-print {
            background: #0B598A;
            color: #FFFFFF;
            margin-left: 8px;
        }
        .btn-pdf {
            background: #C89F4E;
            color: #FFFFFF;
            margin-left: 8px;
        }
        @media print {
            html, body {
                background: #C6E7FD !important;
            }
            .toolbar {
                display: none !important;
            }
            .page {
                margin: 0 !important;
                box-shadow: none !important;
                page-break-after: avoid;
            }
        }
        @endunless
    </style>
</head>
<body>

    @unless($isPdf)
    <div class="toolbar">
        <div>
            <strong>Preview Raport 3 Bulan</strong> &mdash; {{ $raport->display_nama_santri }} (Periode {{ $raport->periode_ke }})
        </div>
        <div>
            @auth
                <a href="{{ route('kelas.show', $raport->kelas_id) }}" class="toolbar-btn btn-back">&larr; Kembali ke Kelas</a>
            @endauth
            <button type="button" onclick="window.print()" class="toolbar-btn btn-print">Cetak / Simpan PDF</button>
            <a href="{{ route('raport.pdf.public', $raport->id) }}" class="toolbar-btn btn-pdf">Download PDF</a>
        </div>
    </div>
    @endunless

    <div class="page">
        <!-- Top Clouds & Stars Decoration -->
        <img src="{{ $topDecorUri }}" class="top-decor" alt="">

        <!-- Main Content -->
        <div class="content">
            <!-- Brand Header -->
            <table class="brand-table">
                <tr>
                    <td style="vertical-align: middle;">
                        @if(!empty($logoBase64))
                            <img src="{{ $logoBase64 }}" class="brand-logo" alt="Logo Tahsin Dari Rumah">
                        @endif
                    </td>
                    <td class="brand-text-cell">
                        <div class="brand-title">Tahsin Dari Rumah</div>
                        <div class="brand-subtitle">LES PRIVAT TAHSIN &amp; TAHFIDZ AL-QUR'AN</div>
                    </td>
                </tr>
            </table>

            <!-- Title & Subtitle Badge -->
            <h1 class="main-title">Raport Perkembangan Belajar</h1>
            <div class="badge-wrap">
                <span class="badge-pill">RAPORT 3 BULAN</span>
            </div>

            <!-- Info Row 1 -->
            <table class="info-grid">
                <tr>
                    <td style="width: 48.2%;">
                        <div class="info-pill">
                            <span class="info-label">Nama :</span>
                            <span class="info-value">&nbsp;{{ $raport->display_nama_santri }}</span>
                        </div>
                    </td>
                    <td style="width: 3.6%;"></td>
                    <td style="width: 48.2%;">
                        <div class="info-pill">
                            <span class="info-label">Program/Metode :</span>
                            <span class="info-value">&nbsp;{{ $raport->program_metode }}</span>
                        </div>
                    </td>
                </tr>
            </table>

            <!-- Info Row 2 -->
            <table class="info-grid">
                <tr>
                    <td style="width: 48.2%;">
                        <div class="info-pill">
                            <span class="info-label">Pengajar :</span>
                            <span class="info-value">&nbsp;{{ $raport->display_nama_pengajar }}</span>
                        </div>
                    </td>
                    <td style="width: 3.6%;"></td>
                    <td style="width: 48.2%;">
                        <div class="info-pill">
                            <span class="info-label">Periode :</span>
                            <span class="info-value">&nbsp;{{ $raport->periode_label }}</span>
                        </div>
                    </td>
                </tr>
            </table>

            <!-- Info Row 3 (Capaian) -->
            <div class="capaian-pill">
                <span class="info-label">Capaian :</span>
                @if($raport->capaian_awal || $raport->capaian_akhir)
                    <span class="capaian-keyword">&nbsp;dari</span>
                    <span class="info-value">&nbsp;{{ $raport->capaian_awal ?: '-' }}</span>
                    <span class="capaian-keyword">&nbsp;&nbsp;sampai&nbsp;&nbsp;</span>
                    <span class="info-value">{{ $raport->capaian_akhir ?: '-' }}</span>
                @else
                    <span class="info-value">&nbsp;-</span>
                @endif
            </div>

            <!-- Scores Header -->
            <table class="score-header">
                <tr>
                    <td class="col-aspek">ASPEK</td>
                    <td class="col-nilai">NILAI</td>
                </tr>
            </table>

            <!-- Scores Body -->
            <div class="score-body-wrap">
                <table class="score-body">
                    <tr>
                        <td class="score-aspek">Makharijul Huruf &amp; Tajwid</td>
                        <td class="score-nilai-cell">
                            <span class="score-num">{{ $raport->nilai_makharijul_huruf }}</span>
                            <span class="score-grade">{{ $raport->predikat_makharijul_huruf }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="score-aspek">Adab</td>
                        <td class="score-nilai-cell">
                            <span class="score-num">{{ $raport->nilai_adab }}</span>
                            <span class="score-grade">{{ $raport->predikat_adab }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="score-aspek">Kelancaran</td>
                        <td class="score-nilai-cell">
                            <span class="score-num">{{ $raport->nilai_kelancaran }}</span>
                            <span class="score-grade">{{ $raport->predikat_kelancaran }}</span>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Bottom Two-Column Cards -->
            <table class="bottom-cards">
                <tr>
                    <td class="card-left-col">
                        <div class="card-header-bar">KETERANGAN NILAI</div>
                        <div class="card-white-body">
                            <table class="legend-table">
                                <tr>
                                    <td class="legend-letter">A</td>
                                    <td class="legend-range">85 &ndash; 100</td>
                                </tr>
                                <tr>
                                    <td class="legend-letter">B</td>
                                    <td class="legend-range">70 &ndash; 84</td>
                                </tr>
                                <tr>
                                    <td class="legend-letter">C</td>
                                    <td class="legend-range">di bawah 70</td>
                                </tr>
                            </table>
                        </div>
                    </td>
                    <td class="card-gap-col"></td>
                    <td class="card-right-col">
                        <div class="card-header-bar">CATATAN PENGAJAR</div>
                        <div class="card-white-body">
                            @foreach($paragraphs as $paragraph)
                                <p class="note-paragraph">{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </td>
                </tr>
            </table>

            <!-- Signatures Section -->
            <div class="signature-section">
                <table class="sig-table">
                    <tr>
                        <td class="sig-col">
                            <div class="sig-date">&nbsp;</div>
                            <div class="sig-role">Pengajar</div>
                            <div class="sig-space"></div>
                            <div class="sig-line"></div>
                            <div class="sig-name">{{ $raport->display_nama_pengajar }}</div>
                        </td>
                        <td class="sig-spacer"></td>
                        <td class="sig-col">
                            <div class="sig-date">{{ $raport->kota }}, {{ $raport->tanggal_raport_formatted }}</div>
                            <div class="sig-role">{{ $raport->jabatan_pengasuh }}</div>
                            <div class="sig-space"></div>
                            <div class="sig-line"></div>
                            <div class="sig-name">{{ $raport->nama_pengasuh }}</div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Bottom Waves Decoration -->
        <img src="{{ $bottomWavesUri }}" class="bottom-waves" alt="">
        <div class="footer-url">TAHSINDARIRUMAH.ID</div>
    </div>

    @if($autoPrint && !$isPdf)
        <script>
            window.addEventListener('load', function () {
                setTimeout(function () { window.print(); }, 400);
            });
        </script>
    @endif
</body>
</html>
