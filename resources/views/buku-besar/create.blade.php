@extends('layouts.app')  
  
@section('content')  
<div class="container">  
    <h1>Tambah Buku Besar</h1>  
    <form action="{{ route('buku-besar.store') }}" method="POST">  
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
            <label>Entri Jurnal (ID)</label>  
            <select name="journal_entry_id" class="form-control" required>  
                <option value="">Pilih Entri Jurnal</option>  
                @foreach ($journalEntries as $entry)  
                    <option value="{{ $entry->id }}">{{ $entry->description }}</option>  
                @endforeach  
            </select>  
        </div>  
        <button type="submit" class="btn btn-success">Simpan</button>  
    </form>  
</div>  
@endsection  
