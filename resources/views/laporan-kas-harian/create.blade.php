@extends('layouts.app')  
  
@section('content')  
<div class="container">  
    <h1>Tambah Laporan Kas Harian</h1>  
    <form action="{{ route('laporan-kas-harian.store') }}" method="POST">  
        @csrf  
        <div class="form-group">  
            <label>Tanggal</label>  
            <input type="date" name="tanggal" class="form-control" required>  
        </div>  
        <div class="form-group">  
            <label>Total Penerimaan</label>  
            <input type="number" name="total_penerimaan" class="form-control" required>  
        </div>  
        <div class="form-group">  
            <label>Total Pengeluaran</label>  
            <input type="number" name="total_pengeluaran" class="form-control" required>  
        </div>  
        <div class="form-group">  
            <label>Saldo Akhir</label>  
            <input type="number" name="saldo_akhir" class="form-control" required>  
        </div>  
        <button type="submit" class="btn btn-success">Simpan</button>  
    </form>  
</div>  
@endsection  
