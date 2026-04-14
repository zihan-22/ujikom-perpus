@extends('layouts.app')

@section('content')
<h2>Data Anggota</h2>

{{-- 🔍 FORM SEARCH (TAMBAH DI SINI) --}}
<form action="{{ route('admin.members.index') }}" method="GET" style="margin-bottom:15px;">
    <input type="text" name="search"
           placeholder="Cari nama / NIS..."
           value="{{ request('search') }}">
    <button type="submit">Cari</button>
</form>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIS</th>
        <th>Kelas</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>

    @foreach($members as $member)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $member->nama }}</td>
        <td>{{ $member->nis }}</td>
        <td>{{ $member->kelas }}</td>
        <td>{{ $member->no_hp }}</td>
        <td>
            <a href="{{ route('admin.members.edit', $member->id) }}">Edit</a>
            |
            <form action="{{ route('admin.members.destroy', $member->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{-- 📄 PAGINATION (TAMBAH DI BAWAH TABEL) --}}
<div style="margin-top:15px;">
    {{ $members->appends(request()->query())->links() }}
</div>
@endsection