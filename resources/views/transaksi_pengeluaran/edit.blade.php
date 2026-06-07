@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Transaksi Pengeluaran Kas</h1>

    <form action="{{ route('transaksi_pengeluaran.update', $transaksi->id_transaksi) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="tanggal_transaksi">Tanggal Transaksi</label>
            <input type="date" name="tanggal_transaksi" id="tanggal_transaksi" class="form-control" value="{{ $transaksi->tanggal_transaksi }}" required>
        </div>
        <div class="form-group">
            <label for="id_akun">ID Akun</label>
            <input type="text" name="id_akun" id="id_akun" class="form-control" value="{{ $transaksi->id_akun }}" readonly>
        </div>

        <div class="form-group">
            <label for="jumlah_pengeluaran">Jumlah Pengeluaran (IDR)</label>
            <input type="number" name="jumlah_pengeluaran" id="jumlah_pengeluaran" class="form-control" value="{{ $transaksi->jumlah_pengeluaran }}" required>
        </div>
        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan" class="form-control" rows="3">{{ $transaksi->keterangan }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection