<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Kredit extends Controller
{
        public function index()
    {
        return view('kredit');
    }

        public function hitung(Request $request)
    {

        $hargaMobilInput = $request->input('harga_mobil');
        $dpPersenInput = $request->input('dp');
        $tenorTahun = $request->input('tenor');
        $hargaMobil = str_replace('.', '', $hargaMobilInput);
        $dpPersen = floatval(str_replace('%', '', $dpPersenInput));
        
        $dp = ($dpPersen / 100) * $hargaMobil;
        $bunga = 0.2 * $hargaMobil; 
        $tenorBulan = $tenorTahun * 12;
        $jumlahAngsuran = (($hargaMobil + $bunga) - $dp) / $tenorBulan;

        return view('kredit', [
            'hargaMobil' => $hargaMobil,
            'dpPersen' => $dpPersen,
            'dp' => $dp,
            'tenorTahun' => $tenorTahun,
            'tenorBulan' => $tenorBulan,
            'bunga' => $bunga,
            'jumlahAngsuran' => $jumlahAngsuran
        ]);
    }


}
