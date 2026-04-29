<h1>{{ $judul }}</h1>

<div style="margin-bottom: 20px;">
    <a href="/biodata">Siswa</a> |
    <a href="/guru">Guru</a> |
    <a href="/mapel">Mapel</a>
</div>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<a href="/mapel/form">+ Tambah Data</a>

<br><br>

<table border="1" width="800px">
<tr>
    <th>No</th>
    <th>Kelas</th>
    <th>Nama Mapel</th>
    <th>Aksi</th>
</tr>

@php($no = 1)
@foreach($tbmapel as $mapel)
<tr>
    <td>{{ $no++ }}</td>
    <td>{{ $mapel->kelas }}</td>
    <td>{{ $mapel->nama_mapel }}</td>
    <td>
        <a href="/mapel/edit/{{ $mapel->id_mapel }}">Edit</a> |
        <a href="/mapel/hapus/{{ $mapel->id_mapel }}" onclick="return confirm('Yakin?')">Hapus</a>
    </td>
</tr>
@endforeach
</table>