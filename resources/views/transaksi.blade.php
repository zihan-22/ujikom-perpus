@extends('layouts.app')

@section('content')
<h3>📄 Transaksi Peminjaman</h3>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Judul Buku</th>
        <th>Aksi</th>
    </tr>

    @foreach ($loans as $loan)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $loan->member->nama }}</td>
        <td>{{ $loan->member->kelas }}</td>
        <td>{{ $loan->book->judul }}</td>

        <td>
            <!-- SETUJUI -->
            <form action="{{ route('admin.transaksi.setujui', $loan->id) }}" method="POST" style="display:inline;">
                @csrf
                <button style="background:green;color:white;">✔</button>
            </form>

            <!-- TOLAK -->
            <form action="{{ route('admin.transaksi.tolak', $loan->id) }}" method="POST" style="display:inline;">
                @csrf
                <button style="background:red;color:white;">✖</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection