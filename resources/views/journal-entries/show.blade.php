@extends('layouts.app')  
  
@section('content')  
<div class="container">  
    <h1>Detail Entri Jurnal</h1>  
    <div class="card">  
        <div class="card-body">  
            <h5 class="card-title">Deskripsi: {{ $journalEntry->description }}</h5>  
            <p class="card-text"><strong>Debit:</strong> {{ $journalEntry->debit }}</p>  
            <p class="card-text"><strong>Kredit:</strong> {{ $journalEntry->credit }}</p>  
            <p class="card-text"><strong>Transaksi Penerimaan (ID):</strong> {{ $journalEntry->transaction_id }}</p>  
            <p class="card-text"><strong>Transaksi Pengeluaran (ID):</strong> {{ $journalEntry->expense_transaction_id }}</p>  
            <a href="{{ route('journal-entries.index') }}" class="btn btn-primary">Kembali</a>  
            <a href="{{ route('journal-entries.edit', $journalEntry) }}" class="btn btn-warning">Edit</a>  
            <form action="{{ route('journal-entries.destroy', $journalEntry) }}" method="POST" style="display:inline;">  
                @csrf  
                @method('DELETE')  
                <button type="submit" class="btn btn-danger">Hapus</button>  
            </form>  
        </div>  
    </div>  
</div>  
@endsection  
