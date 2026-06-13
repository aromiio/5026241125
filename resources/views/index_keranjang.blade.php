@extends('template')

@section('title', 'Keranjang Belanja')

@section('konten')
    <center>
        <br />
        <br />

		<br>
        <table class="table table-striped table-hover">
            <tr>
                <th>Kode Pembelian</th>
                <th>Kode Barang</th>
                <th>Jumlah Pembelian</th>
                <th>Harga per Item</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
            @foreach ($keranjangbelanja as $k)
                <tr>
                    <td>{{ $k->ID }}</td>
                    <td>{{ $k->KodeBarang }}</td>
                    <td>{{ $k->Jumlah }}</td>
                    <td>{{ $k->Harga }}</td>
                    <td>{{ $k->Jumlah * $k->Harga }}</td>
                    <td>
                        <a href="/tambahKeranjang" class="btn btn-warning">Beli</a>
                        |
                        <a href="/hapusKeranjang/{{ $k->ID }}" class="btn btn-danger">Batal</a>
                    </td>
                </tr>
            @endforeach
        </table>

        <br>
        </center>
@endsection

