@extends('layouts.app')  

@section('content')  
<div class="container">  
    <h1>Tambah Entri Jurnal</h1>  
    <form action="{{ route('journal-entries.store') }}" method="POST">  
        @csrf  
        <div class="form-group">  
            <label>Deskripsi</label>  
            <input type="text" name="description" class="form-control" required>  
        </div>  
        <div class="form-group">  
            <label>Debit</label>  
            <input type="number" name="debit" class="form-control" required>  
        </div>  
        <div class="form-group">  
            <label>Kredit</label>  
            <input type="number" name="credit" class="form-control" required>  
        </div>  
        <div class="form-group">  
            <label>Transaksi Penerimaan (ID)</label>  
            <input type="text" name="transaction_id" class="form-control" placeholder="ID Transaksi Penerimaan (opsional)">  
        </div>  
        <div class="form-group">  
            <label>Transaksi Pengeluaran (ID)</label>  
            <input type="text" name="expense_transaction_id" class="form-control" placeholder="ID Transaksi Pengeluaran (opsional)">  
        </div>

        <!-- Menambahkan dropdown untuk memilih COA -->
        <div class="form-group">  
            <label>Pilih Akun COA</label>  
            <select name="coa_id" class="form-control" required>  
                <option value="">-- Pilih Akun COA --</option>  
                @foreach ($coas as $coa)  
                    <option value="{{ $coa->id }}">{{ $coa->kode }} - {{ $coa->nama_akun }}</option>  
                @endforeach  
            </select>  
        </div>  
        
        <button type="submit" class="btn btn-success">Simpan</button>  
    </form>  
</div>  
@endsection
