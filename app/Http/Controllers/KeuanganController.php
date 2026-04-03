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
        $category = Category::all();
        $transactions = Transaction::with('account', 'category')->latest()->get();

        return view('dashboard', compact('accounts','category','transactions'));
    }
    public function create(){
        $accounts = Account::all();
        $category = Category::all();
        return view('tambah', compact('accounts','category'));
    }
    public function store(Request $request){
        //dd($request->all());
        $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'category_id' => 'required|exists:categories,id',
            'tipe' => 'required|in:pemasukan,pengeluaran',
            'jumlah' => 'required|numeric',
            'tanggal' => 'required|date',
        ]);

        $transaction = Transaction::create($request->all());
        // Update balance akun terkait
        $account = Account::find($request->account_id);
        if ($request->tipe === 'pemasukan') {
            $account->saldo += $request->jumlah;
        } else {
            $account->saldo -= $request->jumlah;
        }
        $account->save();

        return redirect('/')->with('success', 'Transaksi berhasil ditambahkan!');
    }
    public function transaksi(){
        $transactions1 = Transaction::all();
        return view('transaksi', compact('transactions1'));
    }
}