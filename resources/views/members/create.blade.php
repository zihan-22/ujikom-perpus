@extends('layouts.app')

@section('content')
<h2>Tambah Anggota</h2>

<form method="POST" action="{{ route('members.store') }}">
    @csrf

    <input type="text" name="user_id" placeholder="user_id" required><br><br>
    <input type="text" name="nama" placeholder="Nama" required><br><br>
    <input type="text" name="nis" placeholder="Nis" required><br><br>
    <input type="text" name="kelas" placeholder="Kelas" required><br><br>
    <input type="text" name="no_hp" placeholder="No HP"><br><br>

    <button type="submit">Simpan</button>
</form>
@endsection