<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Inventory System') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900" x-data="{ sidebarOpen: false }">
        
        <div class="flex min-h-screen">
            
            {{-- MOBILE SIDEBAR (Alpine.js) --}}
            <div x-show="sidebarOpen" class="relative z-50 md:hidden" role="dialog" aria-modal="true" style="display: none;">
                <div x-show="sidebarOpen" 
                     x-transition:enter="transition-opacity ease-linear duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition-opacity ease-linear duration-300"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-gray-900/80" 
                     @click="sidebarOpen = false"></div>

                <div class="fixed inset-0 flex">
                    <div x-show="sidebarOpen" 
                         x-transition:enter="transition ease-in-out duration-300 transform"
                         x-transition:enter-start="-translate-x-full"
                         x-transition:enter-end="translate-x-0"
                         x-transition:leave="transition ease-in-out duration-300 transform"
                         x-transition:leave-start="translate-x-0"
                         x-transition:leave-end="-translate-x-full"
                         class="relative mr-16 flex w-full max-w-xs flex-1">
                        
                        <div class="absolute left-full top-0 flex w-16 justify-center pt-5">
                            <button type="button" class="-m-2.5 p-2.5" @click="sidebarOpen = false">
                                <span class="sr-only">Close sidebar</span>
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-white px-6 pb-4 shadow-xl">
                            <div class="h-auto py-6 flex flex-col items-center justify-center border-b border-gray-100 bg-white">
                                <img src="{{ asset('images/logo_gwm.jpg') }}" alt="GWM" class="h-14 w-auto object-contain mb-2">
                                <div class="text-center">
                                    <span class="text-[10px] text-gray-400 font-bold tracking-[0.3em] uppercase">Part List Trolley</span>
                                </div>
                            </div>
                            <nav class="flex flex-1 flex-col space-y-2">
                                <a href="{{ route('dashboard') }}" wire:navigate class="group flex items-center px-4 py-3.5 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-[#C8102E] text-white' : 'text-gray-500 hover:bg-red-50 hover:text-[#C8102E]' }}">
                                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-gray-400 group-hover:text-[#C8102E]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                                    Dashboard
                                </a>
                                
                                {{-- Menu Data Master (Mobile) --}}
                                <a href="{{ route('data-master.index') }}" class="group flex items-center px-4 py-3.5 rounded-xl {{ request()->routeIs('data-master.*') ? 'bg-[#C8102E] text-white' : 'text-gray-500 hover:bg-red-50 hover:text-[#C8102E]' }}">
                                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('data-master.*') ? 'text-white' : 'text-gray-400 group-hover:text-[#C8102E]' }}" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm4.707 3.707a1 1 0 00-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L8.414 9H10a3 3 0 013 3v1a1 1 0 102 0v-1a5 5 0 00-5-5H8.414l1.293-1.293z" clip-rule="evenodd" />
                                    </svg>
                                    Data Master
                                </a>

                                {{-- Menu Manajemen Trolley (Mobile) --}}
                                <a href="{{ route('trolley.index') }}" class="group flex items-center px-4 py-3.5 rounded-xl {{ request()->routeIs('trolley.*') ? 'bg-[#C8102E] text-white' : 'text-gray-500 hover:bg-red-50 hover:text-[#C8102E]' }}">
                                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('trolley.*') ? 'text-white' : 'text-gray-400 group-hover:text-[#C8102E]' }}" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />
                                    </svg>
                                    Manajemen Trolley
                                </a>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            {{-- DESKTOP SIDEBAR --}}
            <aside class="w-64 bg-white text-gray-800 hidden md:flex flex-col shadow-sm border-r border-gray-200 flex-shrink-0 relative z-20">
                <div class="h-auto py-6 flex flex-col items-center justify-center border-b border-gray-100 bg-white">
                    <img src="{{ asset('images/logo_gwm.jpg') }}" alt="GWM" class="h-16 w-auto object-contain mb-2 hover:scale-105 transition-transform duration-300">
                    <div class="text-center">
                        <span class="text-[10px] text-gray-400 font-bold tracking-[0.3em] uppercase">Part List Trolley</span>
                    </div>
                </div>

                <nav class="flex-1 mt-3 px-3 space-y-2">
                    <a href="{{ route('dashboard') }}" wire:navigate class="group flex items-center px-4 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-[#C8102E] text-white shadow-md shadow-red-200' : 'text-gray-500 hover:bg-red-50 hover:text-[#C8102E]' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-gray-400 group-hover:text-[#C8102E]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        Dashboard
                    </a>

                    {{-- Menu Data Master (Desktop) --}}
                    <a href="{{ route('data-master.index') }}" class="group flex items-center px-4 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('data-master.*') ? 'bg-[#C8102E] text-white shadow-md shadow-red-200' : 'text-gray-500 hover:bg-red-50 hover:text-[#C8102E]' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('data-master.*') ? 'text-white' : 'text-gray-400 group-hover:text-[#C8102E]' }}" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm4.707 3.707a1 1 0 00-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L8.414 9H10a3 3 0 013 3v1a1 1 0 102 0v-1a5 5 0 00-5-5H8.414l1.293-1.293z" clip-rule="evenodd" />
                        </svg>
                        Data Master
                    </a>

                    {{-- Menu Manajemen Trolley (Desktop) --}}
                    <a href="{{ route('trolley.index') }}" class="group flex items-center px-4 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('trolley.*') ? 'bg-[#C8102E] text-white shadow-md shadow-red-200' : 'text-gray-500 hover:bg-red-50 hover:text-[#C8102E]' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('trolley.*') ? 'text-white' : 'text-gray-400 group-hover:text-[#C8102E]' }}" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />
                        </svg>
                        Manajemen Trolley
                    </a>
                </nav>

                <div class="p-5 border-t border-gray-100 bg-gray-50">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-[#C8102E] font-bold shadow-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="ml-3 overflow-hidden">
                            <p class="text-sm font-bold text-gray-800 truncate">{{ Auth::user()->name }}</p>
                            <div class="flex items-center mt-0.5">
                                <div class="w-2 h-2 rounded-full bg-green-500 mr-1.5 animate-pulse"></div>
                                <p class="text-[10px] text-gray-500 uppercase tracking-wide">Online</p>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- MAIN CONTENT AREA --}}
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
                
                {{-- HEADER NAV --}}
                <header class="bg-white/80 backdrop-blur-md sticky top-0 z-30 h-20 flex items-center justify-between px-4 sm:px-8 border-b border-gray-200 shadow-sm transition-all duration-200">
                    
                    <div class="flex items-center">
                        <button @click="sidebarOpen = true" type="button" class="-ml-2 mr-2 p-2 text-gray-600 hover:text-[#C8102E] md:hidden focus:outline-none">
                            <span class="sr-only">Open sidebar</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>

                        {{-- Page Heading (Ditarik dari view) --}}
                        @if (isset($header))
                            <div class="text-lg sm:text-2xl font-bold text-gray-800 tracking-tight truncate">
                                {{ $header }}
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center space-x-3 sm:space-x-6">
                        <!-- <div class="hidden md:flex items-center bg-gray-100 rounded-full px-4 py-2 border border-transparent focus-within:border-red-300 focus-within:bg-white transition-all">
                            <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <input type="text" placeholder="Search SKU..." class="bg-transparent border-none text-sm w-48 focus:ring-0 placeholder-gray-400 text-gray-700">
                        </div> -->

                        <div class="hidden md:block h-8 w-px bg-gray-200"></div>

                        <!-- <button class="relative p-2 text-gray-400 hover:text-gray-600 transition-colors rounded-full hover:bg-gray-100">
                            <span class="absolute top-2 right-2.5 block h-2.5 w-2.5 rounded-full bg-[#C8102E] ring-2 ring-white animate-pulse"></span>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        </button> -->

                        {{-- Form Log Out --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" 
                               class="flex items-center px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-200 hover:bg-red-50 hover:text-[#C8102E] hover:border-red-200 rounded-lg transition-all cursor-pointer">
                                <svg class="w-4 h-4 md:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                <span class="hidden md:inline">Log Out</span>
                            </a>
                        </form>
                    </div>
                </header>

                {{-- KONTEN UTAMA (Tempat halaman Dashboard di-inject) --}}
                <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-4 sm:p-8">
                    {{ $slot }}
                </main>

            </div>
        </div>
    </body>
</html>