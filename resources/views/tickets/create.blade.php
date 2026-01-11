@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Buat Laporan Keluhan</div>
        <div class="card-body">
            <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label>Judul Keluhan</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="category_id" class="form-control" required>
                        @foreach(\App\Models\Category::all() as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Lokasi & Deskripsi</label>
                    <input type="text" name="location" class="form-control" placeholder="Lokasi" required>
                    <textarea name="description" class="form-control mt-2" placeholder="Detail keluhan" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Bukti Foto (Maks 2MB, jpg/png)</label>
                    <input type="file" name="image" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success">Kirim Laporan</button>
            </form>
        </div>
    </div>
</div>
@endsection