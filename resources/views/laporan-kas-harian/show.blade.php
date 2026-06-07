@extends('layouts.app')  
  
@section('content')  
<div class="container">  
    <h1>Detail Laporan Kas Harian</h1>  
    <div class="card">  
        <div class="card-body">  
            <h5 class="card-title">Tanggal: {{ $laporanKas->tanggal }}</h5>  
            <p class="card-text"><strong>Total Penerimaan:</strong> {{ number_format($laporanKas->total_penerimaan, 2, ',', '.') }}</p>  
            <p class="card-text"><strong>Total Pengeluaran:</strong> {{ number_format($laporanKas->total_pengeluaran, 2, ',', '.') }}</p>  
            <p class="card-text"><strong>Saldo Akhir:</strong> {{ number_format($laporanKas->saldo_akhir, 2, ',', '.') }}</p>  
            <a href="{{ route('laporan-kas-harian.index') }}" class="btn btn-primary">Kembali</a>  
            <a href="{{ route('laporan-kas-harian.edit', $laporanKas) }}" class="btn btn-warning">Edit</a>  
            <form action="{{ route('laporan-kas-harian.destroy', $laporanKas) }}" method="POST" style="display:inline;">  
                @csrf  
                @method('DELETE')  
                <button type="submit" class="btn btn-danger">Hapus</button>  
            </form>  
        </div>  
    </div>  
</div>  
@endsection  
