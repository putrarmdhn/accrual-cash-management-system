@extends('layouts.app')  
  
@section('content')  
<div class="container">  
    <h1>Detail COA</h1>  
  
    <div class="card">  
        <div class="card-body">  
            <h5 class="card-title">{{ $coa->nama_akun }}</h5>  
            <p><strong>Kode:</strong> {{ $coa->kode }}</p>  
            <p><strong>Tipe:</strong> {{ $coa->tipe }}</p>  
  
            <a href="{{ route('coas.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">  
                <i class="fas fa-download fa-sm text-white-50"></i> Kembali  
            </a>  
  
            <a href="{{ route('coas.edit', $coa->id) }}" class="btn btn-warning">  
                <i class="fas fa-edit fa-sm text-white-50"></i> Edit  
            </a>  
  
            <form action="{{ route('coas.destroy', $coa->id) }}" method="POST" style="display:inline;">  
                @csrf  
                @method('DELETE')  
                <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">  
                    <i class="fas fa-trash fa-sm text-white-50"></i> Hapus  
                </button>  
            </form>  
        </div>  
    </div>  
</div>  
@endsection  
