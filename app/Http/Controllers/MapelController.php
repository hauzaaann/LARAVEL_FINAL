<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MapelController extends Controller
{
    // Tampil data
    public function index()
    {
        $data = [
            'tbmapel' => DB::table('tb_mapel')->get(),
            'judul' => 'Data Mapel'
        ];

        return view('mapel.index', $data);
    }

    // Form tambah
    public function form()
    {
        return view('mapel.form', [
            'judul' => 'Tambah Data',
            'aksi' => url('/mapel/submit')
        ]);
    }

    // Simpan data
    public function submit(Request $rq)
    {
        DB::table('tb_mapel')->insert([
            'kelas' => $rq->kelas,
            'nama_mapel' => $rq->nama_mapel
        ]);

        return redirect('/mapel')->with('success', 'Data mapel berhasil ditambah');
    }

    // Form edit
    public function edit($id_mapel)
    {
        $mapel = DB::table('tb_mapel')->where('id_mapel', $id_mapel)->first();

        return view('mapel.edit', [
            'judul' => 'Edit Data',
            'mapel' => $mapel,
            'aksi' => url('/mapel/update/' . $id_mapel)
        ]);
    }

    // Update data
    public function update(Request $rq, $id_mapel)
    {
        DB::table('tb_mapel')->where('id_mapel', $id_mapel)->update([
            'kelas' => $rq->kelas,
            'nama_mapel' => $rq->nama_mapel
        ]);

        return redirect('/mapel')->with('success', 'Data mapel berhasil diubah');
    }

    // Hapus data
    public function hapus($id_mapel)
    {
        DB::table('tb_mapel')->where('id_mapel', $id_mapel)->delete();

        return redirect('/mapel')->with('success', 'Data mapel berhasil dihapus');
    }
}