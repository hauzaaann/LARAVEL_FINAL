<h1>{{ $judul }}</h1>

<form method="POST" action="{{ $aksi }}">
@csrf

Kelas : <br>
<input type="text" name="kelas" value="{{ $mapel->kelas }}"><br><br>

Nama Mapel : <br>
<input type="text" name="nama_mapel" value="{{ $mapel->nama_mapel }}"><br><br>

<button type="submit">Update</button>

</form>