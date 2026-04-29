<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight tracking-tight">
                {{ __('Dashboard Overview') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- DATA QUALITY WARNING ALERT --}}
            @if($unassignedParts > 0)
            <div class="mb-6 bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-xl shadow-sm flex items-start gap-4 animate-pulse">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-amber-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div>
                    <h3 class="text-sm font-bold text-amber-800">Perhatian: Kualitas Data</h3>
                    <p class="text-sm text-amber-700 mt-1">Terdapat <strong>{{ $unassignedParts }} part</strong> yang belum memiliki assignment nomor trolley atau station. Harap periksa kembali pendataan barang.</p>
                </div>
            </div>
            @endif

            {{-- FILTER BRAND NAVIGASI --}}
            <div class="mb-6 border-b border-gray-200">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center">
                    <li class="mr-2">
                        <a href="{{ route('dashboard') }}" 
                           class="inline-block p-4 border-b-2 rounded-t-lg {{ !$activeBrand ? 'text-[#00A7E1] border-[#00A7E1] active' : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">
                            Semua Kendaraan
                        </a>
                    </li>
                    @foreach($brands as $br)
                    <li class="mr-2">
                        <a href="{{ route('dashboard', ['brand' => $br->name]) }}" 
                           class="inline-block p-4 border-b-2 rounded-t-lg {{ $activeBrand == $br->name ? 'text-[#00A7E1] border-[#00A7E1] active' : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">
                            {{ $br->name }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- STATS CARDS --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                
                {{-- CARD TOTAL PARTS --}}
                <div class="group relative overflow-hidden bg-white p-6 rounded-2xl shadow-sm border border-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:border-sky-200">
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-sky-50 rounded-full blur-2xl opacity-60 group-hover:bg-sky-100 transition-colors duration-500"></div>
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-[#00A7E1] to-sky-400"></div>
                    <div class="relative z-10 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Total Parts</p>
                            <h3 class="text-4xl font-black text-gray-900 tracking-tight">{{ number_format($totalParts) }}</h3>
                        </div>
                        <div class="p-3 bg-sky-50 rounded-2xl border border-sky-100 shadow-sm transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-[#00A7E1]" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M18.5 7h-13c-1.4 0-2.6.9-2.9 2.2L1.1 14.7c-.1.3-.1.6-.1 1V20c0 .6.4 1 1 1h1.5c.6 0 1-.4 1-1v-1h15v1c0 .6.4 1 1 1H22c.6 0 1-.4 1-1v-4.3c0-.3 0-.6-.1-1l-1.5-5.5C21.1 7.9 19.9 7 18.5 7zm-12.2 2h11.4l.8 3H5.5l.8-3zm-1.8 7.5c-.8 0-1.5-.7-1.5-1.5s.7-1.5 1.5-1.5 1.5.7 1.5 1.5-.7 1.5-1.5 1.5zm15 0c-.8 0-1.5-.7-1.5-1.5s.7-1.5 1.5-1.5 1.5.7 1.5 1.5-.7 1.5-1.5 1.5z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- CARD TROLLEY --}}
                <div class="group relative overflow-hidden bg-white p-6 rounded-2xl shadow-sm border border-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:border-blue-200">
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-50 rounded-full blur-2xl opacity-60 group-hover:bg-blue-100 transition-colors duration-500"></div>
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-600 to-blue-400"></div>
                    <div class="relative z-10 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Active Trolleys</p>
                            <h3 class="text-4xl font-black text-gray-900 tracking-tight">{{ number_format($totalTrolley) }}</h3>
                        </div>
                        <div class="p-3 bg-blue-50 rounded-2xl border border-blue-100 shadow-sm transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- CARD STATION --}}
                <div class="group relative overflow-hidden bg-white p-6 rounded-2xl shadow-sm border border-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:border-emerald-200">
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-emerald-50 rounded-full blur-2xl opacity-60 group-hover:bg-emerald-100 transition-colors duration-500"></div>
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-600 to-emerald-400"></div>
                    <div class="relative z-10 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Work Stations</p>
                            <h3 class="text-4xl font-black text-gray-900 tracking-tight">{{ number_format($totalStation) }}</h3>
                        </div>
                        <div class="p-3 bg-emerald-50 rounded-2xl border border-emerald-100 shadow-sm transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1v1H9V7zm5 0h1v1h-1V7zm-5 4h1v1H9v-1zm5 0h1v1h-1v-1zm-3 4h2a1 1 0 011 1v4h-4v-4a1 1 0 011-1z" />
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ROW 1: BRAND DISTRIBUTION & RECENT ACTIVITY --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                
                {{-- LEFT: BRAND DISTRIBUTION ANALYSIS --}}
                <div class="lg:col-span-2 bg-white p-8 rounded-3xl shadow-sm border border-gray-100 h-full">
                    <div class="flex items-center justify-between mb-8 border-b border-gray-50 pb-4">
                        <h4 class="font-bold text-lg text-gray-800">Brand Distribution Analysis</h4>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                        <div class="h-64 relative flex justify-center">
                            @if(count($brandDistribution) > 0)
                                <canvas id="brandChart"></canvas>
                            @else
                                <p class="text-gray-400 mt-20 text-sm">Tidak ada data part</p>
                            @endif
                        </div>
                        <div class="space-y-4 max-h-64 overflow-y-auto pr-2">
                            @php
                                $hexColors = ['#D3D3D3', '#01AAB5', '#FF7A3D', '#059669', '#D97706'];
                                $idx = 0;
                                $grandTotalAllBrands = array_sum($brandDistribution);
                            @endphp

                            @forelse($brandDistribution as $brName => $brTotal)
                                @php
                                    $percentage = $grandTotalAllBrands > 0 ? number_format(($brTotal / $grandTotalAllBrands) * 100, 1) : 0;
                                    $currentColor = $hexColors[$idx % count($hexColors)];
                                @endphp

                                <div class="p-4 rounded-2xl bg-white border border-gray-100 shadow-sm transition-all hover:shadow-md">
                                    <div class="flex justify-between items-center mb-3">
                                        <div class="flex items-center gap-2">
                                            <span class="w-3 h-3 rounded-full" style="background-color: {{ $currentColor }}"></span>
                                            <span class="text-sm font-bold text-gray-700">{{ $brName }}</span>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-sm font-black text-gray-800">{{ $percentage }}%</span>
                                            <span class="text-xs text-gray-400 block">{{ number_format($brTotal) }} Parts</span>
                                        </div>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-2 overflow-hidden">
                                        <div class="h-2 rounded-full transition-all duration-1000" 
                                             style="width: {{ $percentage }}%; background-color: {{ $currentColor }};">
                                        </div>
                                    </div>
                                </div>
                                @php $idx++; @endphp
                            @empty
                                <p class="text-gray-400 text-sm">Belum ada part yang diinput.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- RIGHT: RECENT ACTIVITY --}}
<div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 h-full flex flex-col">
    <div class="flex items-center justify-between mb-8 border-b border-gray-50 pb-4">
        <h4 class="font-bold text-gray-800 uppercase tracking-widest text-sm">Recent Activity</h4>
        
        {{-- FILTER DROPDOWN --}}
        <select id="activityFilter" class="text-xs border-gray-200 text-gray-600 rounded-lg shadow-sm focus:ring-[#00A7E1] focus:border-[#00A7E1] py-1.5 pl-3 pr-8">
            <option value="all">Semua Aktivitas</option>
            <option value="create">Part Baru</option>
            <option value="edit">Part Diupdate</option>
            <option value="delete">Part Dihapus</option>
        </select>
    </div>
    
    <div class="flow-root flex-grow overflow-y-auto max-h-80 pr-2">
        <ul role="list" class="-mb-8" id="activityList">
            @forelse($recentActivities as $index => $activity)
            @php
                $activity_type = 'edit';

                if (str_contains($activity->field, 'created')) {
                    $activity_type = 'create';
                } elseif (str_contains($activity->field, 'deleted')) {
                    $activity_type = 'delete';
                }

                
                $iconBg = match($activity_type) {
                    'create' => 'bg-green-50 text-emerald-500',
                    'delete' => 'bg-red-50 text-red-500',
                    default => 'bg-yellow-50 text-yellow-500',
                };

                $actionText = match($activity_type) {
                    'create' => 'New Part',
                    'delete' => 'Deleted Part',
                    default => 'Updated Part',
                };

                $timeDisplay = $activity->created_at->diffForHumans();

               
                $iconSvg = match($activity_type) {
                    'create' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />',
                    'delete' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />',
                    default => '<path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />',
                };
            @endphp
            
            <li class="activity-item transition-all duration-300" data-type="{{ $activity_type }}">
                <div class="relative pb-8">
                    @if($index !== count($recentActivities) - 1)
                        <span class="absolute top-5 left-5 -ml-px h-full w-[2px] bg-gray-100" aria-hidden="true"></span>
                    @endif
                    
                    <div class="relative flex space-x-4 items-start group">
                        <div class="relative flex-shrink-0">
                            {{-- Icon --}}
                            <span class="h-10 w-10 rounded-full flex items-center justify-center ring-4 ring-white shadow-sm {{ $iconBg }} transition-transform duration-300 group-hover:scale-110">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    {!! $iconSvg !!}
                                </svg>
                            </span>
                        </div>
                        
                        <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                            <div class="min-w-0 flex-1">
                                {{-- Header (Action Text & Time) --}}
                                <div class="flex items-center gap-2 mb-1">
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">{{ $actionText }}</p>
                                    <span class="text-xs text-gray-300">•</span>
                                    <p class="whitespace-nowrap text-xs font-medium text-gray-400">{{ $timeDisplay }}</p>
                                </div>
                                
                                @php
                                    $niceField = match(true) {
                                        str_starts_with($activity->field, 'model_') => 'Model ' . strtoupper(str_replace('model_', '', $activity->field)),
                                        $activity->field === 'nomor_trolley' => 'Trolley',
                                        $activity->field === 'adjust_working_station' => 'Station',
                                        default => ucwords(str_replace('_', ' ', $activity->field))
                                    };
                                @endphp

                                {{-- Main Info (Part Number & Brand) --}}
                                <p class="text-sm font-bold text-gray-900 leading-tight mt-1">
                                    {{ optional($activity->masterData)->part_number ?? '-' }}
                                    <span class="text-gray-400 text-xs font-medium">
                                        ({{ optional($activity->masterData)->car_brand ?? '-' }})
                                    </span>
                                </p>

                                <p class="text-xs text-gray-500 leading-snug">
                                    {{ optional($activity->masterData)->part_name ?? '-' }}
                                </p>

                                {{-- Field Changed & Values --}}
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $niceField }}
                                </p>

                                <p class="text-sm font-medium">
                                    <span class="text-red-500">
                                        {{ $activity->old_value ?? '-' }}
                                    </span>

                                    <span class="text-gray-400 mx-1">→</span>

                                    <span class="text-green-600 font-semibold">
                                        {{ $activity->new_value ?? '-' }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
            @empty
            <div class="text-center py-6">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-50 text-gray-400 mb-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-sm text-gray-500 italic">Belum ada aktivitas tercatat.</p>
            </div>
            @endforelse

            {{-- EMPTY FILTER RESULT --}}
            <div id="noFilterResult" class="text-center py-6 hidden">
                <p class="text-sm text-gray-500 italic">Tidak ada aktivitas untuk kategori ini.</p>
            </div>
        </ul>
    </div>
</div>
</div>

            {{-- ROW 2: ADVANCED ANALYTICS --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                
                {{-- STATION DISTRIBUTION (Bar Chart) --}}
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <h4 class="font-bold text-gray-800 mb-6 border-b border-gray-50 pb-4">Top 5 Stations (Part Load)</h4>
                    <div class="h-64 relative flex justify-center">
                        @if(count($stationData) > 0)
                            <canvas id="stationChart"></canvas>
                        @else
                            <p class="text-gray-400 mt-20 text-sm">Tidak ada data station</p>
                        @endif
                    </div>
                </div>

                {{-- TOP TROLLEYS (List View) --}}
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <h4 class="font-bold text-gray-800 mb-6 border-b border-gray-50 pb-4">Trolleys with Most Parts</h4>
                    <div class="space-y-4">
                        @forelse($topTrolleys as $trolley)
                        <div class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 transition-colors border border-transparent hover:border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 font-bold text-xs">
                                    #{{ $loop->iteration }}
                                </div>
                                <div>
                                    <h5 class="font-bold text-sm text-gray-800">{{ $trolley->trolley }}</h5>
                                    <p class="text-xs text-gray-500">Trolley ID</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-0.5 rounded-full">{{ $trolley->total }} Parts</span>
                            </div>
                        </div>
                        @empty
                        <p class="text-sm text-gray-500 italic text-center mt-10">Belum ada data trolley.</p>
                        @endforelse
                    </div>
                </div>

                {{-- PACKAGING DISTRIBUTION (Pie/Doughnut Chart) --}}
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <h4 class="font-bold text-gray-800 mb-6 border-b border-gray-50 pb-4"> Type</h4>
                    <div class="h-64 relative flex justify-center">
                        @if(count($packagingData) > 0)
                            <canvas id="packagingChart"></canvas>
                        @else
                            <p class="text-gray-400 mt-20 text-sm">Tidak ada data packaging</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ROW 3: STATION & TROLLEY MAPPING --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 mb-8">
                <div class="flex items-center justify-between mb-8 pb-4 border-b border-gray-100">
                    <div>
                        <h4 class="font-bold text-xl text-gray-800">Station & Trolley Mapping</h4>
                        <p class="text-sm text-gray-500 mt-1">Daftar alokasi trolley dikelompokkan berdasarkan area lini produksi.</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @forelse($stationTrolleys as $categoryName => $stations)
                    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition-all">
                        <div class="flex items-center gap-3 mb-5 border-b border-gray-50 pb-3">
                            <div class="h-5 w-1.5 bg-[#00A7E1] rounded-full"></div>
                            <h5 class="font-extrabold text-gray-800 text-sm uppercase tracking-wider">{{ $categoryName }}</h5>
                        </div>

                        <div class="flex flex-col gap-3">
                            @foreach($stations as $station => $trolleys)
                                <div class="bg-gray-50/70 border border-gray-200 rounded-xl p-4 hover:border-blue-400 hover:bg-blue-50/30 transition-all duration-300 flex flex-col group">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-8 h-8 rounded-lg bg-white border border-gray-100 text-blue-600 flex items-center justify-center font-bold shrink-0 shadow-sm group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                        </div>
                                        <h5 class="font-bold text-gray-800 text-sm leading-snug group-hover:text-blue-700 transition-colors">{{ $station }}</h5>
                                    </div>

                                    @php
                                        $btCount = $trolleys->filter(fn($t) => str_contains($t->nomor_trolley, 'BT'))->count();
                                        $ftCount = $trolleys->filter(fn($t) => str_contains($t->nomor_trolley, 'FT'))->count();
                                        $srCount = $trolleys->filter(fn($t) => str_contains($t->nomor_trolley, 'SR'))->count();
                                    @endphp

                                    <div class="flex flex-wrap gap-1.5 mt-auto">
                                        @if($btCount > 0)
                                            <span class="px-2 py-1 bg-sky-50 text-sky-600 text-[10px] font-bold rounded border border-sky-100">{{ $btCount }} Big Trolley</span>
                                        @endif
                                        @if($ftCount > 0)
                                            <span class="px-2 py-1 bg-indigo-50 text-indigo-600 text-[10px] font-bold rounded border border-indigo-100">{{ $ftCount }} Flat Trolley</span>
                                        @endif
                                        @if($srCount > 0)
                                            <span class="px-2 py-1 bg-purple-50 text-purple-600 text-[10px] font-bold rounded border border-purple-100">{{ $srCount }} Special Rack</span>
                                        @endif
                                        @if($btCount == 0 && $ftCount == 0 && $srCount == 0)
                                            <span class="px-2 py-1 bg-gray-50 text-gray-500 text-[10px] font-bold rounded border border-gray-200">{{ count($trolleys) }} General Trolley</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @empty
                        <div class="col-span-full py-12 flex flex-col items-center justify-center text-gray-400">
                            <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <p class="text-sm font-medium">Belum ada mapping antara Station dan Trolley.</p>
                        </div>
                    @endforelse
                </div>
            </div>

    {{-- CHART.JS & FILTER SCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            const filterSelect = document.getElementById('activityFilter');
            const activityItems = document.querySelectorAll('.activity-item');
            const noFilterResult = document.getElementById('noFilterResult');

            if(filterSelect) {
                filterSelect.addEventListener('change', function() {
                    const selectedType = this.value;
                    let visibleCount = 0;

                    activityItems.forEach(item => {
                        if (selectedType === 'all' || item.getAttribute('data-type') === selectedType) {
                            item.style.display = 'block';
                            visibleCount++;
                        } else {
                            item.style.display = 'none';
                        }
                    });

                    if (visibleCount === 0 && activityItems.length > 0) {
                        noFilterResult.classList.remove('hidden');
                    } else {
                        noFilterResult.classList.add('hidden');
                    }
                });
            }

            
            Chart.defaults.font.family = "'Nunito', 'Helvetica Neue', 'Helvetica', 'Arial', sans-serif";
            Chart.defaults.color = '#6B7280';

            
            @if(count($brandDistribution) > 0)
                const brandLabels = {!! json_encode(array_keys($brandDistribution)) !!};
                const brandValues = {!! json_encode(array_values($brandDistribution)) !!};
                
                const brandCtx = document.getElementById('brandChart').getContext('2d');
                new Chart(brandCtx, {
                    type: 'doughnut',
                    data: {
                        labels: brandLabels,
                        datasets: [{
                            data: brandValues,
                            backgroundColor: ['#D3D3D3', '#01AAB5', '#FF7A3D', '#059669', '#D97706'], 
                            hoverOffset: 10,
                            borderWidth: 0,
                            cutout: '75%'
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }, 
                            tooltip: {
                                backgroundColor: 'rgba(255, 255, 255, 0.9)', titleColor: '#1F2937', bodyColor: '#1F2937',
                                borderColor: '#F3F4F6', borderWidth: 1, padding: 12, usePointStyle: true,
                            }
                        }
                    }
                });
            @endif

            
            @if(count($stationData) > 0)
                const stationLabels = @json($stationData->pluck('station'));
                const stationValues = @json($stationData->pluck('total'));
                
                const stationCtx = document.getElementById('stationChart').getContext('2d');
                new Chart(stationCtx, {
                    type: 'bar',
                    data: {
                        labels: stationLabels,
                        datasets: [{
                            label: 'Total Parts',
                            data: stationValues,
                            backgroundColor: '#3B82F6', 
                            borderRadius: 6,
                            barThickness: 24
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(255, 255, 255, 0.9)', titleColor: '#1F2937', bodyColor: '#3B82F6',
                                borderColor: '#E5E7EB', borderWidth: 1, padding: 10
                            }
                        },
                        scales: {
                            y: { beginAtZero: true, grid: { color: '#F3F4F6' }, border: { display: false } },
                            x: { 
                                grid: { display: false }, border: { display: false },
                                ticks: {
                                    callback: function(value) {
                                        let label = this.getLabelForValue(value);
                                        if (label.length > 10) return label.substr(0, 10) + '...';
                                        return label;
                                    }
                                }
                            }
                        }
                    }
                });
            @endif

            
            @if(count($packagingData) > 0)
                const packLabels = @json($packagingData->pluck('packaging_type'));
                const packValues = @json($packagingData->pluck('total'));
                
                const packCtx = document.getElementById('packagingChart').getContext('2d');
                new Chart(packCtx, {
                    type: 'pie',
                    data: {
                        labels: packLabels,
                        datasets: [{
                            data: packValues,
                            backgroundColor: ['#10B981', '#F59E0B', '#8B5CF6', '#EC4899', '#64748B', '#3B82F6'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'right', labels: { usePointStyle: true, boxWidth: 8, font: { size: 11 } } }
                        }
                    }
                });
            @endif
        });
    </script>
</x-app-layout>