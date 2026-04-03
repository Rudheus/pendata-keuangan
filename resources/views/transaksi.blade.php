<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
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
                                {{-- Logika warna baris: jika pemasukan hijau, jika tidak (pengeluaran) merah --}}
                                <tr class="{{ $transaction->tipe == 'pemasukan' ? 'bg-green-50' : 'bg-red-50' }}">
                                    
                                    {{-- Menampilkan tanggal yang diinput user --}}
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
                    </div>

        </div>
        
    </div>
</body>
</html>