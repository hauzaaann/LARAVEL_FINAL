<h1>{{ $judul }}</h1>

<form method="POST" action="{{ $aksi }}">
@csrf

Nama : <br>
<input type="text" name="nama"><br><br>

Jenis Kelamin : <br>
<input type="radio" name="jenis_kelamin" value="L"> Laki-laki
<input type="radio" name="jenis_kelamin" value="P"> Perempuan
<br><br>

Kelas : <br>
<input type="text" name="kelas"><br><br>

Alamat : <br>
<textarea name="alamat"></textarea><br><br>

<button type="submit">Simpan</button>

</form>