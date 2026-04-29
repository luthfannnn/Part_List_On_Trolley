<x-app-layout>
    <x-slot name="header">
        Tambah Data Master {{ $activeBrand ?? '' }}
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('data-master.store') }}" method="POST">
            @csrf
            
            {{-- Input Hidden untuk menyimpan Brand --}}
            <input type="hidden" name="car_brand" value="{{ $activeBrand ?? 'ORA' }}">

            {{-- BAGIAN DATA STATIS UTAMA --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                @php
                    $fields = [
                        'part_number', 'part_name', 'rack', 'packaging_type', 'qty_in_trolley', 
                        'part_name_china', 'packaging_size', 
                        'snp', 'line_side_capacity', 'part_category', 'packaging', 'model', 'co_unq', 
                        'color_code', 'color_name', 'handling_method', 'supply_method', 'usage_qty', 
                        'multi_usage_station', 'adjust_working_station', 'nomor_trolley'
                    ];
                @endphp

                @foreach ($fields as $field)
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">
    {{ $field === 'qty_in_trolley' ? 'QTY IN TROLLEY' : str_replace('_', ' ', $field) }}
</label>
                        
                        {{-- Jika field adalah adjust_working_station, gunakan Datalist --}}
                        @if ($field === 'adjust_working_station')
                            <input list="station_list" name="{{ $field }}" value="{{ old($field) }}" placeholder="-- Pilih atau Ketik Station --" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-[#C8102E] focus:ring-[#C8102E] text-sm">
                            <datalist id="station_list">
                                @foreach($adjustStations as $station)
                                    <option value="{{ $station }}">
                                @endforeach
                            </datalist>

                        {{-- Jika field adalah nomor_trolley, gunakan Datalist --}}
                        @elseif ($field === 'nomor_trolley')
                            <input list="trolley_list" name="{{ $field }}" value="{{ old($field) }}" placeholder="-- Pilih atau Ketik Trolley --" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-[#C8102E] focus:ring-[#C8102E] text-sm">
                            <datalist id="trolley_list">
                                @foreach($nomorTrolleys as $trolley)
                                    <option value="{{ $trolley }}">
                                @endforeach
                            </datalist>

                        {{-- Sisanya biarkan jadi Input Text biasa --}}
                        @else
                            <input type="text" name="{{ $field }}" value="{{ old($field) }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-[#C8102E] focus:ring-[#C8102E] text-sm">
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- BAGIAN KAPASITAS KENDARAAN (HEADER DINAMIS) --}}
            <div class="mb-6 p-5 bg-gray-50 rounded-lg border border-gray-200">
                <h4 class="text-sm font-bold text-gray-700 mb-4 border-b border-gray-200 pb-2">Kapasitas Model Kendaraan (Dinamis)</h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @if(isset($dynamicHeaders) && count($dynamicHeaders) > 0)
                        @foreach($dynamicHeaders as $header)
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">{{ $header->variant_name }}</label>
                                {{-- Default value diisi '-' --}}
                                <input type="text" name="dynamic_models[{{ $header->variant_name }}]" 
                                       value="{{ old('dynamic_models.' . $header->variant_name, '-') }}"
                                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-[#C8102E] focus:ring-[#C8102E] text-sm">
                            </div>
                        @endforeach
                    @else
                        <p class="text-xs text-gray-500 col-span-4">Belum ada model kendaraan yang diatur. Silakan atur model terlebih dahulu di halaman utama.</p>
                    @endif
                </div>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('data-master.index', ['brand' => $activeBrand ?? 'ORA']) }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-600 transition-colors">Batal</a>
                <button type="submit" class="bg-[#C8102E] text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-red-800 transition-colors shadow-sm">Simpan Data</button>
            </div>
        </form>
    </div>
</x-app-layout>