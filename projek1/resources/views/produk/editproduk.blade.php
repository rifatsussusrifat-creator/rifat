@extends('layout.master')

@section('konten')
<h3>Form Input produk</h3>
@foreach ($produk as $p )
<form method="post" action="{{route('editproses')}}">
  @csrf
  <input type="hidden" name="id" value="{{ $p->id }}">
  <div class="form-group">
    <label>namaproduk</label>
    <input type="text" name="namaproduk" class="form-control" value="{{ $p->namaproduk }}" required="">
  </div>
  <div class="form-group">
    <label>hargaproduk</label>
    <input type="text" name="hargaproduk" class="form-control" value="{{ $p->hargaproduk }}" required="">
  </div>
  <div class="form-group">
    <label>qty</label>
    <input type="text" name="qty" class="form-control" value={{ $p->qty }} required="">
  </div>
  <div class="from-group text-right">
    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Data</button>
  </div>
</form>
@endforeach
@endsection