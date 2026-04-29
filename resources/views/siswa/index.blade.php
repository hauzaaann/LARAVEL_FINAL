<h1>{{ $judul }}</h1>

<div style="margin-bottom: 20px;">
    <a href="/biodata">Siswa</a> |
    <a href="/guru">Guru</a> |
    <a href="/mapel">Mapel</a>
</div>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<a href="/form">+ Tambah Data</a>

<br><br>

<table border="1" width="800px">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Jenis Kelamin</th>
    <th>Kelas</th>
    <th>Alamat</th>
    <th>Aksi</th>
</tr>

@php($no = 1)
@foreach($tbsiswa as $siswa)
<tr>
    <td>{{ $no++ }}</td>
    <td>{{ $siswa->nama }}</td>
    <td>{{ $siswa->jenis_kelamin }}</td>
    <td>{{ $siswa->kelas }}</td>
    <td>{{ $siswa->alamat }}</td>
    <td>
        <a href="/edit/{{ $siswa->id }}">Edit</a> |
        <a href="/hapus/{{ $siswa->id }}" onclick="return confirm('Yakin?')">Hapus</a>
    </td>
</tr>
@endforeach
</table>