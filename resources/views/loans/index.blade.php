@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">📄 Data Peminjaman</h3>

     <form action="{{ route('admin.books.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari buku..."
                   value="{{ request('search') }}">
            <button class="btn btn-primary">Cari</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($loans as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $item->member->nama ?? '-' }}</td>
            <td>{{ $item->member->kelas ?? '-' }}</td>

            <td>{{ $item->book->judul ?? '-' }}</td>

            <td>{{ $item->tanggal_pinjam }}</td>
            <td>{{ $item->tanggal_kembali ?? '-' }}</td>

            {{-- STATUS --}}
            <td>
    @if ($item->status == 'menunggu')
    <span class="badge bg-warning text-dark">Menunggu</span>
@elseif ($item->status == 'dipinjam')
    <span class="badge bg-primary text-white">Dipinjam</span>
@else
    <span class="badge bg-success text-white">Dikembalikan</span>
@endif
</td>
        </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection