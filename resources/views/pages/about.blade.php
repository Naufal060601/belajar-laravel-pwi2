@extends('layouts.master')
@section('content')
<h1>Tentang Kami</h1>
<ul class="list-group">
    <li class="list-group-item"><b>Nama:</b> {{ $nama }}</li>
    <li class="list-group-item"><b>Kelas:</b> {{ $kelas }}</li>
    <li class="list-group-item"><b>NIM:</b> {{ $nim }}</li>
</ul>
@endsection