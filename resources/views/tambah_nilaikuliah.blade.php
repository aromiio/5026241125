@extends('template')

@section('title', 'Tambah Nilai Kuliah')

@section('konten')
<center>
    <br><br>

    <div class="card">
        <div class="card-header">
            Form Tambah Data Nilai Kuliah
        </div>

        <div class="card-body">
            <form action="/nilaikuliahsimpan" method="post">
                {{ csrf_field() }}

                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">NRP</label>
                    <div class="col-sm-10">
                        <input type="text" name="NRP" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Nilai Angka</label>
                    <div class="col-sm-10">
                        <input type="text" name="NilaiAngka" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">SKS</label>
                    <div class="col-sm-10">
                        <input type="text" name="SKS" class="form-control" required>
                    </div>
                </div>

                <input type="submit" value="Simpan Data" class="btn btn-primary">
            </form>
        </div>
    </div>

    <br>
    <a href="/nilaikuliah" class="btn btn-info">Kembali</a>
</center>
@endsection