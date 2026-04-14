<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['member', 'book'])->get(); 
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        return view('loans.create', [
            'books'   => Book::where('stok', '>', 0)->get(),
            'members' => Member::all()
        ]);
    }

    public function store(Request $request, $id)
{
    $book = Book::findOrFail($id);

    if ($book->stok < 1) {
        return back()->with('error', 'Stok buku habis');
    }

    Loan::create([
    'book_id' => $book->id,
    'member_id' => auth()->id(), // atau member_id dari form
    'tanggal_pinjam' => now(),
    'status' => 'dipinjam' 
]);

    $book->decrement('stok');

    return back()->with('success', 'Buku berhasil dipinjam');
}

    public function kembali($id)
{
    $loan = Loan::findOrFail($id);

    // pastikan hanya pemilik yang bisa kembalikan
    $member = Member::where('user_id', auth()->id())->first();

    if ($loan->member_id != $member->id) {
        abort(403);
    }

    $loan->update([
        'status' => 'dikembalikan',
        'tanggal_kembali' => now()
    ]);

    // tambah stok buku
    $loan->book->increment('stok');

     return redirect()->route('siswa.pengembalian')
        ->with('success', 'Buku berhasil dikembalikan');
}
 
public function pinjam($id)
{
    $book = Book::findOrFail($id);

    $member = Member::where('user_id', auth()->id())->first();

    if (!$member) {
        return back()->with('error', 'Data member belum ada');
    }

    Loan::create([
        'book_id' => $book->id,
        'member_id' => $member->id,
        'tanggal_pinjam' => now(),
        'status' => 'dipinjam'
    ]);

    $book->decrement('stok');

    return redirect()->back()->with('success', 'Buku berhasil dipinjam');
}

public function transaksi()
{
    $loans = \App\Models\Loan::with(['member', 'book'])
                ->where('status', 'pending') // 🔥 penting
                ->get();

    return view('admin.transaksi', compact('loans'));
}

public function setujui($id)
{
    $loan = \App\Models\Loan::findOrFail($id);

    $loan->update([
        'status' => 'dipinjam'
    ]);

    return back()->with('success', 'Peminjaman disetujui');
}

public function tolak($id)
{
    $loan = \App\Models\Loan::findOrFail($id);

    $loan->update([
        'status' => 'ditolak'
    ]);

    return back()->with('success', 'Peminjaman ditolak');
}

}