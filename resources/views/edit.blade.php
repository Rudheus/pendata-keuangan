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
        <form action="{{ url('edit/' . $transaction->id) }}" method="POST">
            @csrf
            @method('PUT') <select name="account_id" class="w-full mb-4 p-2 border rounded">
                @foreach ($accounts as $bank)
                    <option value="{{ $bank->id }}" {{ $transaction->account_id == $bank->id ? 'selected' : '' }}>
                        {{ $bank->nama_bank }}
                    </option>
                @endforeach
            </select>

            <input type="number" name="jumlah" value="{{ $transaction->jumlah }}" class="w-full mb-4 p-2 border rounded" required>

            <select name="category_id" class="w-full mb-4 p-2 border rounded">
                @foreach ($categories as $kat)
                    <option value="{{ $kat->id }}" {{ $transaction->category_id == $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <select name="tipe" class="w-full mb-4 p-2 border rounded">
                <option value="pemasukan" {{ $transaction->tipe == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                <option value="pengeluaran" {{ $transaction->tipe == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
            </select>

            <input type="date" name="tanggal" value="{{ $transaction->tanggal }}" class="w-full mb-4 p-2 border rounded">

            <input type="text" name="deskripsi" value="{{ $transaction->deskripsi }}" class="w-full mb-4 p-2 border rounded">

            <button type="submit" class="w-full bg-green-500 text-white p-2 rounded">Simpan</button>
        </form>
</body>
</html>
               