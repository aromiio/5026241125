<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TumbuhanController extends Controller
{
    public function indexTumbuhan()
    {
        //ini pake get
        //$pegawai = DB::table('pegawai')->get();
        //ini pake paginate
        $tumbuhan = DB::table('tumbuhan')->paginate(10);

        return view('index_tumbuhan', ['tumbuhan' => $tumbuhan]);
    }

    public function cariTumbuhan(Request $request)
    {
        $cari = $request->cari;

        $tumbuhan = DB::table('tumbuhan')
            ->where('namatumbuhan', 'like', "%" . $cari . "%")
            ->paginate();

        return view('index_tumbuhan', ['tumbuhan' => $tumbuhan]);
    }

    public function tambahTumbuhan()
	{

		// memanggil view tambah
		return view('tambah_tumbuhan');

	}

	// method untuk insert data ke table pegawai
	public function storeTumbuhan(Request $request)
	{
		// insert data ke table pegawai
		DB::table('tumbuhan')->insert([
			'namatumbuhan' => $request->nama,
			'jumlahtumbuhan' => $request->jumlah,
			'tersedia' => $request->tersedia
		]);
		// alihkan halaman ke halaman pegawai
		return redirect('/tumbuhan');

	}

	// method untuk edit data pegawai
	public function editTumbuhan($id)
	{
		// mengambil data pegawai berdasarkan id yang dipilih
		$tumbuhan = DB::table('tumbuhan')->where('kodetumbuhan',$id)->get();
		// passing data pegawai yang didapat ke view edit.blade.php
		return view('edit_tumbuhan',['tumbuhan' => $tumbuhan]);

	}

	// update data pegawai
	public function updateTumbuhan(Request $request)
	{
		// update data pegawai
		DB::table('tumbuhan')->where('kodetumbuhan',$request->id)->update([
			'namatumbuhan' => $request->nama,
			'jumlahtumbuhan' => $request->jumlah,
			'tersedia' => $request->tersedia
		]);
		// alihkan halaman ke halaman pegawai
		return redirect('/tumbuhan');
	}

	// method untuk hapus data pegawai
	public function hapusTumbuhan($id)
	{
		// menghapus data pegawai berdasarkan id yang dipilih
		DB::table('tumbuhan')->where('kodetumbuhan',$id)->delete();

		// alihkan halaman ke halaman pegawai
		return redirect('/tumbuhan');
	}
}
