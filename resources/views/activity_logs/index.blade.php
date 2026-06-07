@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Log Aktivitas</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Tanggal dan Waktu</th>
                <th>User</th>
                <th>Aktivitas</th>
                <th>Data Terkait</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td>{{ $log->created_at }}</td>
                <td>{{ $log->user }}</td>
                <td>{{ $log->activity }}</td>
                <td>{{ $log->related_data }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $logs->links() }} <!-- Pagination -->
</div>
@endsection