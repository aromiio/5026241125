@extends('template')

@section('title', 'Data Tumbuhan')

@section('konten')
    <center>
        <br />
        <br />

		<p>Cari Data Tumbuhan</p>
		<form action="/pegawaicari" method="GET">
			<input type="text" name="cari" placeholder="Cari Tumbuhan.." class="form-control">
            <br>
			<input type="submit" value="CARI" class="btn btn-secondary">
		</form>

		<br>
        <table class="table table-striped table-hover">
            <tr>
                <th>Kode</th>
                <th>Nama Tumbuhan</th>
                <th>Jumlah</th>
                <th>Kesediaan</th>
                <th>Opsi</th>
            </tr>
            @foreach ($tumbuhan as $t)
                <tr>
                    <td>{{ $t->kodetumbuhan }}</td>
                    <td>{{ $t->namatumbuhan }}</td>
                    <td>{{ $t->jumlahtumbuhan }}</td>
                    <td>{{ $t->tersedia }}</td>
                    <td>
                        <a href="/tumbuhan_edit/{{ $t->kodetumbuhan }}" class="btn btn-warning">Edit</a>
                        |
                        <a href="/tumbuhan_hapus/{{ $t->kodetumbuhan }}" class="btn btn-danger">Hapus</a>
                    </td>
                </tr>
            @endforeach
        </table>
		<ul class="pagination justify-content-center" style="margin:20px 0">
            {{ $tumbuhan->links() }}
        </ul>

        <br>

        <a href="/tumbuhan_tambah" class="btn btn-primary">Tambah Tumbuhan Baru</a>
        </center>
@endsection

