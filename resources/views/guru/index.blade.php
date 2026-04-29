<h1>{{ $judul }}</h1>

<div style="margin-bottom: 20px;">
    <a href="/biodata">Siswa</a> |
    <a href="/guru">Guru</a> |
    <a href="/mapel">Mapel</a>
</div>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<a href="/guru/form">+ Tambah Data</a>

<br><br>

<table border="1" width="800px">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Jenis Kelamin</th>
    <th>Mapel</th>
    <th>Alamat</th>
    <th>Aksi</th>
</tr>

@php($no = 1)
@foreach($tbguru as $guru)
<tr>
    <td>{{ $no++ }}</td>
    <td>{{ $guru->nama }}</td>
    <td>{{ $guru->jenis_kelamin }}</td>
    <td>{{ $guru->mapel }}</td>
    <td>{{ $guru->alamat }}</td>
    <td>
        <a href="/guru/edit/{{ $guru->id }}">Edit</a> |
        <a href="/guru/hapus/{{ $guru->id }}" onclick="return confirm('Yakin?')">Hapus</a>
    </td>
</tr>
@endforeach
</table>