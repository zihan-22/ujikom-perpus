@extends('layouts.siswa')

@section('content')
<h3>🔁 Riwayat Pengembalian</h3>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table>
    <tr>
        <th>No</th>
        <th>Judul Buku</th>
        <th>Tanggal Pinjam</th>
        <th>Tanggal Kembali</th>
        <th>Status</th>
    </tr>

    @foreach ($loans as $loan)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $loan->book->judul }}</td>
        <td>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d-m-Y') }}</td>
        <td>{{ \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d-m-Y') }}</td>
        <td><span class="badge badge-dikembalikan">Dikembalikan</span></td>
    </tr>
    @endforeach
</table>
@endsection