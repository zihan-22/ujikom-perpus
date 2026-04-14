<h2>Tambah Peminjaman</h2>

<form action="{{ route('loans.store') }}" method="POST">
    @csrf

    <label>Anggota</label><br>
    <select name="member_id" required>
        <option value="">-- Pilih Anggota --</option>
        @foreach($members as $member)
            <option value="{{ $member->id }}">
                {{ $member->nama }} ({{ $member->kelas }})
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Buku</label><br>
    <select name="book_id" required>
        <option value="">-- Pilih Buku --</option>
        @foreach($books as $book)
            <option value="{{ $book->id }}">
                {{ $book->judul }} | Stok: {{ $book->stok }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Tanggal Pinjam</label><br>
    <input type="date" name="tanggal_pinjam" required>

    <br><br>

    <button type="submit">Simpan</button>
</form>