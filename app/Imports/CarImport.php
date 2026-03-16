<?php

namespace App\Imports;

use App\Models\MasterData;
use App\Models\CarVariant;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use Illuminate\Support\Facades\Auth; // <-- Pastikan class Auth di-import

class CarImport implements ToModel, WithCustomCsvSettings
{
    private $carBrand;
    private $delimiter; 
    private $isHeaderValidated = false; 
    private $dynamicHeaders = [];
    private $expectedHeaders = [];

    // TANGKAP $delimiter DARI CONTROLLER
    public function __construct($carBrand = 'ORA', $delimiter = ';')
    {
        $this->carBrand = $carBrand;
        $this->delimiter = $delimiter;
        
        $this->dynamicHeaders = CarVariant::where('brand', $carBrand)->pluck('variant_name')->toArray();
    }

    public function model(array $row)
    {
        if (!$this->isHeaderValidated) {
            
            $columnsStart = [
                'part_number', 'part_name_china', 'part_name', 'w', 'l', 'h', 'snp',
                'line_side_capacity', 'part_category', 'packaging', 'model', 'co_unq',
                'color_code', 'color_name', 'handling_method', 'supply_method', 'usage_qty'
            ];
            
            $columnsEnd = [
                'multi_usage_station', 'adjust_working_station', 'nomor_trolley', 'rack',
                'packaging_type', 'box_qty'
            ];

            $this->expectedHeaders = array_merge($columnsStart, $this->dynamicHeaders, $columnsEnd);

            foreach ($this->expectedHeaders as $index => $expectedColumn) {
                $actualColumn = trim($row[$index] ?? ''); 
                
                if (strtolower($actualColumn) !== strtolower($expectedColumn)) {
                    throw new \Exception("Format file tidak sesuai! Kolom yang diharapkan: '{$expectedColumn}', tapi ditemukan: '{$actualColumn}'. Mohon sesuaikan dengan template CSV.");
                }
            }

            $this->isHeaderValidated = true;
            return null; 
        }

        if (!isset($row[0]) || trim($row[0]) === '') {
            return null;
        }

        $startDynamicIndex = 17; 
        $endDynamicIndex = $startDynamicIndex + count($this->dynamicHeaders);

        $modelUsages = [];
        foreach ($this->dynamicHeaders as $i => $variantName) {
            $val = trim($row[$startDynamicIndex + $i] ?? '');
            $modelUsages[$variantName] = (is_numeric($val)) ? (int)$val : ($val === '' ? '-' : $val);
        }

        $w = $row[3] ?? '';
        $l = $row[4] ?? '';
        $h = $row[5] ?? '';
        $packaging_size = ($w != '' || $l != '' || $h != '') ? "{$w} x {$l} x {$h}" : null;

        $idx = $endDynamicIndex; 

        return new MasterData([
            'user_id'                => Auth::id(), // <-- TAMBAHKAN INI! Supaya data yg masuk ada KTP-nya
            'car_brand'              => $this->carBrand, 
            'part_number'            => $row[0],
            'part_name_china'        => $row[1],
            'part_name'              => $row[2],
            'packaging_size'         => $packaging_size, 
            'snp'                    => $row[6],
            'line_side_capacity'     => $row[7],
            'part_category'          => $row[8],
            'packaging'              => $row[9], 
            'model'                  => $row[10],
            'co_unq'                 => $row[11],
            'color_code'             => $row[12],
            'color_name'             => $row[13],
            'handling_method'        => $row[14], 
            'supply_method'          => $row[15],
            'usage_qty'              => $row[16],
            'model_usages'           => $modelUsages,
            'multi_usage_station'    => $row[$idx++] ?? null,
            'adjust_working_station' => $row[$idx++] ?? null,
            'nomor_trolley'          => $row[$idx++] ?? null,
            'rack'                   => $row[$idx++] ?? null,
            'packaging_type'         => $row[$idx++] ?? null,
            'box_qty'                => $row[$idx++] ?? null,
        ]);
    }

    // ==========================================================
    // PAKAI DELIMITER DINAMIS YANG DIDETEKSI CONTROLLER
    // ==========================================================
    public function getCsvSettings(): array
    {
        return [
            'delimiter' => $this->delimiter 
        ];
    }
}