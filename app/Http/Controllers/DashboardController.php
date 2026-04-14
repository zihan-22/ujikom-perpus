<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'booksCount'   => Book::count(),
            'loansCount'   => Loan::count(),
            'membersCount' => Member::count(),
            'latestBooks'  => Book::latest()->take(5)->get(),
        ]);
    }
}