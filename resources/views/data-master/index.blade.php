<x-app-layout>
    <x-slot name="header">
        Data Master {{ $activeBrand }}
    </x-slot>

    {{-- TAMBAHAN: Library TomSelect CSS & JS untuk Dropdown Canggih --}}
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <style>
        /* CSS Tambahan agar TomSelect menyatu dengan desain Tailwind kamu & Icon SVG tidak tumpang tindih */
        .ts-control {
            padding-left: 2.5rem !important; 
            padding-right: 0.75rem !important; 
            padding-top: 0.5rem !important; 
            padding-bottom: 0.5rem !important; 
            border-radius: 0.5rem !important; 
            border-color: #d1d5db !important; 
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important; 
            font-size: 0.875rem !important; 
            line-height: 1.25rem !important; 
            background-color: #ffffff !important;
            transition: all 0.2s ease-in-out;
        }
        .ts-control input { font-size: 0.875rem !important; }
        
        .ts-dropdown {
            border-radius: 0.5rem !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
            font-size: 0.875rem !important;
            z-index: 9999 !important; /* Memastikan opsi selalu di atas elemen lain */
        }

        /* BARU: Memanjangkan list dropdown ke bawah mentok (60% tinggi layar) */
        .ts-dropdown .ts-dropdown-content {
            max-height: 60vh !important; 
        }

        /* GANTI WARNA FOKUS JADI MERAH GWM (#C8102E) */
        .ts-wrapper.focus .ts-control,
        .ts-control.focus, 
        .ts-control:focus-within {
            border-color: #C8102E !important; 
            outline: none !important;
            box-shadow: 0 0 0 1px #C8102E !important; 
        }

        /* GANTI WARNA SAAT OPSI DISOROT/DI-HOVER DI DALAM DROPDOWN JADI MERAH */
        .ts-dropdown .option.active, 
        .ts-dropdown .option:hover {
            background-color: #fef2f2 !important; /* Background merah super tipis */
            color: #C8102E !important; /* Teks merah GWM */
        }
    </style>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        
        {{-- TAB NAVIGASI PINDAH KE SINI (Di luar form dan di atas header) --}}
        <div class="flex space-x-2 mb-6 border-b border-gray-200 w-full overflow-x-auto">
            @foreach($brands as $br)
                <a href="{{ route('data-master.index', ['brand' => $br->name]) }}" 
                   class="px-4 py-2 text-sm font-medium border-b-2 transition-colors {{ $activeBrand === $br->name ? 'border-[#C8102E] text-[#C8102E]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Kendaraan {{ $br->name }}
                </a>
            @endforeach
            
            {{-- Tombol Tambah Brand Baru --}}
            <button type="button" onclick="document.getElementById('modal-manage-brands').classList.remove('hidden')" class="px-4 py-2 text-sm font-medium text-blue-600 border-b-2 border-transparent hover:text-blue-800 transition-colors flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Brand
            </button>
        </div>

        {{-- Header Section: Title & Actions --}}
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-6 gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Daftar Part Number</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola data master komponen dan alokasi trolley.</p>
            </div>
            
            <div class="flex flex-wrap lg:flex-nowrap items-center gap-3 w-full lg:w-auto">
    
                {{-- 1. Form Upload CSV --}}
                <form action="{{ route('data-master.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2 bg-white p-1 rounded-lg border border-gray-200 shrink-0">
                    @csrf
                    
                    {{-- TAMBAHAN: Input hidden agar sistem tahu file ini diupload untuk brand apa --}}
                    <input type="hidden" name="car_brand" value="{{ $activeBrand }}">

                    <input type="file" name="file_excel" id="file-upload-input" required accept=".csv" 
                           class="block w-full text-sm text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100 cursor-pointer transition-colors">
                    
                    <button type="submit" class="bg-[#C8102E] text-white px-3 py-1.5 rounded-md text-sm font-medium hover:bg-red-800 transition-colors flex items-center shrink-0">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        Upload
                    </button>
                </form>

    {{-- 2. Tombol Tambah Data (Main Action) --}}
    <a href="{{ route('data-master.create', ['brand' => $activeBrand]) }}" class="bg-blue-600 text-white px-4 py-1.5 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors flex items-center shrink-0 whitespace-nowrap shadow-sm">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Tambah Data
    </a>

    {{-- 3. Dropdown Kebab Menu (Titik Tiga) --}}
    <div class="relative shrink-0" x-data="{ open: false }" @click.away="open = false">
        
        {{-- Tombol Pemicu Menu --}}
        <button @click="open = !open" type="button" class="p-2 bg-white border border-gray-200 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-800 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-200 shadow-sm" title="Opsi Lainnya">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
            </svg>
        </button>

        {{-- Isi Dropdown --}}
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-100" 
             x-transition:enter-start="transform opacity-0 scale-95" 
             x-transition:enter-end="transform opacity-100 scale-100" 
             x-transition:leave="transition ease-in duration-75" 
             x-transition:leave-start="transform opacity-100 scale-100" 
             x-transition:leave-end="transform opacity-0 scale-95" 
             class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl border border-gray-100 z-50 overflow-hidden" 
             style="display: none;">

             {{-- Tombol Kelola Model Kendaraan --}}
<button type="button" @click="open = false; document.getElementById('modal-manage-models').classList.remove('hidden')" class="w-full text-left px-4 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-colors flex items-center border-b border-gray-100">
    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
    </svg>
    Kelola Model Kendaraan
</button>

             {{-- Tombol Download Template CSV --}}
<a href="{{ route('data-master.template', ['brand' => $activeBrand]) }}" class="w-full text-left px-4 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-green-600 transition-colors flex items-center border-b border-gray-100">
    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
    </svg>
    Download Template CSV
</a>
            
            {{-- Form Hapus Semua Data --}}
            <form action="{{ route('data-master.destroy-all') }}" method="POST" onsubmit="return confirm('PERINGATAN! Yakin ingin menghapus SEMUA data untuk Kendaraan {{ $activeBrand }}? Tindakan ini tidak dapat dibatalkan!');">
                @csrf
                @method('DELETE')
                <input type="hidden" name="brand" value="{{ $activeBrand }}">
                <button type="submit" class="w-full text-left px-4 py-3 text-sm font-semibold text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Hapus Semua Data
                </button>
            </form>
            
        </div>
    </div>
    
</div>
        </div>

        {{-- Alert Messages Container --}}
        <div id="alert-wrapper" class="flex flex-col gap-3 mb-4">
            {{-- Alert Success --}}
            @if(session('success'))
                <div id="alert-success" class="px-4 py-3 bg-green-50 text-green-700 rounded-lg border border-green-200 text-sm font-medium flex items-center transition-opacity duration-500">
                    <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Alert Error --}}
            @if(session('error'))
                <div id="alert-error" class="px-4 py-3 bg-red-50 text-red-700 rounded-lg border border-red-200 text-sm font-medium flex items-center transition-opacity duration-500">
                    <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Alert Error Validasi Laravel (BARU) --}}
            @if($errors->any())
                <div id="alert-validation" class="px-4 py-3 bg-red-50 text-red-700 rounded-lg border border-red-200 text-sm font-medium flex flex-col gap-1 transition-opacity duration-500">
                    @foreach($errors->all() as $error)
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ $error }}
                        </div>
                    @endforeach
                </div>
            @endif

            <div id="alert-file" class="hidden px-4 py-3 bg-blue-50 text-blue-700 rounded-lg border border-blue-200 text-sm font-medium items-center transition-opacity duration-500 opacity-0">
                <svg class="w-5 h-5 mr-2 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span id="alert-file-text">File berhasil dipilih dan siap diupload!</span>
            </div>

            <div id="alert-action" class="hidden px-4 py-3 bg-indigo-50 text-indigo-700 rounded-lg border border-indigo-200 text-sm font-medium items-center transition-opacity duration-500 opacity-0">
                <svg class="w-5 h-5 mr-2 text-indigo-500 animate-spin flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span id="alert-action-text">Memproses...</span>
            </div>
        </div>

        {{-- Filter Section: Search, Station & Trolley --}}
        <div class="mb-4 bg-gray-50 p-4 rounded-lg border border-gray-100 relative z-10">
            <form id="filter-form" action="{{ route('data-master.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <input type="hidden" name="brand" value="{{ $activeBrand }}">
                
                {{-- Input Pencarian --}}
                <div class="relative flex-grow">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    {{-- FOCUS COLOR MERAH GWM DITERAPKAN DI SINI --}}
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Part Number atau Nama..." 
                           class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white text-gray-700 focus:outline-none focus:ring-1 focus:ring-[#C8102E] focus:border-[#C8102E] sm:text-sm transition-colors shadow-sm">
                </div>

                {{-- Dropdown Station --}}
<div class="relative flex-grow">
    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
    </div>
    <select name="station" id="filter-station" class="block w-full" placeholder="-- Semua Station --">
        <option value="">-- Semua Station --</option>
        @foreach($stations as $st)
            <option value="{{ $st }}" {{ request('station') == $st ? 'selected' : '' }}>
                {{ $st }}
            </option>
        @endforeach
    </select>
</div>

                {{-- Dropdown Trolley --}}
                <div class="relative flex-grow">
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

                <div class="flex gap-2">
                    <button type="submit" class="bg-gray-800 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-gray-900 transition-colors shadow-sm whitespace-nowrap">
                        Filter Data
                    </button>
                    @if(request('station') || request('nomor_trolley') || request('search'))
                        <a href="{{ route('data-master.index', ['brand' => $activeBrand]) }}" id="btn-reset" class="bg-white border border-gray-300 text-gray-700 px-5 py-2 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors flex items-center shadow-sm whitespace-nowrap">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabel Data --}}
        <div class="overflow-x-auto border border-gray-200 rounded-lg shadow-sm">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">No</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Part Number</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Part Name</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Rack</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Box Qty</th>
                        
                        {{-- PERUBAHAN: Looping Header Secara Dinamis (DIBUAT DUA BARIS) --}}
@if(isset($dynamicHeaders) && count($dynamicHeaders) > 0)
    @foreach($dynamicHeaders as $header)
        <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider whitespace-nowrap">
            @php
                // Memecah nama varian berdasarkan tanda kurung buka '('
                $parts = explode('(', $header->variant_name, 2);
            @endphp
            
            {{-- Bagian Atas (Contoh: ES11) --}}
            <span class="block">{{ trim($parts[0]) }}</span>
            
            {{-- Bagian Bawah (Contoh: (8T/1Y/9C) ) --}}
            @if(isset($parts[1]))
                <span class="block text-[10.5px] text-gray-500 mt-0.5 tracking-normal">({{ trim($parts[1]) }}</span>
            @endif
        </th>
    @endforeach
@else
    <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Model Belum Diatur</th>
@endif

                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Station</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">No Trolley</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($dataMaster as $index => $item)
                        <tr class="hover:bg-blue-50/50 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $dataMaster->firstItem() + $index }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-bold text-gray-900">{{ $item->part_number }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 font-medium">{{ Str::limit($item->part_name, 20) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $item->rack }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs font-medium">{{ $item->packaging_type }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 text-center">{{ $item->box_qty }}</td>
                            
                            {{-- LOOPING VALUE DINAMIS --}}
                            @if(isset($dynamicHeaders) && count($dynamicHeaders) > 0)
                                @foreach($dynamicHeaders as $header)
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 text-center">
                                        {{ $item->getUsageForVariant($header->variant_name) }}
                                    </td>
                                @endforeach
                            @else
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 text-center">-</td>
                            @endif

                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $item->adjust_working_station }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-blue-700 font-bold bg-blue-50">{{ $item->nomor_trolley }}</td>
                            
                            {{-- TOMBOL AKSI --}}
                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm space-x-1">
                                <button onclick="document.getElementById('modal-{{ $item->id }}').classList.remove('hidden')" 
                                        class="text-blue-600 bg-blue-50 p-1.5 rounded-md hover:bg-blue-100 hover:text-blue-800 transition-colors inline-flex items-center" title="Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </button>
                                
                                <a href="{{ route('data-master.edit', $item->id) }}" 
                                   class="text-amber-600 bg-amber-50 p-1.5 rounded-md hover:bg-amber-100 hover:text-amber-800 transition-colors inline-flex items-center" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>

                                <form action="{{ route('data-master.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 bg-red-50 p-1.5 rounded-md hover:bg-red-100 hover:text-red-800 transition-colors inline-flex items-center" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- BAGIAN MODAL --}}
                        <div id="modal-{{ $item->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto bg-gray-900 bg-opacity-50 backdrop-blur-sm">
                            <div class="flex items-center justify-center min-h-screen p-4">
                                <div class="bg-white rounded-xl shadow-lg w-full max-w-2xl overflow-hidden">
                                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                                        <h3 class="text-lg font-bold text-gray-800">Detail Part: <span class="text-blue-600">{{ $item->part_number }}</span></h3>
                                        <button onclick="document.getElementById('modal-{{ $item->id }}').classList.add('hidden')" class="text-gray-400 hover:text-red-500 bg-white rounded-full p-1 transition-colors">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </div>
                                    <div class="p-6 bg-white">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-8 text-sm">
                                            <div><span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Part Name China</span><span class="text-gray-900 font-medium">{{ $item->part_name_china ?: '-' }}</span></div>
                                            <div><span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Packaging Size</span><span class="text-gray-900 font-medium">{{ $item->packaging_size ?: '-' }}</span></div>
                                            <div><span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">SNP</span><span class="text-gray-900 font-medium">{{ $item->snp ?: '-' }}</span></div>
                                            <div><span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Line Side Capacity</span><span class="text-gray-900 font-medium">{{ $item->line_side_capacity ?: '-' }}</span></div>
                                            <div><span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Part Category</span><span class="text-gray-900 font-medium">{{ $item->part_category ?: '-' }}</span></div>
                                            <div><span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Packaging</span><span class="text-gray-900 font-medium">{{ $item->packaging ?: '-' }}</span></div>
                                            <div><span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Model</span><span class="text-gray-900 font-medium">{{ $item->model ?: '-' }}</span></div>
                                            <div><span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">CO/UNQ</span><span class="text-gray-900 font-medium">{{ $item->co_unq ?: '-' }}</span></div>
                                            <div><span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Color Code</span><span class="text-gray-900 font-medium">{{ $item->color_code ?: '-' }}</span></div>
                                            <div><span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Color Name</span><span class="text-gray-900 font-medium">{{ $item->color_name ?: '-' }}</span></div>
                                            <div><span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Handling Method</span><span class="text-gray-900 font-medium">{{ $item->handling_method ?: '-' }}</span></div>
                                            <div><span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Supply Method</span><span class="text-gray-900 font-medium">{{ $item->supply_method ?: '-' }}</span></div>
                                            <div><span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Usage Qty</span><span class="text-gray-900 font-medium">{{ $item->usage_qty ?: '-' }}</span></div>
                                            <div><span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Multi Usage Station</span><span class="text-gray-900 font-medium">{{ $item->multi_usage_station ?: '-' }}</span></div>
                                        </div>
                                    </div>
                                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end">
                                        <button onclick="document.getElementById('modal-{{ $item->id }}').classList.add('hidden')" class="bg-gray-200 text-gray-800 px-5 py-2.5 rounded-lg hover:bg-gray-300 transition-colors text-sm font-semibold shadow-sm">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="12" class="px-6 py-16 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                <p class="text-sm font-medium text-gray-900">Tidak ada data ditemukan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination --}}
        <div class="mt-6">
            {{ $dataMaster->links() }}
        </div>
    </div>

    <div id="modal-manage-brands" style="z-index: 9999;" class="fixed inset-0 hidden overflow-y-auto bg-gray-900 bg-opacity-50 backdrop-blur-sm">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl shadow-lg w-full max-w-md overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-800">Kelola Brand Kendaraan</h3>
                    <button type="button" onclick="document.getElementById('modal-manage-brands').classList.add('hidden')" class="text-gray-400 hover:text-red-500 bg-white rounded-full p-1 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <div class="p-6 bg-white space-y-6">
                    <form action="{{ route('car-brands.store') }}" method="POST">
                        @csrf
                        <label class="block text-sm font-bold text-gray-700 mb-2">Tambah Brand Baru</label>
                        <div class="flex gap-2">
                            <input type="text" name="name" required placeholder="Contoh: TANK, WEY..." class="block w-full border border-gray-300 rounded-lg shadow-sm focus:ring-[#C8102E] focus:border-[#C8102E] sm:text-sm px-3 py-2">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors whitespace-nowrap shadow-sm">
                                Tambah
                            </button>
                        </div>
                    </form>
                    <hr class="border-gray-200">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-3">Daftar Brand Saat Ini</label>
                        <div class="space-y-2 max-h-40 overflow-y-auto pr-2">
                            @foreach($brands as $br)
                                <div class="flex justify-between items-center bg-gray-50 p-3 rounded-lg border border-gray-200 shadow-sm">
                                    <span class="font-bold text-gray-800">{{ $br->name }}</span>
                                    <form action="{{ route('car-brands.destroy', $br->id) }}" method="POST" onsubmit="return confirm('Yakin menghapus brand {{ $br->name }}? Pastikan data master brand ini sudah kosong.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 p-1.5 bg-red-50 hover:bg-red-100 rounded-md transition-colors inline-flex items-center" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="modal-manage-models" style="z-index: 9999;" class="fixed inset-0 hidden overflow-y-auto bg-gray-900 bg-opacity-50 backdrop-blur-sm">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl shadow-lg w-full max-w-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-800">Kelola Model <span class="text-[#C8102E]">{{ $activeBrand }}</span></h3>
                    <button type="button" onclick="document.getElementById('modal-manage-models').classList.add('hidden')" class="text-gray-400 hover:text-red-500 bg-white rounded-full p-1 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <div class="p-6 bg-white space-y-6">
                    <form action="{{ route('car-variants.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="brand" value="{{ $activeBrand }}">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Tambah Model Baru</label>
                        <div class="flex gap-2">
                            <input type="text" name="variant_name" required placeholder="Contoh: 8T, L5, JOLION..." class="block w-full border border-gray-300 rounded-lg shadow-sm focus:ring-[#C8102E] focus:border-[#C8102E] sm:text-sm px-3 py-2">
                            <button type="submit" class="bg-[#C8102E] text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-800 transition-colors whitespace-nowrap shadow-sm">
                                Tambah
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Model yang ditambahkan akan otomatis menjadi kolom pada tabel dan template CSV.</p>
                    </form>

                    <hr class="border-gray-200">

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-3">Daftar Model Saat Ini</label>
                        <div class="space-y-2 max-h-60 overflow-y-auto pr-2">
                            @forelse($dynamicHeaders as $header)
                                <div class="flex justify-between items-center bg-gray-50 p-3 rounded-lg border border-gray-200 shadow-sm">
                                    <span class="font-bold text-gray-800">{{ $header->variant_name }}</span>
                                    
                                    <form action="{{ route('car-variants.destroy', $header->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus model {{ $header->variant_name }}? Kolom ini akan hilang dari tabel.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 p-1.5 bg-red-50 hover:bg-red-100 rounded-md transition-colors inline-flex items-center" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            @empty
                                <div class="text-center text-sm text-gray-500 py-6 bg-gray-50 rounded-lg border border-gray-200 border-dashed">
                                    Belum ada model yang diatur. Silakan tambahkan di atas.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            function hideAlertAfterDelay(elementId, delay = 2000) {
                const el = document.getElementById(elementId);
                if (el) {
                    setTimeout(() => {
                        el.classList.add('opacity-0'); 
                        setTimeout(() => el.classList.add('hidden'), 500); 
                    }, delay);
                }
            }

            hideAlertAfterDelay('alert-success', 3000); 
            hideAlertAfterDelay('alert-error', 5000);

            const fileInput = document.getElementById('file-upload-input');
            const alertFile = document.getElementById('alert-file');
            const alertFileText = document.getElementById('alert-file-text');
            let fileTimeout; 

            if (fileInput && alertFile) {
                fileInput.addEventListener('change', function() {
                    if (this.files && this.files.length > 0) {
                        alertFileText.textContent = `File "${this.files[0].name}" siap diupload!`;
                        
                        alertFile.classList.remove('hidden', 'opacity-0');
                        alertFile.classList.add('flex');
                        
                        clearTimeout(fileTimeout);

                        fileTimeout = setTimeout(() => {
                            alertFile.classList.add('opacity-0');
                            setTimeout(() => {
                                alertFile.classList.add('hidden');
                                alertFile.classList.remove('flex');
                            }, 2000);
                        }, 8000);
                    }
                });
            }

            const filterForm = document.getElementById('filter-form');
            const btnReset = document.getElementById('btn-reset');
            const alertAction = document.getElementById('alert-action');
            const alertActionText = document.getElementById('alert-action-text');
            const alertActionIcon = alertAction ? alertAction.querySelector('svg') : null;

            const iconLoading = `<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>`;
            const iconSuccess = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>`;

            function processToSuccess(loadingMsg, successMsg, callback) {
                if(!alertAction || !alertActionText || !alertActionIcon) {
                    callback();
                    return;
                }

                alertAction.className = 'px-4 py-3 bg-indigo-50 text-indigo-700 rounded-lg border border-indigo-200 text-sm font-medium flex items-center transition-all duration-300';
                alertActionIcon.setAttribute('class', 'w-5 h-5 mr-2 text-indigo-500 animate-spin flex-shrink-0');
                alertActionIcon.innerHTML = iconLoading;
                alertActionText.textContent = loadingMsg;

                setTimeout(() => {
                    alertAction.className = 'px-4 py-3 bg-green-50 text-green-700 rounded-lg border border-green-200 text-sm font-medium flex items-center transition-all duration-300';
                    alertActionIcon.setAttribute('class', 'w-5 h-5 mr-2 text-green-500 flex-shrink-0');
                    alertActionIcon.innerHTML = iconSuccess;
                    alertActionText.textContent = successMsg;

                    setTimeout(() => {
                        callback();
                    }, 1000);
                    
                }, 1200); 
            }

            if (filterForm) {
                filterForm.addEventListener('submit', function(e) {
                    e.preventDefault(); 
                    const form = this;
                    processToSuccess(
                        'Menyaring data, mohon tunggu...', 
                        'Data berhasil disaring!', 
                        () => { form.submit(); }
                    );
                });
            }

            if (btnReset) {
                btnReset.addEventListener('click', function(e) {
                    e.preventDefault(); 
                    const href = this.getAttribute('href');
                    processToSuccess(
                        'Mereset filter, memuat ulang data...', 
                        'Filter berhasil direset!', 
                        () => { window.location.href = href; }
                    );
                });
            }

            // ==========================================
            // LOGIKA DROPDOWN TOMSELECT
            // ==========================================
            const stationSelect = document.getElementById('filter-station');
            const trolleySelect = document.getElementById('filter-trolley');
            const brandInput = document.querySelector('input[name="brand"]');

            if (stationSelect && trolleySelect) {
                
                // 1. Inisialisasi TomSelect untuk Station
                let tomStation = new TomSelect(stationSelect, {
                    create: false,
                    allowEmptyOption: true,
                    dropdownParent: 'body' // Paksa render dropdown bebas ke body, pasti ke bawah
                });

                // 2. Inisialisasi TomSelect untuk Trolley
                let tomTrolley = new TomSelect(trolleySelect, {
                    create: false,
                    allowEmptyOption: true,
                    dropdownParent: 'body' // Paksa render dropdown bebas ke body, pasti ke bawah
                });

                // 3. Event Listener ditaruh pada "tomStation"
                tomStation.on('change', function(value) {
                    const station = value;
                    const brand = brandInput ? brandInput.value : 'ORA';

                    // Tampilkan text loading
                    tomTrolley.clear();
                    tomTrolley.clearOptions();
                    tomTrolley.addOption({value: '', text: 'Loading data...'});
                    tomTrolley.setValue('');

                    fetch(`/data-master/get-trolleys?brand=${brand}&station=${station}`)
                        .then(response => response.json())
                        .then(data => {
                            tomTrolley.clear();
                            tomTrolley.clearOptions();
                            tomTrolley.addOption({value: '', text: '-- Semua Trolley --'});
                            
                            data.forEach(item => {
                                tomTrolley.addOption({
                                    value: item.nomor_trolley, 
                                    text: `${item.nomor_trolley} (${item.total_item} item)`
                                });
                            });
                            tomTrolley.setValue(''); // Reset nilai ke default
                        })
                        .catch(error => {
                            console.error('Terjadi kesalahan:', error);
                            tomTrolley.clearOptions();
                            tomTrolley.addOption({value: '', text: '-- Semua Trolley --'});
                        });
                });
            }
        });
    </script>
</x-app-layout>