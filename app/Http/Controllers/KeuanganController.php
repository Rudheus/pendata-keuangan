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

        $total_pemasukan = Transaction::where('tipe', 'pemasukan')->sum('jumlah');

        $total_pengeluaran = Transaction::where('tipe', 'pengeluaran')->sum('jumlah');

        $saldo_bersih = $total_pemasukan - $total_pengeluaran;

        return view('dashboard', compact(
            'accounts',
            'category',
            'transactions',
            'total_pemasukan',
            'total_pengeluaran',
            'saldo_bersih'
        ));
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
    public function edit($id){
        $transaction = Transaction::findOrFail($id);
        $accounts = Account::all();
        $categories = Category::all();
        return view('edit', compact('transaction', 'accounts', 'categories'));
    
    }
    public function update(Request $request, $id){
        $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'category_id' => 'required|exists:categories,id',
            'tipe' => 'required|in:pemasukan,pengeluaran',
            'jumlah' => 'required|numeric',
            'tanggal' => 'required|date',
        ]);

        $transaction = Transaction::findOrFail($id);
        $account = Account::find($transaction->account_id);

       if ($transaction->tipe === 'pemasukan') {
        $account->saldo -= $transaction->jumlah;
        } else {
            $account->saldo += $transaction->jumlah;
        }
        $transaction->update($request->all());
        
        if($request->tipe === "pemasukan"){
            $account->saldo += $request->jumlah;
        } else {
            $account->saldo -= $request->jumlah;
        }
        $account->save();    
        return redirect('/transaksi')->with('success', 'Transaksi berhasil diperbarui!');
    }
    public function destroy($id){
        $transaction = Transaction::findOrFail($id);
        $account = Account::find($transaction->account_id);
        if($transaction->tipe === 'pemasukan'){
            $account->saldo -= $transaction->jumlah;
        } else {
            $account->saldo += $transaction->jumlah;
        }
        $account->save();
        $transaction->delete();

        return redirect('/transaksi')->with('success','Transaksi berhasil dihapus!');
    }
    public function bank(){
        $accounts = Account::all();

        $saldo_total = $accounts->sum('saldo');

        return view('bank', compact('accounts', 'saldo_total'));
    }
}