<!DOCTYPE html>
<html>
<head>
    <title>Edit Tumbuhan</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <a href="/tumbuhan" class="btn btn-secondary mb-4">Kembali</a>

    @foreach($tumbuhan as $t)

    <div class="card">
        <div class="card-header">
            Form Edit Data Tumbuhan
        </div>

        <div class="card-body">
            <form action="/tumbuhan_update" method="post">
                {{ csrf_field() }}

                <input type="hidden" name="id" value="{{ $t->kodetumbuhan }}">

                <div class="row mb-3">
                    <label for="nama" class="col-sm-2 col-form-label">Nama Tumbuhan</label>
                    <div class="col-sm-10">
                        <input 
                            type="text" 
                            name="nama" 
                            id="nama" 
                            class="form-control" 
                            required 
                            value="{{ $t->namatumbuhan }}"
                        >
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="jumlah" class="col-sm-2 col-form-label">Jumlah Tumbuhan</label>
                    <div class="col-sm-10">
                        <input 
                            type="text" 
                            name="jumlah" 
                            id="jumlah" 
                            class="form-control" 
                            required 
                            value="{{ $t->jumlahtumbuhan }}"
                        >
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="tersedia" class="col-sm-2 col-form-label">Tersedia</label>
                    <div class="col-sm-10">
                        <input 
                            type="number" 
                            name="tersedia" 
                            id="tersedia" 
                            class="form-control" 
                            required 
                            value="{{ $t->tersedia }}"
                        >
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

    @endforeach

</div>

<!-- Bootstrap JS Optional -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>