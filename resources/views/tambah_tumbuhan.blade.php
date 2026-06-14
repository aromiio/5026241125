<!-- Menghubungkan dengan view template master -->
@extends('template')

@section('title', 'Tambah Tumbuhan')
<!-- isi bagian konten -->
<!-- cara penulisan isi section yang panjang -->
@section('konten')
    <center>


        <br />
        <br />

        <div class="card">
            <div class="card-header">
                Form Tambah Data Tumbuhan
            </div>

            <div class="card-body">
                <form action="/tumbuhan_store" method="post">
                    {{ csrf_field() }}

                    <div class="row mb-3">
                        <label for="nama" class="col-sm-2 col-form-label">Nama Tumbuhan</label>
                        <div class="col-sm-10">
                            <input type="text" name="nama" id="nama" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="jumlah" class="col-sm-2 col-form-label">Jumlah Tumbuhan</label>
                        <div class="col-sm-10">
                            <input type="text" name="jumlah" id="jumlah" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="tersedia" class="col-sm-2 col-form-label">Tersedia</label>
                        <div class="col-sm-10">
                            <input type="text" name="tersedia" id="tersedia" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="offset-sm-2 col-sm-10">
                            <input type="submit" value="Simpan Data" class="btn btn-primary">
                        </div>
                    </div>

                </form>
            </div>
        </div>
        <br />
        <br />
        <a href="/tumbuhan" class="btn btn-info"> Kembali</a>
    </center>
@endsection
