<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Mahasiswa</title>
</head>
<body>
    <h2>Tambah Mahasiswa Baru</h2>
    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf
        
        <label>NIM:</label><br>
        <input type="text" name="nim" required><br><br>
        
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>
        
        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" required><br><br>
        
        <button type="submit">Simpan</button>
        <a href="{{ route('mahasiswa.index') }}">Batal</a>
    </form>
</body>
</html>