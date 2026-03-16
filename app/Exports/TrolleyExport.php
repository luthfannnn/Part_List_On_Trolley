<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TrolleyExport implements FromView, ShouldAutoSize
{
    protected $dataTrolley, $station, $trolley, $brand;

    // Menangkap data dari Controller (tambah $brand disini)
    public function __construct($dataTrolley, $station, $trolley, $brand = 'ORA')
    {
        $this->dataTrolley = $dataTrolley;
        $this->station = $station;
        $this->trolley = $trolley;
        $this->brand = $brand;
    }

    public function view(): View
    {
        // Kita lempar $brand ke view export_excel
        return view('trolley.export_excel', [
            'dataTrolley' => $this->dataTrolley,
            'station' => $this->station,
            'trolley' => $this->trolley,
            'brand' => $this->brand
        ]);
    }
}