<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: false);
    }
}; ?>

<div class="flex min-h-screen">

    {{-- ================= LEFT SIDE (BRANDING) ================= --}}
    <div class="hidden lg:flex w-1/2 bg-[#00A7E1] items-center justify-center text-white relative">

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

            <p class="text-sky-100 text-lg">
                PT Inchcape Indomobil Energi Baru
            </p>

            <div class="mt-6 mx-auto w-24 h-1 bg-white/40 rounded-full"></div>
        </div>

        <div class="absolute bottom-6 text-center w-full text-sky-200 text-sm">
            &copy; {{ date('Y') }} Integrated Logistics System
        </div>
    </div>


    {{-- ================= RIGHT SIDE (REGISTER FORM) ================= --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-gray-100">

        <div class="w-full max-w-md">

            <div class="bg-white rounded-xl shadow-xl p-10 border border-gray-200">

                <div class="text-center mb-8">
                    <h3 class="text-3xl font-bold text-gray-800">Buat Akun Baru</h3>
                    <p class="text-gray-500 mt-2 text-sm">
                        Silakan isi data untuk membuat akun
                    </p>
                </div>

                <form wire:submit="register" class="space-y-6">

                    {{-- NAME --}}
                    <div>
                        <x-input-label for="name" :value="__('Nama')" />

                        <div class="relative mt-1">
                            <input wire:model="name"
                                   id="name"
                                   type="text"
                                   class="w-full h-12 pl-12 pr-4 border border-gray-300 rounded-lg shadow-sm focus:border-[#00A7E1] focus:ring-[#00A7E1]"
                                   placeholder="Nama lengkap"
                                   required autofocus>

                            {{-- Icon User --}}
                            <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"
                                 fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M16 14a4 4 0 10-8 0m8 0a4 4 0 01-8 0m8 0v1a2 2 0 01-2 2H10a2 2 0 01-2-2v-1"/>
                            </svg>
                        </div>

                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>


                    {{-- EMAIL --}}
                    <div>
                        <x-input-label for="email" :value="__('Email')" />

                        <div class="relative mt-1">
                            <input wire:model="email"
                                   id="email"
                                   type="email"
                                   class="w-full h-12 pl-12 pr-4 border border-gray-300 rounded-lg shadow-sm focus:border-[#00A7E1] focus:ring-[#00A7E1]"
                                   placeholder="user@company.co.id"
                                   required>

                            <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"
                                 fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M3 8l9 6 9-6M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"/>
                            </svg>
                        </div>

                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>


                    {{-- PASSWORD --}}
                    <div>
                        <x-input-label for="password" :value="__('Password')" />

                        <div class="relative mt-1">
                            <input wire:model="password"
                                   id="password"
                                   type="password"
                                   class="w-full h-12 pl-12 pr-4 border border-gray-300 rounded-lg shadow-sm focus:border-[#00A7E1] focus:ring-[#00A7E1]"
                                   placeholder="Masukkan password"
                                   required>

                            <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"
                                 fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <rect x="5" y="11" width="14" height="8" rx="2"/>
                                <path d="M8 11V7a4 4 0 118 0v4"/>
                            </svg>
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>


                    {{-- CONFIRM PASSWORD --}}
                    <div>
                        <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />

                        <div class="relative mt-1">
                            <input wire:model="password_confirmation"
                                   id="password_confirmation"
                                   type="password"
                                   class="w-full h-12 pl-12 pr-4 border border-gray-300 rounded-lg shadow-sm focus:border-[#00A7E1] focus:ring-[#00A7E1]"
                                   placeholder="Ulangi password"
                                   required>

                            <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"
                                 fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <rect x="5" y="11" width="14" height="8" rx="2"/>
                                <path d="M8 11V7a4 4 0 118 0v4"/>
                            </svg>
                        </div>

                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>


                    {{-- ACTION --}}
                    <div class="flex items-center justify-between pt-2">
                        <a href="{{ route('login') }}"
                           wire:navigate
                           class="text-sm text-[#00A7E1] hover:underline">
                            Sudah punya akun?
                        </a>
                    </div>


                    {{-- BUTTON --}}
                    <button type="submit"
                            class="w-full h-12 text-lg font-semibold text-white
                                   bg-[#00A7E1] rounded-lg shadow-md
                                   hover:bg-[#0082B0] transition">
                        Daftar
                    </button>

                </form>
            </div>

        </div>
    </div>

</div>