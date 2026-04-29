<h1>{{ $judul }}</h1>

<form method="POST" action="{{ $aksi }}">
@csrf

Nama : <br>
<input type="text" name="nama" value="{{ $guru->nama }}"><br><br>

Jenis Kelamin : <br>
<input type="radio" name="jenis_kelamin" value="L" {{ $guru->jenis_kelamin=='L'?'checked':'' }}> Laki-laki
<input type="radio" name="jenis_kelamin" value="P" {{ $guru->jenis_kelamin=='P'?'checked':'' }}> Perempuan
<br><br>

Mapel : <br>
<input type="text" name="mapel" value="{{ $guru->mapel }}"><br><br>

Alamat : <br>
<textarea name="alamat">{{ $guru->alamat }}</textarea><br><br>

<button type="submit">Update</button>

</form>