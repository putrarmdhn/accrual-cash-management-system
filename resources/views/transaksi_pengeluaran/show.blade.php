@extends('layouts.app')  
  
@section('content')  
<div class="container">  
    <h1>Detail Transaksi Pengeluaran Kas</h1>  
  
    <div class="card">  
        <div class="card-body">  
            <h5 class="card-title">ID Transaksi: {{ $transaksi->id_transaksi }}</h5>  
            <p><strong>Tanggal Transaksi:</strong> {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d-m-Y') }}</p>  
            <p><strong>ID Akun:</strong> {{ $transaksi->id_akun }}</p>  
            <p><strong>Jumlah Pengeluaran:</strong> {{ number_format($transaksi->jumlah_pengeluaran, 2) }} IDR</p>  
            <p><strong>Keterangan:</strong> {{ $transaksi->keterangan }}</p>  
  
            <a href="/transaksi_pengeluaran" class="btn btn-dark btn-sm shadow-sm"
   style="background:#111 !important; color:#fff !important; border:none; font-weight:bold;">
    <i class="fas fa-arrow-left fa-sm me-1"></i> Kembali
</a>
        </div>
    </div>
</div>
@endsection
