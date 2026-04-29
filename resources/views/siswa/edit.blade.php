<h1>{{ $judul }}</h1>

<form method="POST" action="{{ $aksi }}">
@csrf

Nama : <br>
<input type="text" name="nama" value="{{ $siswa->nama }}"><br><br>

Jenis Kelamin : <br>
<input type="radio" name="jenis_kelamin" value="L" {{ $siswa->jenis_kelamin=='L'?'checked':'' }}> Laki-laki
<input type="radio" name="jenis_kelamin" value="P" {{ $siswa->jenis_kelamin=='P'?'checked':'' }}> Perempuan
<br><br>

Kelas : <br>
<input type="text" name="kelas" value="{{ $siswa->kelas }}"><br><br>

Alamat : <br>
<textarea name="alamat">{{ $siswa->alamat }}</textarea><br><br>

<button type="submit">Update</button>

</form>