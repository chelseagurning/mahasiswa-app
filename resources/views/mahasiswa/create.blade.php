<h2>Tambah Data Mahasiswa</h2>

<form method="POST" action="/mahasiswa">
    @csrf

    <input type="text" name="nama" placeholder="Nama"><br><br>
    <input type="text" name="nim" placeholder="NIM"><br><br>
    <input type="text" name="domisili" placeholder="Domisili"><br><br>
    <input type="text" name="jurusan" placeholder="Jurusan"><br><br>
    <input type="text" name="angkatan" placeholder="Angkatan"><br><br>

    <button type="submit">Simpan</button>
</form>