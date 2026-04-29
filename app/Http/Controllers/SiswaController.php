<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    // Tampil data
    public function index()
    {
        $data = [
            'tbsiswa' => DB::table('tb_siswa')->get(),
            'judul' => 'Data Siswa'
        ];

        return view('siswa.index', $data);
    }

    // Form tambah
    public function form()
    {
        return view('siswa.form', [
            'judul' => 'Tambah Data',
            'aksi' => url('submit')
        ]);
    }

    // Simpan data
    public function submit(Request $rq)
    {
        DB::table('tb_siswa')->insert([
            'nama' => $rq->nama,
            'jenis_kelamin' => $rq->jenis_kelamin,
            'kelas' => $rq->kelas,
            'alamat' => $rq->alamat
        ]);

        return redirect('/biodata')->with('success', 'Data berhasil ditambah');
    }

    // Form edit
    public function edit($id)
    {
        $siswa = DB::table('tb_siswa')->where('id', $id)->first();

        return view('siswa.edit', [
            'judul' => 'Edit Data',
            'siswa' => $siswa,
            'aksi' => url('update/'.$id)
        ]);
    }

    // Update data
    public function update(Request $rq, $id)
    {
        DB::table('tb_siswa')->where('id', $id)->update([
            'nama' => $rq->nama,
            'jenis_kelamin' => $rq->jenis_kelamin,
            'kelas' => $rq->kelas,
            'alamat' => $rq->alamat
        ]);

        return redirect('/biodata')->with('success', 'Data berhasil diubah');
    }

    // Hapus data
    public function hapus($id)
    {
        DB::table('tb_siswa')->where('id', $id)->delete();

        return redirect('/biodata')->with('success', 'Data berhasil dihapus');
    }
}