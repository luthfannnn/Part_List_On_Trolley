<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: false);
    }
}; ?>

<div class="flex min-h-screen">

    {{-- ================= LEFT SIDE (BRANDING) ================= --}}
    <div class="hidden lg:flex w-1/2 bg-[#C8102E] items-center justify-center text-white relative">

        <div class="text-center px-12">

            <div class="flex justify-center mb-14">
                <div class="bg-white py-8 px-14 rounded-2xl shadow-2xl flex items-center space-x-10">
                    <img src="{{ asset('images/logo_inchcape.jpg') }}" class="h-20 object-contain">
                    <div class="h-16 w-px bg-gray-300"></div>
                    <img src="{{ asset('images/logo_gwm.jpg') }}" class="h-20 object-contain">
                    <div class="h-16 w-px bg-gray-300"></div>
                    <img src="{{ asset('images/logo_indomobil.png') }}" class="h-20 object-contain">
                </div>
            </div>

            <h2 class="text-5xl font-bold mb-5">
                Part List on Trolley
            </h2>

            <p class="text-red-100 text-lg">
                PT Inchcape Indomobil Energi Baru
            </p>

            <div class="mt-6 mx-auto w-24 h-1 bg-white/40 rounded-full"></div>
        </div>

        <div class="absolute bottom-6 text-center w-full text-red-200 text-sm">
            &copy; {{ date('Y') }} Integrated Logistics 
        </div>
    </div>


    {{-- ================= RIGHT SIDE (LOGIN FORM) ================= --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-gray-100">

        <div class="w-full max-w-md">

            <div class="bg-white rounded-xl shadow-xl p-10 border border-gray-200">

                <div class="text-center mb-8">
                    <h3 class="text-3xl font-bold text-gray-800">Welcome Back</h3>
                    <p class="text-gray-500 mt-2 text-sm">
                        Silakan login untuk melanjutkan
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form wire:submit="login" class="space-y-6">

                    {{-- EMAIL --}}
                    <div>
                        <x-input-label for="email" :value="__('Email')" />

                        <div class="relative mt-1">
                            <input wire:model="form.email"
                                   id="email"
                                   type="email"
                                   class="w-full h-12 pl-12 pr-4 border border-gray-300 rounded-lg shadow-sm focus:border-[#C8102E] focus:ring-[#C8102E]"
                                   placeholder="user@company.co.id"
                                   required autofocus>

                            {{-- ICON EMAIL (FIXED) --}}
                            <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"
                                 fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M3 8l9 6 9-6M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"/>
                            </svg>
                        </div>

                        <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
                    </div>


                    {{-- PASSWORD --}}
                    <div>
                        <x-input-label for="password" :value="__('Password')" />

                        <div class="relative mt-1">
                            <input wire:model="form.password"
                                   id="password"
                                   type="password"
                                   class="w-full h-12 pl-12 pr-4 border border-gray-300 rounded-lg shadow-sm focus:border-[#C8102E] focus:ring-[#C8102E]"
                                   placeholder="Masukkan password"
                                   required>

                            {{-- ICON LOCK (MODERN) --}}
                            <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"
                                 fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <rect x="5" y="11" width="14" height="8" rx="2"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M8 11V7a4 4 0 118 0v4"/>
                            </svg>
                        </div>

                        <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
                    </div>


                    {{-- REMEMBER --}}
                    <div class="flex items-center justify-between">
                        <!-- <label class="flex items-center text-sm text-gray-600">
                            <input wire:model="form.remember"
                                   type="checkbox"
                                   class="rounded border-gray-300 text-[#C8102E] focus:ring-[#C8102E] mr-2">
                            Remember me
                        </label> -->

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="text-sm text-[#C8102E] hover:underline">
                                Daftar
                            </a>
                        @endif
                    </div>


                    {{-- BUTTON --}}
                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="w-full h-12 text-lg font-semibold text-white
                                   bg-[#C8102E] rounded-lg shadow-md
                                   hover:bg-[#A00D25] transition
                                   flex items-center justify-center gap-2">

                        <svg wire:loading class="animate-spin h-5 w-5"
                             viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="10"
                                    stroke="white" stroke-width="4"
                                    stroke-linecap="round"/>
                        </svg>

                        <span wire:loading.remove>
                            Login
                        </span>

                        <span wire:loading>
                            Memproses...
                        </span>
                    </button>

                </form>
            </div>

        </div>
    </div>

</div>