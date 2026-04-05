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
                <a href="{{ url('/') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-600 ">
                    📊 Dashboard
                </a>
                
                <a href="{{ url('/transaksi') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition bg-slate-700 transition border-block-3 border-blue-500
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
                
                    <a href="{{ url('tambah') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full flex items-center gap-2">
                    <span>+</span> Tambah Data
            </a>
            </header>
            <div>
               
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
                            @foreach ($transactions1 as $transaction)
                                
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
                                    <td class="border-b p-2">
                                        <div class="\flex items-center gap-5\">
                                            <a href="{{ url('edit/' . $transaction->id) }}" 
                                            class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-1 rounded text-sm font-medium transition m-2">
                                            Edit
                                            </a>

                                            <form action="{{ url('delete/' . $transaction->id) }}" method="POST" class="inline" 
                                                onsubmit="return confirm('Yakin mau menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm font-medium transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                </div>
            </div>
        </main>
    </div>
</body>