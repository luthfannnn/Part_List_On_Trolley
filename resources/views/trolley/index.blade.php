<x-app-layout>
    <x-slot name="header">
        Management Trolley {{ $brand }}
    </x-slot>

    {{-- Library TomSelect CSS & JS --}}
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <style>
        .ts-control { padding: 0.5rem 0.75rem 0.5rem 2.5rem !important; border-radius: 0.5rem !important; font-size: 0.875rem !important; }
        .ts-dropdown { border-radius: 0.5rem !important; font-size: 0.875rem !important; z-index: 9999 !important; }
        .ts-dropdown .ts-dropdown-content { max-height: 60vh !important; }
        .ts-wrapper.focus .ts-control, .ts-control.focus, .ts-control:focus-within { border-color: #C8102E !important; box-shadow: 0 0 0 1px #C8102E !important; }
        .ts-dropdown .option.active, .ts-dropdown .option:hover { background-color: #fef2f2 !important; color: #C8102E !important; }
    </style>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        
        {{-- TAB NAVIGASI BRAND DINAMIS --}}
        <div class="flex space-x-2 mb-6 border-b border-gray-200 w-full overflow-x-auto">
            @foreach($brands as $br)
                <a href="{{ route('trolley.index', ['brand' => $br->name]) }}" 
                   class="px-4 py-2 text-sm font-medium border-b-2 transition-colors {{ $brand === $br->name ? 'border-[#00A7E1] text-[#00A7E1]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Kendaraan {{ $br->name }}
                </a>
            @endforeach
        </div>

        <div id="alert-wrapper" class="flex flex-col gap-3 mb-4">
            <div id="alert-action" class="hidden px-4 py-3 bg-indigo-50 text-indigo-700 rounded-lg border border-indigo-200 text-sm font-medium items-center transition-opacity duration-500 opacity-0">
                <svg class="w-5 h-5 mr-2 text-indigo-500 animate-spin flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span id="alert-action-text">Memproses...</span>
            </div>
        </div>

        {{-- Bagian Filter --}}
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-6">
            <form id="filter-form" action="{{ route('trolley.index') }}" method="GET" class="flex flex-col md:flex-row items-end gap-4">
                <input type="hidden" name="brand" value="{{ $brand }}">

                <div class="w-full md:w-1/4">
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Pilih Station</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        </div>
                        <select name="station" id="filter-station" class="block w-full" placeholder="-- Semua Station --">
                            <option value="">-- Semua Station --</option>
                            @foreach($listStation as $st)
                                <option value="{{ $st->adjust_working_station }}" {{ request('station') == $st->adjust_working_station ? 'selected' : '' }}>
                                    {{ $st->adjust_working_station }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="w-full md:w-1/4">
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Jenis Trolley</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                        </div>
                        <select name="jenis_trolley" id="filter-jenis" class="block w-full" placeholder="-- Semua Jenis --">
                            <option value="">-- Semua Jenis --</option>
                            <option value="STP" {{ request('jenis_trolley') == 'STP' ? 'selected' : '' }}>STP (STP Trolley)</option>
                            <option value="BT" {{ request('jenis_trolley') == 'BT' ? 'selected' : '' }}>BT (Big Trolley)</option>
                            <option value="FT" {{ request('jenis_trolley') == 'FT' ? 'selected' : '' }}>FT (Flat Trolley)</option>
                            {{-- UBAH: Label SP disesuaikan agar mencakup SR --}}
                            <option value="SP" {{ request('jenis_trolley') == 'SP' ? 'selected' : '' }}>SP / SR (Special Trolley / Rack)</option>
                        </select>
                    </div>
                </div>

                <div class="w-full md:w-1/4">
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Pilih Trolley</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <select name="nomor_trolley" id="filter-trolley" class="block w-full" placeholder="-- Semua Trolley --">
                            <option value="">-- Semua Trolley --</option>
                            @foreach($listTrolley as $t)
                                <option value="{{ $t->nomor_trolley }}" {{ request('nomor_trolley') == $t->nomor_trolley ? 'selected' : '' }}>
                                    {{ $t->nomor_trolley }} ({{ $t->total_item }} item)
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="w-full md:w-auto flex space-x-2">
                    <button type="submit" class="bg-[#C8102E] whitespace-nowrap text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-red-800 transition-colors shadow-sm w-full md:w-auto">
                        Tampilkan Data
                    </button>
                    
                    @if(request('station') || request('nomor_trolley') || request('jenis_trolley'))
                        <a href="{{ route('trolley.index', ['brand' => $brand]) }}" id="btn-reset" class="bg-gray-500 whitespace-nowrap text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-600 transition-colors shadow-sm text-center flex items-center justify-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Bagian Tabel Data --}}
        <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-4">
            <h2 class="text-lg font-semibold text-gray-800">Part List on Trolley ({{ $brand }})</h2>
            
            @if(count($dataTrolley) > 0)
                <div class="flex items-center space-x-3">
                    <span class="text-sm text-gray-500 mr-2">
                        {{-- UBAH: Logika teks untuk menampilkan "SP/SR" jika yang dipilih adalah SP --}}
                        Export {{ request('nomor_trolley') ? request('nomor_trolley') : (request('jenis_trolley') ? 'Jenis ' . (request('jenis_trolley') == 'SP' ? 'SP/SR' : request('jenis_trolley')) : (request('station') ? 'Semua (' . request('station') . ')' : 'Semua Data')) }}:
                    </span>

                    <a href="{{ route('trolley.export.excel', ['station' => request('station'), 'nomor_trolley' => request('nomor_trolley'), 'jenis_trolley' => request('jenis_trolley'), 'brand' => $brand]) }}" 
                       class="flex items-center justify-center gap-2 bg-[#00674f] text-white px-4 py-2 rounded-lg text-sm font-medium hover:opacity-90 transition-opacity shadow-sm" title="Export ke Excel">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        Excel
                    </a>

                    <a href="{{ route('trolley.export.pdf', ['station' => request('station'), 'nomor_trolley' => request('nomor_trolley'), 'jenis_trolley' => request('jenis_trolley'), 'brand' => $brand]) }}" 
                       class="flex items-center justify-center gap-2 bg-[#C8102E] text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-800 transition-colors shadow-sm" title="Export ke PDF">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        PDF
                    </a>
                </div>
            @endif
        </div>

        <div class="overflow-x-auto border rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th rowspan="2" class="px-4 py-3 border-r text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Part Number</th>
                        <th rowspan="2" class="px-4 py-3 border-r text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Part Name</th>
                        <th rowspan="2" class="px-4 py-3 border-r text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Rack</th>
                        <th rowspan="2" class="px-4 py-3 border-r text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Type</th>
                        <th rowspan="2" class="px-4 py-3 border-r text-center text-xs font-bold text-gray-700 uppercase tracking-wider">QTY IN TROLLEY</th>
                        
                        {{-- CEK APAKAH ADA MODEL, LALU BUAT COLSPAN SESUAI JUMLAH MODELNYA --}}
                        @php $countHeaders = count($dynamicHeaders); @endphp
                        @if($countHeaders > 0)
                            <th colspan="{{ $countHeaders }}" class="px-4 py-2 border-b text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Part Usage / Unit</th>
                        @else
                            <th rowspan="2" class="px-4 py-3 border-r text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Model Belum Diatur</th>
                        @endif
                    </tr>
                    
                    {{-- LOOPING HEADER DINAMIS --}}
                    @if($countHeaders > 0)
                        <tr>
                            @foreach($dynamicHeaders as $header)
                                <th class="px-4 py-2 border-r border-t text-center text-xs font-bold text-gray-700 uppercase">{{ $header->variant_name }}</th>
                            @endforeach
                        </tr>
                    @endif
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($dataTrolley as $item)
                        <tr class="hover:bg-gray-50 text-center">
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 border-r">{{ $item->part_number }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 border-r text-left">{{ $item->part_name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 border-r">{{ $item->rack }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 border-r">{{ $item->packaging_type }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 border-r">{{ $item->qty_in_trolley }}</td>
                            
                            {{-- LOOPING ISI/VALUE DINAMIS DARI JSON --}}
                            @if($countHeaders > 0)
                                @foreach($dynamicHeaders as $header)
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 border-r">
                                        {{ $item->getUsageForVariant($header->variant_name) }}
                                    </td>
                                @endforeach
                            @else
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 border-r">-</td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-6 py-10 text-center text-sm text-gray-500">
                                Silakan gunakan filter di atas untuk menampilkan data.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterForm = document.getElementById('filter-form');
            const btnReset = document.getElementById('btn-reset');
            const alertAction = document.getElementById('alert-action');
            const alertActionText = document.getElementById('alert-action-text');
            const alertActionIcon = alertAction ? alertAction.querySelector('svg') : null;

            function processToSuccess(loadingMsg, successMsg, callback) {
                if(!alertAction) { callback(); return; }
                alertAction.className = 'px-4 py-3 bg-indigo-50 text-indigo-700 rounded-lg border border-indigo-200 text-sm font-medium flex items-center transition-all duration-300';
                alertActionIcon.setAttribute('class', 'w-5 h-5 mr-2 text-indigo-500 animate-spin flex-shrink-0');
                alertActionText.textContent = loadingMsg;

                setTimeout(() => {
                    alertAction.className = 'px-4 py-3 bg-green-50 text-green-700 rounded-lg border border-green-200 text-sm font-medium flex items-center transition-all duration-300';
                    alertActionIcon.setAttribute('class', 'w-5 h-5 mr-2 text-green-500 flex-shrink-0');
                    alertActionText.textContent = successMsg;
                    setTimeout(() => callback(), 1000);
                }, 1200); 
            }

            if (filterForm) {
                filterForm.addEventListener('submit', function(e) {
                    e.preventDefault(); 
                    processToSuccess('Menyaring data, mohon tunggu...', 'Data berhasil disaring!', () => filterForm.submit());
                });
            }

            if (btnReset) {
                btnReset.addEventListener('click', function(e) {
                    e.preventDefault(); 
                    processToSuccess('Mereset filter, memuat ulang data...', 'Filter berhasil direset!', () => window.location.href = this.href);
                });
            }

            const stationSelect = document.getElementById('filter-station');
            const jenisSelect = document.getElementById('filter-jenis'); // TAMBAHAN
            const trolleySelect = document.getElementById('filter-trolley');
            const brandInput = document.querySelector('input[name="brand"]');

            if (stationSelect && trolleySelect && jenisSelect) {
                let tomStation = new TomSelect(stationSelect, { create: false, allowEmptyOption: true, dropdownParent: 'body' });
                let tomJenis = new TomSelect(jenisSelect, { create: false, allowEmptyOption: true, dropdownParent: 'body' }); // TAMBAHAN
                let tomTrolley = new TomSelect(trolleySelect, { create: false, allowEmptyOption: true, dropdownParent: 'body' });

                
                function updateTrolleys() {
                    const station = tomStation.getValue();
                    const jenis = tomJenis.getValue();
                    const brand = brandInput ? brandInput.value : 'ORA';

                    tomTrolley.clear(); tomTrolley.clearOptions();
                    tomTrolley.addOption({value: '', text: 'Loading data...'}); tomTrolley.setValue('');

                    const safeBrand = encodeURIComponent(brand);
                    const safeStation = encodeURIComponent(station);
                    const safeJenis = encodeURIComponent(jenis);

            
                    fetch(`/manajemen-trolley/get-trolleys?brand=${safeBrand}&station=${safeStation}&jenis_trolley=${safeJenis}`)
                        .then(response => response.json())
                        .then(data => {
                            tomTrolley.clear(); tomTrolley.clearOptions();
                            tomTrolley.addOption({value: '', text: '-- Semua Trolley --'});
                            data.forEach(item => {
                                tomTrolley.addOption({ value: item.nomor_trolley, text: `${item.nomor_trolley} (${item.total_item} item)` });
                            });
                            tomTrolley.setValue('');
                        })
                        .catch(error => {
                            tomTrolley.clearOptions();
                            tomTrolley.addOption({value: '', text: '-- Semua Trolley --'});
                        });
                }

                
                tomStation.on('change', updateTrolleys);
                tomJenis.on('change', updateTrolleys);
            }
        });
    </script>
</x-app-layout>