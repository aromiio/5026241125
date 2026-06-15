<!-- Menghubungkan dengan view template master -->
@extends('template')

@section('title', 'Kode Soal Penggajian')
<!-- isi bagian konten -->
<!-- cara penulisan isi section yang panjang -->
@section('konten')
    <center>
    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif


        <br />
        <br />

        <div class="card">
            <div class="card-header">
                Form Tambah Data Penggajian
            </div>

            <div class="card-body">
                <form action="/gaji_store" method="post" onsubmit="return validasiForm()">
                    {{ csrf_field() }}

                    <div class="row mb-3">
                        <label for="nip" class="col-sm-2 col-form-label">NIP</label>
                        <div class="col-sm-10">
                            <input type="text" name="nip" id="nip" maxlength="8" class="form-control" value="{{ old('nip') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="gajipokok" class="col-sm-2 col-form-label">Gaji Pokok</label>
                        <div class="col-sm-10">
                            <input type="text" name="gajipokok" id="gajipokok" maxlength="11" class="form-control">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="potongan" class="col-sm-2 col-form-label">Potongan</label>
                        <div class="col-sm-10">
                            <input type="text" name="potongan" id="potongan" maxlength="11" class="form-control">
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
        <a href="/eas" class="btn btn-info"> Kembali</a>

    <script>
        function validasiForm() {
            let nip = document.getElementById('nip').value.trim();
            let gajipokok = document.getElementById('gajipokok').value.trim();
            let potongan = document.getElementById('potongan').value.trim();

            if (nip === '') {
                Swal.fire({
                    title: "Kesalahan Input Data!",
                    text: "NIP wajib diisi",
                    icon: "error"
                });
                return false;
            }

            if (nip === 'old('nip')') {
                Swal.fire({
                    title: "Kesalahan Input Data!",
                    text: "NIP Harus Unique",
                    icon: "error"
                });
                return false;
            }

            if (nip.length > 8) {
                Swal.fire({
                    title: "Kesalahan Input Data!",
                    text: "NIP maksimal 8 karakter",
                    icon: "error"
                });
                return false;
            }

            if (potongan > (gajipokok*0.3)) {
                Swal.fire({
                    title: "Kesalahan Input Data!",
                    text: "Inputan Potongan Harus < Gaji Pokok",
                    icon: "error"
                });
                return false;
            }

            return true;
        }
    </script>
    </center>

    
@endsection
