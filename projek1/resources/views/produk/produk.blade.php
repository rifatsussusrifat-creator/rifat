@extends('layout.master')

@section('konten')
 <h3>Tampil Data</h3>
 <a href="{{ route('produktambah') }}" class="btn-success">
     <i class="fa fa-plus"></i>tambah produk</a>
     <br>
     <table class="table table-bordered table-hover">
        <tr>
            <th>id</th>
            <th>nama produk</th>
            <th>harga produk</th>
            <th>qty</th>
            <th>jumlah produk</th>
            <th>AKSI</th>
        </tr>
@foreach ($produk as $p)
    <tr>
        <td>{{$p->id}}</td>
        <td>{{$p->namaproduk}}</td>
        <td>{{$p->hargaproduk}}</td>
        <td>{{$p->qty}}</td> 
        <td>{{$p->jumlahproduk}}</td>
        <td>
            <a href="/editproduk/{{ $p->id }}" class="btn btn-warning btn-sm"
                <i class="fa fa-pencil"></i></a>
                  <a href="/hapus/{{ $p->id }}"
                     class="btn btn-danger btn-sm"
                     onclick="return confirm ('apakah yakin menghapus produk ini')">
                <i class="fa fa-trash"></i></a>
        </td>
     <tr>               
@endforeach
<h4>