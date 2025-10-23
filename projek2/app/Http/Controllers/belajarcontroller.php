<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class belajarcontroller extends Controller
{
    public function belajar(){

        return view('ayam');

    }
    public function belajarproses(Request $kelas){
            $angka1=$kelas->angka1;
            $angka2=$kelas->angka2;
            $jumlah=$kelas->angka1+$kelas->angka2;

        return 'angka1 '.$angka1.'<br>angka2 '.$angka2 . '<br>jumlah '.$jumlah;
    }
}
    