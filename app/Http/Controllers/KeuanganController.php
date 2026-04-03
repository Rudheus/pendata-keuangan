<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;



class KeuanganController extends Controller
{
    public function index(){
        $accounts = Account::all();
        $categories = Category::all();
        $transactions = Transaction::with('account', 'category')->latest()->get();

        return view('dashboard', compact('accounts','categories','transactions'));
        
    }
}
