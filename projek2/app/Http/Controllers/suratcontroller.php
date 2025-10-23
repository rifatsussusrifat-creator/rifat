<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\surat;
class suratcontroller extends Controller
{
    public function surat(){
       $surat=surat::select('*')->get();
       return view("surat.surat",['surat'=>$surat]);

    }
    public function produktambah(){
        return view('produk.produktambah');
    }
    
     public function produktambahproses(Request $req){
       $produk=produk::create([
        'namasurat'=>$req->namasurat,
        'nomorsurat'=>$req->nomorsurat,
        'alamatsurat'=>$req->alamatsurat,
              
      ]);
    }
}