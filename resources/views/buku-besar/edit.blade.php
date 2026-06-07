@extends('layouts.app')  
  
@section('content')  
<div class="container">  
    <h1>Edit Buku Besar</h1>  
    <form action="{{ route('buku-besar.update', $bukuBesar) }}" method="POST">  
        @csrf  
        @method('PUT')  
        <div class="form-group">  
            <label>Deskripsi</label>  
            <input type="text" name="description" class="form-control" value="{{ $bukuBesar->description }}" required>  
        </div>  
        <div class="form-group">  
            <label>Debit</label>  
            <input type="number" name="debit" class="form-control" value="{{ $bukuBesar->debit }}" required>  
        </div>  
        <div class="form-group">  
            <label>Kredit</label>  
            <input type="number" name="credit" class="form-control" value="{{ $bukuBesar->credit }}" required>  
        </div>  
        <div class="form-group">  
            <label>Entri Jurnal (ID)</label>  
            <select name="journal_entry_id" class="form-control" required>  
                <option value="">Pilih Entri Jurnal</option>  
                @foreach ($journalEntries as $entry)  
                    <option value="{{ $entry->id }}" {{ $entry->id == $bukuBesar->journal_entry_id ? 'selected' : '' }}>{{ $entry->description }}</option>  
                @endforeach  
            </select>  
        </div>  
        <button type="submit" class="btn btn-success">Perbarui</button>  
    </form>  
</div>  
@endsection  
