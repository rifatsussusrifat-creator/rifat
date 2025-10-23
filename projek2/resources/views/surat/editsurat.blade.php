@extends('layout.master')

@section('konten')
<h3>Form Input surat</h3>
@foreach ($surat as $p )
<form method="post" action="{{route('editproses')}}">
  @csrf
  <input type="hidden" name="id" value="{{ $p->id }}">
  <div class="form-group">
    <label>namasurat</label>
    <input type="text" name="namasurat" class="form-control" value="{{ $p->namasurat }}" required="">
  </div>
  <div class="form-group">
    <label>nomorsurat</label>
    <input type="text" name="nomorsurat" class="form-control" value="{{ $p->nomorsurat }}" required="">
  </div>
  <div class="form-group">
    <label>alamatsurat</label>
    <input type="text" name="alamatsurat" class="form-control" value="{{ $p->alamatsurat }}" required="">
  </div>
  <div class="from-group text-right">
    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Data</button>
  </div>
</form>
@endforeach
@endsection