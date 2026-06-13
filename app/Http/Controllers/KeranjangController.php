<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeranjangController extends Controller
{
    public function indexKeranjang()
    {
        //ini pake get
        $keranjang = DB::table('keranjangbelanja')->get();
        //ini pake paginate
        //$pegawai = DB::table('keranjang')->paginate(10);

        return view('index_keranjang', ['keranjangbelanja' => $keranjang]);
    }

    public function tambahKeranjang()
	{

		// memanggil view tambah
		return view('tambah_keranjang');

	}

	// method untuk insert data ke table pegawai
	public function storeKeranjang(Request $request)
	{
		// insert data ke table pegawai
		DB::table('keranjangbelanja')->insert([
			'KodeBarang' => $request->KodeBarang,
			'Jumlah' => $request->Jumlah,
			'Harga' => $request->Harga
		]);
		// alihkan halaman ke halaman pegawai
		return redirect('/keranjangbelanja');

	}

	// method untuk hapus data pegawai
	public function hapusKeranjang($id_keranjang)
	{
		// menghapus data pegawai berdasarkan id yang dipilih
		DB::table('keranjangbelanja')->where('ID',$id_keranjang)->delete();

		// alihkan halaman ke halaman pegawai
		return redirect('/keranjangbelanja');
	}
}
