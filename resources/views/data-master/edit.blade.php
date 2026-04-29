<x-app-layout>
    <x-slot name="header">
        Edit Data Master {{ $activeBrand ?? '' }}
    </x-slot>

    {{-- TomSelect --}}
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('data-master.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            {{-- BAGIAN DATA STATIS UTAMA --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                @php
                    $fields = [
                        'part_number', 'part_name', 'rack', 'packaging_type', 'qty_in_trolley', 
                        'part_name_china', 'packaging_size', 
                        'snp', 'line_side_capacity', 'part_category', 'packaging', 'model', 'co_unq', 
                        'color_code', 'color_name', 'handling_method', 'supply_method', 'usage_qty', 
                        'multi_usage_station'
                    ];
                @endphp

                {{-- INPUT NORMAL --}}
                @foreach ($fields as $field)
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">
                            {{ $field === 'qty_in_trolley' ? 'QTY IN TROLLEY' : str_replace('_', ' ', $field) }}
                        </label>
                        <input type="text" name="{{ $field }}" value="{{ $item->$field }}" 
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500 text-sm">
                    </div>
                @endforeach

                {{-- 🔥 SPECIAL: STATION --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">
                        Adjust Working Station
                    </label>
                    <select name="adjust_working_station" id="station-select">
                        <option value="">-- Pilih Station --</option>
                        @foreach($stations as $st)
                            <option value="{{ $st }}" {{ $item->adjust_working_station == $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- 🔥 SPECIAL: TROLLEY --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">
                        Nomor Trolley
                    </label>
                    <select name="nomor_trolley" id="trolley-select">
                        <option value="">-- Pilih Trolley --</option>
                        @foreach($listTrolley as $t)
                            <option value="{{ $t->nomor_trolley }}" {{ $item->nomor_trolley == $t->nomor_trolley ? 'selected' : '' }}>
                                {{ $t->nomor_trolley }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            {{-- BAGIAN DINAMIS --}}
            <div class="mb-6 p-5 bg-gray-50 rounded-lg border border-gray-200">
                <h4 class="text-sm font-bold text-gray-700 mb-4 border-b border-gray-200 pb-2">
                    Kapasitas Model Kendaraan (Dinamis)
                </h4>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($dynamicHeaders as $header)
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">
                                {{ $header->variant_name }}
                            </label>
                            <input type="text" 
                                   name="dynamic_models[{{ $header->variant_name }}]"
                                   value="{{ $item->getUsageForVariant($header->variant_name) }}" 
                                   class="w-full border-gray-300 rounded-lg shadow-sm text-sm">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('data-master.index', ['brand' => $activeBrand ?? 'ORA']) }}"
                   class="bg-gray-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-600">
                   Batal
                </a>

                <button type="submit"
                        class="bg-[#C8102E] text-white px-4 py-2 rounded-lg text-sm hover:bg-red-800">
                        Update Data
                </button>
            </div>
        </form>
    </div>

    {{-- SCRIPT --}}
    <script>
document.addEventListener('DOMContentLoaded', function() {

    let tomStation = new TomSelect("#station-select", {
        create: true,
        sortField: {
            field: "text",
            direction: "asc"
        }
    });

    let tomTrolley = new TomSelect("#trolley-select", {
        create: function(input) {

            const station = tomStation.getValue();

            if (station && !input.toUpperCase().includes(station.toUpperCase())) {
                alert(`Trolley harus sesuai station (${station})`);
                return false;
            }

            return {
                value: input.toUpperCase(),
                text: input.toUpperCase()
            };
        },
        sortField: {
            field: "text",
            direction: "asc"
        }
    });

    
    tomTrolley.disable();

    tomStation.on('change', function(value) {

        const station = value;
        const brand = "{{ $activeBrand }}";

        if (!station) {
            tomTrolley.disable();
            tomTrolley.clear();
            return;
        }

        tomTrolley.enable();

        
        tomTrolley.clear();
        tomTrolley.clearOptions();

        tomTrolley.addOption({value: '', text: 'Loading...'});
        tomTrolley.setValue('');

        fetch(`/data-master/get-trolleys?brand=${brand}&station=${station}`)
            .then(response => response.json())
            .then(data => {

                tomTrolley.clear();
                tomTrolley.clearOptions();

                tomTrolley.addOption({value: '', text: '-- Pilih Trolley --'});

                data.forEach(item => {
                    tomTrolley.addOption({
                        value: item.nomor_trolley,
                        text: item.nomor_trolley
                    });
                });

                tomTrolley.refreshOptions(false);
            })
            .catch(error => {
                console.error('Error:', error);
            });
    });

});
</script>
</x-app-layout>