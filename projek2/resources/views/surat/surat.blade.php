@extends('layout.master')

@section('konten')
 <h3>Tampil Data</h3>
 <a href="{{ route('surat') }}" class="btn-success">
     <i class="fa fa-plus"></i>tambah surat</a>
     <br>
     <table class="table table-bordered table-hover">
        <tr>
            <th>id</th>
            <th>nama surat</th>
            <th>nomor surat</th>
            <th>alamat surat</th>
        </tr>