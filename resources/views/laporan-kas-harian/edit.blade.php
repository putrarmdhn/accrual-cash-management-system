@extends('layouts.app')  
  
@section('content')  
<div class="container">  
    <h1>Edit Laporan Kas Harian</h1>  
    <form action="{{ route('laporan-kas-harian.update', $laporanKas) }}" method="POST">  
        @csrf  
        @method('PUT')  
        <div class="form-group">  
            <label>Tanggal</label>  
            <input type="date" name="tanggal" class="form-control" value="{{ $laporanKas->tanggal }}" required>  
        </div>  
        <div class="form-group">  
            <label>Total Penerimaan</label>  
            <input type="number" name="total_penerimaan" class="form-control" value="{{ $laporanKas->total_penerimaan }}" required>  
        </div>  
        <div class="form-group">  
            <label>Total Pengeluaran</label>  
            <input type="number" name="total_pengeluaran" class="form-control" value="{{ $laporanKas->total_pengeluaran }}" required>  
        </div>  
        <div class="form-group">  
            <label>Saldo Akhir</label>  
            <input type="number" name="saldo_akhir" class="form-control" value="{{ $laporanKas->saldo_akhir }}" required>  
        </div>  
        <button type="submit" class="btn btn-success">Perbarui</button>  
    </form>  
</div>  
@endsection  
