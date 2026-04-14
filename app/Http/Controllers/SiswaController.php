<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class SiswaController extends Controller
{
    // Dashboard siswa
    public function dashboard()
{
    $member = \App\Models\Member::where('user_id', auth()->id())->first();

    if (!$member) {
        return redirect()->back()->with('error', 'Member tidak ditemukan');
    }

    $totalBuku = \App\Models\Book::count();
    $totalPinjam = \App\Models\Loan::where('member_id', $member->id)->count();
    $bukuTerbaru = \App\Models\Book::latest()->take(5)->get();

    return view('siswa.dashboard', compact(
        'totalBuku',
        'totalPinjam',
        'bukuTerbaru'
    ));
}

    // Katalog buku siswa
    public function katalog(Request $request)
    {
        $search = $request->query('search');

        $books = Book::when($search, function($query, $search){
            $query->where('judul', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%");
        })->paginate(10);

        return view('siswa.katalog', compact('books'));
    }

    // Peminjaman siswa
    public function peminjaman()
{
    $member = \App\Models\Member::where('user_id', auth()->id())->first();

    $loans = \App\Models\Loan::where('member_id', $member->id)
                ->where('status', 'dipinjam')
                ->with('book')
                ->get();

    return view('siswa.peminjaman', compact('loans'));
}

// Pengembalian siswa
public function pengembalian()
{
    $member = \App\Models\Member::where('user_id', auth()->id())->first();

    $loans = \App\Models\Loan::where('member_id', $member->id)
                ->where('status', 'dikembalikan')
                ->with('book')
                ->get();

    return view('siswa.pengembalian', compact('loans'));
}

    public function pinjam($id)
{
    $book = \App\Models\Book::findOrFail($id);

    if ($book->stok < 1) {
        return back()->with('error', 'Stok buku habis');
    }

    // ✅ AMBIL MEMBER
    $member = \App\Models\Member::where('user_id', auth()->id())->first();

    if (!$member) {
        return back()->with('error', 'Data member belum ada');
    }

    // ✅ SIMPAN PINJAMAN
    $loan = \App\Models\Loan::create([
        'book_id' => $book->id,
        'member_id' => $member->id,
        'tanggal_pinjam' => now(),
        'status' => 'dipinjam'
    ]);

    $book->decrement('stok');

    return redirect()->back()->with('success', 'Buku berhasil dipinjam');
}
}