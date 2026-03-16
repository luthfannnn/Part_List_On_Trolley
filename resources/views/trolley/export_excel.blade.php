<table>
    {{-- Lakukan looping persis seperti di PDF --}}
    @foreach ($dataTrolley as $trolleyNumber => $items)
        @php
            // 1. Ambil nama station asli terlebih dahulu
            $rawStation = trim(strtoupper($items->first()->adjust_working_station ?? $station));
            
            // 2. Terapkan Kamus Singkatan (Mapping) agar sama dengan PDF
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

            // 3. Dapatkan nama pendeknya
            $shortStation = $stationMap[$rawStation] ?? $rawStation;
            
            // 4. Hitung jumlah header dinamis untuk colspan di Excel
            $countHeaders = isset($dynamicHeaders) ? count($dynamicHeaders) : 0;
        @endphp

        <thead>
            {{-- BARIS 1: Judul Kiri (5 Kolom), Logo Kanan (Sisa Kolom) --}}
            <tr>
                <td colspan="5" style="font-size: 18px; font-weight: bold; vertical-align: middle;">
                    PART LIST ON TROLLEY
                </td>
                {{-- Logo mentok kanan dengan ukuran lebih besar, hitung colspan sisa --}}
                <td colspan="{{ $countHeaders > 0 ? $countHeaders : 1 }}" align="right" style="text-align: right; vertical-align: middle;">
                    <img src="{{ public_path('images/logo_export.png') }}" height="85" />
                </td>
            </tr>
            
            {{-- BARIS 2: Nama Station (Ditambah 1ST) --}}
            <tr>
                <td colspan="{{ 5 + ($countHeaders > 0 ? $countHeaders : 1) }}" style="font-size: 10px; font-weight: bold; vertical-align: top;">
                    1ST {{ $shortStation }}
                </td>
            </tr>
            
            {{-- BARIS 3: Spasi Kosong --}}
            <tr>
                <td colspan="{{ 5 + ($countHeaders > 0 ? $countHeaders : 1) }}"></td>
            </tr>

            {{-- BARIS 4: Kombinasi Kiri (Teks Menyatu) & Kanan (Nomor Troli Asli) --}}
            <tr>
                {{-- KIRI: Menampilkan 1ST + Nama Station + Nomor Troli tanpa spasi --}}
                <td colspan="4" style="font-size: 14px; font-weight: bold; border-bottom: 2px solid #000000; vertical-align: bottom;">
                    1ST {{ str_replace(' ', '', $shortStation) }}{{ str_replace(' ', '', $trolleyNumber) }}
                </td>
                {{-- KANAN: Menampilkan Nomor Troli ASLI dengan spasi --}}
                <td colspan="{{ 1 + ($countHeaders > 0 ? $countHeaders : 1) }}" align="right" style="font-size: 14px; font-weight: bold; text-align: right; border-bottom: 2px solid #000000; vertical-align: bottom;">
                    {{ $trolleyNumber }}
                </td>
            </tr>
            
            {{-- BARIS 5 & 6: Header Kolom Tabel --}}
            <tr>
                <th rowspan="2" style="border: 1px solid #000000; font-weight: bold; text-align: center; vertical-align: middle;">PART NUMBER</th>
                <th rowspan="2" style="border: 1px solid #000000; font-weight: bold; text-align: center; vertical-align: middle;">PART NAME</th>
                <th rowspan="2" style="border: 1px solid #000000; font-weight: bold; text-align: center; vertical-align: middle;">RACK</th>
                <th rowspan="2" style="border: 1px solid #000000; font-weight: bold; text-align: center; vertical-align: middle;">TYPE</th>
                <th rowspan="2" style="border: 1px solid #000000; font-weight: bold; text-align: center; vertical-align: middle;">BOX QTY</th>
                
                {{-- COLSPAN DINAMIS SESUAI JUMLAH MODEL --}}
                <th colspan="{{ $countHeaders > 0 ? $countHeaders : 1 }}" style="border: 1px solid #000000; font-weight: bold; text-align: center;">Part Usage / Unit</th>
            </tr>
            
            {{-- LOOPING NAMA MODEL (HEADER DINAMIS) --}}
            <tr>
                @if($countHeaders > 0)
                    @foreach($dynamicHeaders as $header)
                        <th style="border: 1px solid #000000; font-weight: bold; text-align: center;">
                            {{ $header->variant_name }}
                        </th>
                    @endforeach
                @else
                    <th style="border: 1px solid #000000; font-weight: bold; text-align: center;">Model Belum Diatur</th>
                @endif
            </tr>
        </thead>
        <tbody>
            {{-- Looping per Part Item di dalam Trolley ini --}}
            @foreach ($items as $item)
                <tr>
                    <td style="border: 1px solid #000000; vertical-align: middle;">{{ $item->part_number }}</td>
                    <td style="border: 1px solid #000000; vertical-align: middle;">{{ $item->part_name }}</td>
                    <td style="border: 1px solid #000000; text-align: center; vertical-align: middle;">{{ $item->rack ?: '-' }}</td>
                    <td style="border: 1px solid #000000; text-align: center; vertical-align: middle;">{{ $item->packaging_type }}</td>
                    <td style="border: 1px solid #000000; text-align: center; vertical-align: middle;">{{ $item->box_qty }}</td>
                    
                    {{-- LOOPING DATA KAPASITAS DARI JSON --}}
                    @if($countHeaders > 0)
                        @foreach($dynamicHeaders as $header)
                            @php
                                $val = $item->getUsageForVariant($header->variant_name);
                                $displayVal = ($val != '0' && $val != '-' && !empty($val)) ? $val : '';
                            @endphp
                            <td style="border: 1px solid #000000; text-align: center; vertical-align: middle;">{{ $displayVal }}</td>
                        @endforeach
                    @else
                        <td style="border: 1px solid #000000; text-align: center; vertical-align: middle;">-</td>
                    @endif
                </tr>
            @endforeach

            {{-- Menambahkan Jarak/Spasi antar Trolley (2 Baris kosong) --}}
            <tr><td colspan="{{ 5 + ($countHeaders > 0 ? $countHeaders : 1) }}"></td></tr>
            <tr><td colspan="{{ 5 + ($countHeaders > 0 ? $countHeaders : 1) }}"></td></tr>
        </tbody>
    @endforeach
</table>