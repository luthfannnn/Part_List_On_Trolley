<?php

namespace App\Providers;

use Native\Laravel\Facades\Window;
use Native\Laravel\Contracts\ProvidesPhpIni;

class NativeAppServiceProvider implements ProvidesPhpIni
{
    /**
     * Executed once the native application has been booted.
     * Use this method to open windows, register global shortcuts, etc.
     */
    public function boot(): void
    {
        Window::open()
            ->title('Part List Trolley') // Judul aplikasimu
            ->maximized(); // <-- Pakai 'd' di belakang, dan hapus width/height
    }

    /**
     * Return an array of php.ini directives to be set.
     */
    public function phpIni(): array
    {
        return [
            // Kita paksa tulis satu-satu dengan format yang berbeda agar tidak saling timpa
            'extension' => 'xml', 
            'extension=xmlwriter' => '',
            'extension=zip' => '',
            'extension=gd' => '',
        ];
    }
}
