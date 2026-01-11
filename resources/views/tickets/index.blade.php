@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daftar Laporan Mahasiswa</h2>
        <a href="{{ route('tickets.create') }}" class="btn btn-primary">Buat Laporan Baru</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $ticket)
            <tr>
                <td>{{ $ticket->title }}</td>
                <td>{{ $ticket->category->name }}</td>
                <td>
                    {{-- Visual Badge Warna Sesuai Status  --}}
                    @if($ticket->status == 'Pending')
                        <span class="badge bg-danger">Pending</span>
                    @elseif($ticket->status == 'In Progress')
                        <span class="badge bg-warning text-dark">In Progress</span>
                    @else
                        <span class="badge bg-success">Resolved</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-sm btn-info">Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection