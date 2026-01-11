@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <h3>{{ $ticket->title }}</h3>
            <p class="text-muted">Kategori: {{ $ticket->category->name }} | Lokasi: {{ $ticket->location }}</p>
            
            {{-- Menampilkan Foto Bukti  --}}
            <img src="{{ asset('storage/' . $ticket->image_path) }}" class="img-fluid rounded mb-3" alt="Bukti Foto">
            
            <p>{{ $ticket->description }}</p>

            <hr>
            <h4>Diskusi</h4>
            @foreach($ticket->comments as $comment)
                <div class="card mb-2">
                    <div class="card-body">
                        <strong>{{ $comment->user->name }}</strong>: {{ $comment->message }}
                    </div>
                </div>
            @endforeach

            <form action="{{ route('comments.store', $ticket->id) }}" method="POST" class="mt-3">
                @csrf
                <textarea name="message" class="form-control" placeholder="Tulis tanggapan..." required></textarea>
                <button type="submit" class="btn btn-primary mt-2">Balas</button>
            </form>
        </div>

        {{-- Panel Admin untuk Ubah Status --}}
        @if(auth()->user()->is_admin)
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Update Status (Admin)</div>
                <div class="card-body">
                    <form action="{{ route('tickets.updateStatus', $ticket->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <select name="status" class="form-control mb-2">
                            <option value="Pending" {{ $ticket->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="In Progress" {{ $ticket->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Resolved" {{ $ticket->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                        </select>
                        <button type="submit" class="btn btn-warning w-100">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection