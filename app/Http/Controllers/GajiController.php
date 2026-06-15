<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GajiController extends Controller
{
     public function indexGaji()
    {
        //ini pake get
        $penggajian = DB::table('penggajian')->get();
        //ini pake paginate
        //$penggajian = DB::table('penggajian')->paginate(10);

        return view('index_gaji', ['penggajian' => $penggajian]);
    }

    public function tambahGaji()
	{

		// memanggil view tambah
		return view('tambah_gaji');

	}

    //insert data
    public function storeGaji(Request $request)
    {

        DB::table('penggajian')->insert([
			'nip' => $request->nip,
			'gajipokok' => $request->gajipokok,
			'potongan' => $request->potongan
		]);

        //kalo pake validate harus pake with session isinya sukses, klo eror bakal with + error
        return redirect('/eas');
    }
}
