<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
class produkcontroller extends Controller
{
    public function produk(){
       $produk=produk::select('*')->get();
       return view("produk.produk",['produk'=>$produk]);

    }
    public function produktambah(){
        return view('produk.produktambah');
    }
    
     public function produktambahproses(Request $req){
       $produk=produk::create([
        'namaproduk'=>$req->namaproduk,
        'hargaproduk'=>$req->hargaproduk,
        'qty'=>$req->qty,
        'jumlahproduk'=>$req->hargaproduk*$req->qty,
              
       ]);
       return redirect()->route('produk');
    }
    public function editproduk($id){
        $produk=produk::select('*')
        ->where('id',$id)
        ->get();
        return view('produk.editproduk',['produk'=>$produk]);
    }
    
     public function editproses(Request $req){
       $produk=produk::where('id',$req->id)->
       update([
        'namaproduk'=>$req->namaproduk,
        'hargaproduk'=>$req->hargaproduk,
        'qty'=>$req->qty,
        'jumlahproduk'=>$req->hargaproduk*$req->qty,       
       ]);
       return redirect()->route('produk');
    }
    public function hapus($id){
        $produk=produk::select('*')
        ->where('id',$id)
        ->delete();
        return redirect()->route('produk');
    }
}