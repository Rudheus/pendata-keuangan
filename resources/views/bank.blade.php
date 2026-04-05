<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pendata Keuangan - Bank</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-slate-800 text-white flex flex-col shrink-0">
            <div class="p-6 border-b border-slate-700">
                <h2 class="text-2xl font-bold italic">MahMoneh</h2>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="{{ url('/') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                    📊 Dashboard
                </a>
                <a href="{{ url('/transaksi') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                    📝 Transaksi
                </a>
                <a href="{{ url('/bank') }}" class="block px-4 py-3 rounded-lg bg-blue-600 font-semibold transition">
                    🏦 Bank
                </a>
            </nav>
        </aside>

        <main class="flex-1 overflow-y-auto p-8">
            
            <div class="bg-white rounded-xl shadow-lg border-b-4 border-l-4 border-blue-500 p-6">
                <h3 class="text-xl font-bold mb-6 text-slate-800 flex items-center gap-2">
                    🏦 Daftar Rekening Bank
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($accounts as $account)
                        <div class="p-5 rounded-xl border-l-4 border-green-500 bg-slate-50 shadow-sm hover:shadow-md transition">
                            <h4 class="text-xs font-bold text-green-700 uppercase tracking-widest">
                                {{ $account->nama_bank }}
                            </h4>
                            <p class="text-2xl font-black text-slate-900 mt-2">
                                Rp {{ number_format($account->saldo, 0, ',', '.') }}
                            </p>
                            <div class="mt-4 pt-3 border-t border-slate-200">
                                <span class="text-[10px] text-slate-400 uppercase font-bold">Nomor Rekening</span>
                                <p class="text-sm font-mono text-slate-600">{{ $account->nomor_rekening }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-10 pt-6 border-t-2 border-dashed border-slate-200 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div>
                        <span class="text-slate-500 font-medium">Akumulasi Kekayaan</span>
                        <p class="text-xs text-slate-400">Total saldo dari seluruh akun terdaftar</p>
                    </div>
                    <div class="text-right">
                        <span class="text-3xl font-black text-blue-600">
                            Rp {{ number_format($saldo_total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

        </main>
    </div>
</body>
</html>