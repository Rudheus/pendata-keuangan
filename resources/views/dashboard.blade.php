<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pendata Keuangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('success'))
        <script>
            // Begitu halaman dashboard terbuka, jalankan pop-up ini!
            Swal.fire({
                title: "Mantap!",
                text: "{{ session('success') }}", // Mengambil pesan dari Controller
                icon: "success",
                confirmButtonColor: "#3085d6",
                confirmButtonText: "OK"
            });
        </script>
    @endif
<body>
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-800 text-white flex flex-col">
            
            <div class="p-6 border-b border-slate-700">
                <h2 class="text-2xl font-bold">MahMoneh</h2>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2 border-solid-3 border-blue-500 hover:border-blue-700">
                <a href="{{ url('/') }}" class="block px-4 py-3 rounded-lg bg-slate-700 hover:bg-slate-600 transition border-block-3 border-blue-500">
                    📊 Dashboard
                </a>
                
                <a href="{{ url('/transaksi') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition
                ">
                    📝 Transaksi
                </a>
                <a href="{{ url('/bank') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-600 ">
                    🏦 Bank
                </a>
                </nav>
        </aside>
       <main class="flex-1 flex flex-col overflow-y-auto">
            <header class="bg-white shadow px-8 py-5 flex items-center justify-between">
                <h1 class="text-xl font-semibold text-gray-800">Halo, Rahman!</h1>
                    <a href="{{ url('tambah') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full flex items-center gap-2">
                    <span>+</span> Tambah Data
            </a>
            </header>
                <div class="bg-white p-6 rounded-xl shadow-xl/100 ">
                    
                    <div class="border-l-4 border-b-4 border-blue-500 mt-6 p-6 rounded-lg bg-white shadow-blue-500/50">
                        
                        <h3 class="text-lg font-bold mb-6 text-slate-800">Overview Keuangan</h3>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            
                            <div class="bg-green-100 p-4 rounded-lg shadow-sm border-l-4 border-green-500">
                                <h4 class="text-sm font-semibold text-green-700 uppercase tracking-wider">Total Pemasukan</h4>
                                <p class="text-xl font-bold text-green-900 mt-1">
                                Rp {{ number_format($total_pemasukan, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="bg-red-100 p-4 rounded-lg shadow-sm border-l-4 border-red-500">
                                <h4 class="text-sm font-semibold text-red-700 uppercase tracking-wider">Total Pengeluaran</h4>
                                <p class="text-xl font-bold text-red-900 mt-1">
                                    Rp {{ number_format($total_pengeluaran, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="bg-blue-100 p-4 rounded-lg shadow-sm border-l-4 border-blue-500">
                                <h4 class="text-sm font-semibold text-blue-700 uppercase tracking-wider">Saldo Bersih</h4>
                                <p class="text-xl font-bold text-blue-900 mt-1">
                                    Rp {{ number_format($saldo_bersih, 0, ',', '.') }}
                                </p>
                            </div>

                        </div>
                    </div>
                    <div class="p-8">
                        <div class="bg-white p-6 rounded-xl shadow-sm">
                            <h3 class="text-lg font-bold mb-4">Riwayat Terakhir</h3>
                            <table class="w-full text-left">
                                <thead>
                                    <tr>
                                        <th class="border-b p-2">Tanggal</th>
                                        <th class="border-b p-2">Deskripsi</th>
                                        <th class="border-b p-2">Kategori</th>
                                        <th class="border-b p-2">Jumlah (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($transactions as $transaction)
                                        
                                        <tr class="{{ $transaction->tipe == 'pemasukan' ? 'bg-green-50' : 'bg-red-50' }}">
                                            <td class="border-b p-2">
                                                {{ \Carbon\Carbon::parse($transaction->tanggal)->format('d M Y') }}
                                            </td>
                                            
                                            <td class="border-b p-2">{{ $transaction->deskripsi }}</td>
                                            <td class="border-b p-2">{{ $transaction->category->nama_kategori }}</td>
                                            
                                            <td class="border-b p-2 font-bold">
                                                {{-- Tambah simbol + atau - --}}
                                                {{ $transaction->tipe == 'pemasukan' ? '+' : '-' }} 
                                                Rp {{ number_format($transaction->jumlah, 0, ',', '.') }}
                                            </td>
                                            
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>