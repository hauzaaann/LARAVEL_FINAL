<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    // Tampil data
    public function index()
    {
        $data = [
            'tbguru' => DB::table('tb_guru')->get(),
            'judul' => 'Data Guru'
        ];

        return view('guru.index', $data);
    }

    // Form tambah
    public function form()
    {
        return view('guru.form', [
            'judul' => 'Tambah Data',
            'aksi' => url('guru/submit')
        ]);
    }

    // Simpan data
    public function submit(Request $rq)
    {
        DB::table('tb_guru')->insert([
            'nama' => $rq->nama,
            'jenis_kelamin' => $rq->jenis_kelamin,
            'mapel' => $rq->mapel,
            'alamat' => $rq->alamat
        ]);

        return redirect('/guru')->with('success', 'Data guru berhasil ditambah');
    }

    // Form edit
    public function edit($id)
    {
        $guru = DB::table('tb_guru')->where('id', $id)->first();

        return view('guru.edit', [
            'judul' => 'Edit Data',
            'guru' => $guru,
            'aksi' => url('guru/update/' . $id)
        ]);
    }

    // Update data
    public function update(Request $rq, $id)
    {
        DB::table('tb_guru')->where('id', $id)->update([
            'nama' => $rq->nama,
            'jenis_kelamin' => $rq->jenis_kelamin,
            'mapel' => $rq->mapel,
            'alamat' => $rq->alamat
        ]);

        return redirect('/guru')->with('success', 'Data guru berhasil diubah');
    }

    // Hapus data
    public function hapus($id)
    {
        DB::table('tb_guru')->where('id', $id)->delete();

        return redirect('/guru')->with('success', 'Data guru berhasil dihapus');
    }
}