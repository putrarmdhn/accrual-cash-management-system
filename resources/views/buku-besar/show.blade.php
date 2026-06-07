@extends('layouts.app')  
  
@section('content')  
<div class="container">  
    <h1>Detail Buku Besar</h1>  
    <div class="card">  
        <div class="card-body">  
            <h5 class="card-title">Deskripsi: {{ $bukuBesar->description }}</h5>  
            <p class="card-text"><strong>Debit:</strong> {{ number_format($bukuBesar->debit, 2, ',', '.') }}</p>  
            <p class="card-text"><strong>Kredit:</strong> {{ number_format($bukuBesar->credit, 2, ',', '.') }}</p>  
            <p class="card-text"><strong>Entri Jurnal (ID):</strong> {{ $bukuBesar->journal_entry_id }}</p>  
            <a href="{{ route('buku-besar.index') }}" class="btn btn-primary">Kembali</a>  
            <a href="{{ route('buku-besar.edit', $bukuBesar) }}" class="btn btn-warning">Edit</a>  
            <form action="{{ route('buku-besar.destroy', $bukuBesar) }}" method="POST" style="display:inline;">  
                @csrf  
                @method('DELETE')  
                <button type="submit" class="btn btn-danger">Hapus</button>  
            </form>  
        </div>  
    </div>  
</div>  
@endsection  
