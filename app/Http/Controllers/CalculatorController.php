<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function hitung($angka1, $angka2, $operasi)
    {
        switch ($operasi) {
            case 'tambah':
                $hasil = $angka1 + $angka2;
                break;
            case 'kurang':
                $hasil = $angka1 - $angka2;
                break;
            case 'kali':
                $hasil = $angka1 * $angka2;
                break;
            case 'bagi':
                if ($angka2 == 0) {
                    return "Error: Tidak bisa dibagi dengan nol";
                }
                $hasil = $angka1 / $angka2;
                break;
            default:
                return "Operasi tidak valid";
        }

        return "Hasil: " . $hasil;
    }
}