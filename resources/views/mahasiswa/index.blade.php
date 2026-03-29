<h2>Data Mahasiswa</h2>

<a href="/mahasiswa/create">Tambah Data</a>

<table border="1" cellpadding="10">
<tr>
    <th>Nama</th>
    <th>NIM</th>
    <th>Domisili</th>
    <th>Jurusan</th>
    <th>Angkatan</th>
</tr>

@foreach($data as $m)
<tr>
    <td>{{ $m->nama }}</td>
    <td>{{ $m->nim }}</td>
    <td>{{ $m->domisili }}</td>
    <td>{{ $m->jurusan }}</td>
    <td>{{ $m->angkatan }}</td>
</tr>
@endforeach
</table>