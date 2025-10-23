@extends('layout.master')

@section('konten')
<h3>Form Input produk</h3>
<form method="post" action="{{route('produktambahproses')}}">
  @csrf
  <div class="form-group">
    <label>namaproduk</label>
    <input type="text" name="namaproduk" class="form-control" placeholder="nama produk" required="">
  </div>
  <div class="form-group">
    <label>hargaproduk</label>
    <input type="text" name="hargaproduk" class="form-control" placeholder="hargaproduk" required="">
  </div>
  <div class="form-group">
    <label>qty</label>
    <input type="text" name="qty" class="form-control" placeholder="qty" required="">
  </div>
  <div class="from-group text-right">
    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Data</button>
  </div>
</form>
@endsection