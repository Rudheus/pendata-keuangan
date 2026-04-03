<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
    <div class="bg-white p-6 rounded-xl shadow-sm mb-8">
        <h3 class="text-lg font-bold mb-4">Input Data Baru</h3>
        <form action="{{ url('/') }}" method="POST">
            @csrf
            <select name="account_id" class="w-full mb-4 p-2 border rounded">
                <option value="">Pilih Akun</option>
                    @foreach ($accounts as $bank)
                <option value="{{ $bank->id }}">{{ $bank->nama_bank }}</option>
                    @endforeach
            </select>
                <input type="number" name="jumlah" placeholder="Jumlah (tanpa titik/koma)" class="w-full mb-4 p-2 border rounded" required>
                    <select name="category_id" class="w-full mb-4 p-2 border rounded">
                    <option value="">Pilih Kategori</option>
                        @foreach ($category as $kategori)
                            <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                    <select name="tipe" class="w-full mb-4 p-2 border rounded" required>
                        <option value="">Pilih Tipe</option>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="pengeluaran">Pengeluaran</option>
                    </select>
                        <input type="date" name="tanggal" placeholder="Tanggal" class="w-full mb-4 p-2 border rounded" required>
                        <input type="text" name="deskripsi" placeholder="Deskripsi" class="w-full mb-4 p-2 border rounded">
                        <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600 transition">Simpan</button>
                    
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    <strong class="font-bold">Waduh!</strong>
                    <span class="block sm:inline">Ada input yang masih salah:</span>
                    <ul class="list-disc pl-5 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </form>
        
    </div>
</body>
</html>
               