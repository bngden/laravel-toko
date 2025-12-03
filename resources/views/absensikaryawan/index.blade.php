@extends('karyawan.layout')
@section('content')
<h2>Daftar Absen Karyawan</h2>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Karyawan</th>
            <th>Tanggal Absen</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($absensi as $i => $absen)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $absen->karyawan->nama }}</td>
            <td>{{ $absen->tanggal }}</td>
            <td>{{ $absen->status }}</td>
        </tr>
        @endforeach
    </tbody>
@endsection