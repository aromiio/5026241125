@extends('template')

@section('title', 'Kode Soal Penggajian')

@section('konten')
    <center>
        <br />

		<br>
        <table class="table table-striped table-hover">
            <tr>
                <th>NIP</th>
                <th>Gaji Pokok</th>
                <th>Potongan</th>
                <th>Gaji Bersih</th>
                <th>Persentase Potongan</th>
            </tr>
            @foreach ($penggajian as $p)
                <tr>
                    <td>{{ $p->nip }}</td>
                    <td>{{ $p->gajipokok }}</td>
                    <td>{{ $p->potongan }}</td>
                    <td>{{ $p->gajipokok - $p->potongan }}</td>
                    <td>{{ ($p->gajipokok - $p->potongan) / $p->gajipokok *100  }}%</td>
                </tr>
            @endforeach
        </table>

        <br>

        <a href="/gaji_tambah" class="btn btn-primary">Tambah Penggajian Baru</a>
        </center>
@endsection

