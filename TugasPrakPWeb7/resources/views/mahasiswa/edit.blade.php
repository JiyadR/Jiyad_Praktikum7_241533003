<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mahasiswa</title>
</head>
<body>
    <h2>Edit Data Mahasiswa</h2>
    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <label>NIM:</label><br>
        <input type="text" name="nim" value="{{ $mahasiswa->nim }}" required><br><br>
        
        <label>Nama:</label><br>
        <input type="text" name="nama" value="{{ $mahasiswa->nama }}" required><br><br>
        
        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" value="{{ $mahasiswa->jurusan }}" required><br><br>
        
        <button type="submit">Update</button>
        <a href="{{ route('mahasiswa.index') }}">Batal</a>
    </form>
</body>
</html>