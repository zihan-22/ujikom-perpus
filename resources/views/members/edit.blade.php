@extends('layouts.app')

@section('content')
<h2>Edit Anggota</h2>

<form method="POST" action="{{ route('admin.members.update', $member->id) }}">
    @csrf
    @method('PUT')

    <label>Nama</label><br>
    <input type="text" name="nama" value="{{ $member->nama }}" required>
    <br><br>

    <label>NIS</label><br>
    <input type="text" name="nis" value="{{ $member->nis }}" required>
    <br><br>

    <label>Kelas</label><br>
    <input type="text" name="kelas" value="{{ $member->kelas }}" required>
    <br><br>

    <label>No HP</label><br>
    <input type="text" name="no_hp" value="{{ $member->no_hp }}">
    <br><br>

    <button type="submit" class="btn">Update</button>
    <a href="{{ route('admin.members.index') }}" class="btn">Batal</a>
</form>
@endsection