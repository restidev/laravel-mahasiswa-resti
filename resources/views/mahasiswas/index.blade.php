<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
    <style>table {border-collapse: collapse; width:100%;} th,td {border:1px solid #ddd; padding:8px;}</style>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    
    <!-- FORM TAMBAH -->
    <form action="/mahasiswas" method="POST">
        @csrf
        NIM: <input type="text" name="nim" required><br><br>
        Nama: <input type="text" name="nama" required><br><br>
        Domisili: <input type="text" name="domisili" required><br><br>
        <button type="submit">Tambah Mahasiswa</button>
    </form>
    <br>
    
    <!-- TABEL DATA -->
    <table>
        <tr>
            <th>ID</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Domisili</th>
        </tr>
        @forelse($mahasiswas as $mhs)
        <tr>
            <td>{{ $mhs->id }}</td>
            <td>{{ $mhs->nim }}</td>
            <td>{{ $mhs->nama }}</td>
            <td>{{ $mhs->domisili }}</td>
        </tr>
        @empty
        <tr><td colspan="4">Belum ada data mahasiswa.</td></tr>
        @endforelse
    </table>
</body>
</html>