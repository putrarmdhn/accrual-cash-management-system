@extends('layouts.app')  
  
@section('content')  
<div class="container">  
    <h1>Edit Entri Jurnal</h1>  
    <form action="{{ route('journal-entries.update', $journalEntry) }}" method="POST">  
        @csrf  
        @method('PUT')  
        <div class="form-group">  
            <label>Deskripsi</label>  
            <input type="text" name="description" class="form-control" value="{{ $journalEntry->description }}" required>  
        </div>  
        <div class="form-group">  
            <label>Debit</label>  
            <input type="number" name="debit" class="form-control" value="{{ $journalEntry->debit }}" required>  
        </div>  
        <div class="form-group">  
            <label>Kredit</label>  
            <input type="number" name="credit" class="form-control" value="{{ $journalEntry->credit }}" required>  
        </div>  
        <div class="form-group">  
            <label>Transaksi Penerimaan (ID)</label>  
            <input type="text" name="transaction_id" class="form-control" value="{{ $journalEntry->transaction_id }}" placeholder="ID Transaksi Penerimaan (opsional)">  
        </div>  
        <div class="form-group">  
            <label>Transaksi Pengeluaran (ID)</label>  
            <input type="text" name="expense_transaction_id" class="form-control" value="{{ $journalEntry->expense_transaction_id }}" placeholder="ID Transaksi Pengeluaran (opsional)">  
        </div>  
        <button type="submit" class="btn btn-success">Perbarui</button>  
    </form>  
</div>  
@endsection  
