@extends('layouts.siswa')

@section('content')
<h3>📦 Daftar Peminjaman</h3>

<table>
    <tr>
        <th>No</th>
        <th>Judul Buku</th>
        <th>Tanggal Pinjam</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach ($loans as $loan)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $loan->book->judul }}</td>
        <td>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d-m-Y') }}</td>
        <td>{{ ucfirst($loan->status) }}</td>
        <td>
            @if ($loan->status == 'dipinjam')
                <form action="{{ route('siswa.kembali', $loan->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn">Kembalikan</button>
                </form>
            @else
                <span class="badge badge-dikembalikan">Dikembalikan</span>
            @endif
        </td>
    </tr>
    @endforeach
</table>
@endsection