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
            font-size: 10px;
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
            font-size: 16px;
            font-weight: bold;
            margin-top: 17px;
            margin-bottom: 7px;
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
            line-height: 1.3; 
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
            $isSTP = str_contains(strtoupper($namaTrolley), 'STP');
        
            $rawStation = trim(strtoupper($items->first()->adjust_working_station ?? $station));
            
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

            $shortStation = $stationMap[$rawStation] ?? $rawStation;
            
            $singkatanTrolley = [
                'FINISHING'  => 'FIN',
                'FRONT AXLE' => 'FA',
                'PANORAMA'   => 'PAN',
                'RADIATOR'   => 'RAD',
                'REAR AXLE'  => 'RA'
            ];

            $displayTrolleyName = strtoupper($namaTrolley);
            
            foreach ($singkatanTrolley as $panjang => $pendek) {
                if (str_starts_with($displayTrolleyName, $panjang)) {
                    $displayTrolleyName = substr_replace($displayTrolleyName, $pendek, 0, strlen($panjang));
                    break;
                }
            }

            $barcodeGabungan = $shortStation . $displayTrolleyName;
            $barcodeText = str_replace(' ', '', $barcodeGabungan);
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
                <td style="width: 25%;" class="station-trolley-row trolley-number">
                    {{ $displayTrolleyName }}
                </td>
            </tr>
        </table>

        <table class="data-table">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 13%;">PART NUMBER</th>
                    <th rowspan="2" style="width: 32%;">PART NAME</th> 
                    <th rowspan="2" style="width: 8%;">RACK</th>
                    <th rowspan="2" style="width: 10%;">TYPE</th>
                    
                    @if($countHeaders > 2)
                        <th rowspan="2" style="width: 9%;">QTY IN<br>TROLLEY</th>
                    @else
                        <th rowspan="2" style="width: 9%; white-space: nowrap;">QTY IN TROLLEY</th>
                    @endif
                    
                    @if($countHeaders > 0)
                        <th colspan="{{ $countHeaders }}">Part Usage / Unit</th>
                    @else
                        <th rowspan="2">Model Belum Diatur</th>
                    @endif
                </tr>
                
                @if($countHeaders > 0)
                    <tr>
                        @foreach($dynamicHeaders as $header)
                            @php
                                $namaHeader = str_replace([' (', '('], ['<br>(', '<br>('], $header->variant_name);
                                $fontSize = $countHeaders > 2 ? '10px' : '11px';
                            @endphp
                            <th style="width: {{ 28 / $countHeaders }}%; font-size: {{ $fontSize }}; padding: 4px 2px;">{!! $namaHeader !!}</th>
                        @endforeach
                    </tr>
                @endif
            </thead>
            <tbody>
                @php
                    
                    if ($isSTP) {
                        
                        $sortedItems = $items->sortBy([
                            ['rack', 'asc'],
                            ['qty_in_trolley', 'desc'] 
                        ]); 
                    } else {
                        $sortedItems = $items->sortBy([
                            ['rack', 'asc'],
                            ['part_name', 'asc']
                        ]);
                    }
                @endphp

                @foreach ($sortedItems as $item)
                    <tr>
                        <td>{{ $item->part_number }}</td>
                        <td class="text-left">{{ $item->part_name }}</td>
                        
                        {{-- Kolom Rack dan Type sekarang disamakan untuk semua jenis troli --}}
                        <td>{{ $item->rack ?: '-' }}</td>
                        <td>{{ $item->packaging_type ?: '-' }}</td>
                        
                        <td>{{ $item->qty_in_trolley ?: '-' }}</td>
                        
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