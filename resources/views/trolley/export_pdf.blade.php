<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Export Trolley PDF</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 40px 30px 60px 30px; 
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #000;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            border: none;
            padding: 0;
            vertical-align: bottom;
        }
        .title-top {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .station-sub {
            font-size: 10px;
            font-weight: bold;
            margin-top: 8px;
            margin-bottom: 15px;
        }
        
        .station-trolley-row {
            border-bottom: 1.5px solid #000;
            padding-bottom: 4px; 
            vertical-align: bottom !important;
        }
        .barcode-cell {
            width: 65%; 
            text-align: left;
        }
        .trolley-number {
            font-size: 20px;
            font-weight: bold;
            text-align: right;
            white-space: nowrap; 
            word-spacing: 15px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 6px 4px;
            text-align: center;
            vertical-align: middle;
        }
        .data-table th {
            font-weight: bold;
        }
        .text-left {
            text-align: left !important;
            padding-left: 8px !important;
        }
        .logo-container {
            text-align: right;
            vertical-align: bottom; 
            padding-bottom: 15px;  
        }
        .logo-img {
            height: 70px; 
            width: auto;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>

    <script type="text/php">
        if (isset($pdf)) {
            $text = "Page {PAGE_NUM}";
            $size = 10;
            $font = $fontMetrics->get_font("Arial", "normal");
            $width = $fontMetrics->get_text_width($text, $font, $size);
            
            $x = ($pdf->get_width() - $width) / 2;
            $y = $pdf->get_height() - 40; 
            
            $color = array(0.5, 0.5, 0.5); 
            $word_space = 0.0;
            $char_space = 0.0;
            $angle = 0.0;
            
            $pdf->page_text($x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle);
        }
    </script>

    @foreach ($dataTrolley as $namaTrolley => $items)

        @php
            // 1. Ambil nama station asli terlebih dahulu
            $rawStation = trim(strtoupper($items->first()->adjust_working_station ?? $station));
            
            // 2. Terapkan Kamus Singkatan UNTUK JUDUL STATION DI PDF
            $stationMap = [
                'DASHBOARD SUB-ASSEMBLY LINE 01' => 'DASH SUB-ASSY 01',
                'DASHBOARD SUB-ASSEMBLY LINE 02' => 'DASH SUB-ASSY 02',
                'DOOR SUB-ASSEMBLY LINE 01'      => 'DOOR SUB-ASSY 01',
                'DOOR SUB-ASSEMBLY LINE 02'      => 'DOOR SUB-ASSY 02',
                'DOOR SUB-ASSEMBLY LINE 03'      => 'DOOR SUB-ASSY 03',
                'ENGINE SUB-ASSEMBLY LINE 01'    => 'SA ENGINE 01',
                'ENGINE SUB-ASSEMBLY LINE 02'    => 'SA ENGINE 02',
                'FOUR-WHEELED TRENCHES'          => 'FOUR WHEELED TRENCHES',
                'FRONT BUMPER SUB-ASSEMBLY LINE 01'   => 'SA FR BUMPER 01',
                'FRONT SUSPENSION SUB-ASSEMBLY LINE 01' => 'SA FR SUS 01',
                'FRONT-END MODULE SUB-ASSEMBLY LINE 01' => 'SA FR END 01',
                'REAR BUMPER SUB-ASSEMBLY LINE 01'    => 'SA RR BUMPER 01',
                'REAR SUSPENSION SUB-ASSEMBLY LINE 01'  => 'SA FR SUS 02', 
            ];

            // Ini yang akan dicetak sebagai JUDUL di atas kertas (Misal: "FINISHING")
            $shortStation = $stationMap[$rawStation] ?? $rawStation;
            
            // 3. Kamus Singkatan KHUSUS NOMOR TROLLEY
            $singkatanTrolley = [
                'FINISHING'  => 'FIN',
                'FRONT AXLE' => 'FA',
                'PANORAMA'   => 'PAN',
                'RADIATOR'   => 'RAD',
                'REAR AXLE'  => 'RA'
            ];

            // Ini yang akan dicetak sebagai teks nomor di sebelah kanan kertas
            $displayTrolleyName = strtoupper($namaTrolley);
            
            // Cek apakah nama trolley diawali dengan nama station yang panjang
            foreach ($singkatanTrolley as $panjang => $pendek) {
                if (str_starts_with($displayTrolleyName, $panjang)) {
                    // Ubah "FINISHING-BT1" menjadi "FIN-BT1", dsb
                    $displayTrolleyName = substr_replace($displayTrolleyName, $pendek, 0, strlen($panjang));
                    break;
                }
            }

            // 4. BUAT ISI BARCODE (Gabungan Judul Station + Teks Trolley Singkat)
            $barcodeGabungan = $shortStation . $displayTrolleyName;
            
            // Hapus spasi agar garis barcode lebih rapi
            $barcodeText = str_replace(' ', '', $barcodeGabungan);
            
            // 5. Hitung jumlah header dinamis untuk colspan
            $countHeaders = count($dynamicHeaders);
        @endphp
        
        <table class="header-table">
            <tr>
                <td style="width: 75%; vertical-align: top;">
                    <div class="title-top">PART LIST ON TROLLEY</div>
                    <div class="station-sub">{{ $shortStation }}</div>
                </td>
                <td class="logo-container" style="width: 25%;">
                    <img src="{{ public_path('images/logo_export.png') }}" class="logo-img" alt="Logo">
                </td>
            </tr>
        </table>

        <table class="header-table">
            <tr>
                <td style="width: 75%;" class="station-trolley-row">
                    <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($barcodeText, 'C128', 1, 35) }}" alt="barcode" style="max-width: 100%; height: 35px; margin-bottom: 5px;">
                </td>
                {{-- Di sini perubahannya: memanggil $displayTrolleyName, bukan $namaTrolley --}}
                <td style="width: 25%;" class="station-trolley-row trolley-number">
                    {{ $displayTrolleyName }}
                </td>
            </tr>
        </table>

        <table class="data-table">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 15%;">PART NUMBER</th>
                    <th rowspan="2" style="width: 25%;">PART NAME</th>
                    <th rowspan="2" style="width: 8%;">RACK</th>
                    <th rowspan="2" style="width: 14%;">TYPE</th>
                    <th rowspan="2" style="width: 8%;">BOX QTY</th>
                    
                    {{-- COLSPAN SESUAI JUMLAH MODEL YANG ADA --}}
                    @if($countHeaders > 0)
                        <th colspan="{{ $countHeaders }}">Part Usage / Unit</th>
                    @else
                        <th rowspan="2">Model Belum Diatur</th>
                    @endif
                </tr>
                
                {{-- LOOPING NAMA MODEL (HEADER DINAMIS) --}}
                @if($countHeaders > 0)
                    <tr>
                        @foreach($dynamicHeaders as $header)
                            @php
                                // Trik agar teks yang ada di dalam kurung otomatis turun ke bawah (Enter)
                                $namaHeader = str_replace([' (', '('], ['<br>(', '<br>('], $header->variant_name);
                            @endphp
                            
                            {{-- Lebar dibagi rata --}}
                            <th style="width: {{ 30 / $countHeaders }}%;">{!! $namaHeader !!}</th>
                        @endforeach
                    </tr>
                @endif
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $item->part_number }}</td>
                        <td class="text-left">{{ $item->part_name }}</td>
                        <td>{{ $item->rack ?: '-' }}</td>
                        <td>{{ $item->packaging_type }}</td>
                        <td>{{ $item->box_qty }}</td>
                        
                        {{-- LOOPING DATA KAPASITAS DARI JSON --}}
                        @if($countHeaders > 0)
                            @foreach($dynamicHeaders as $header)
                                @php
                                    $val = $item->getUsageForVariant($header->variant_name);
                                    $displayVal = ($val != '0' && $val != '-' && !empty($val)) ? $val : '';
                                @endphp
                                <td>{{ $displayVal }}</td>
                            @endforeach
                        @else
                            <td>-</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if(!$loop->last)
            <div class="page-break"></div>
        @endif

    @endforeach

</body>
</html>