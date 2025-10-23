@extends('layout.master')

@section('konten')
<h3>Form Input surat</h3>
<form method="post" action="{{route('surattambahproses')}}">
  @csrf
  <div class="form-group">
    <label>namasurat</label>
    <input type="text" name="namasurat" class="form-control" placeholder="nama surat" required="">
  </div>
  <div class="form-group">
   <div class="form-group">
    <label>nomorsurat</label>
    <input type="text" name="nomorsurat" class="form-control" placeholder="nomorsurat" required="">
  </div>
  <div class="form-group">
    <label>alamatsurat</label>
    <input type="text" name="alamatsurat" class="form-control" placeholder="alamatsurat" required="">
  </div>
  <div class="from-group text-right">
    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Data</button>
  </div>
</form>
@endsection