@extends('layouts.app')

@section('content')

<!-- JUDUL HALAMAN -->
<div class="page-title">
    <small>Postingan</small>
    <h1>Tambah Postingan Baru</h1>
</div>

<div style="max-width:640px; margin:0 auto;">
    <div class="form-wrap">
        <form action="{{ route('posts.store') }}" method="POST">

            @csrf

            <div class="mb-4">
                <label>Judul Postingan</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="Masukkan judul..." required>
                @error('title')
                    <small style="color:#ff3b30;">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label>Kategori</label>
                <select name="category_id">
                    <option value="">— Pilih Kategori —</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <small style="color:#ff3b30;">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label>Isi Artikel</label>
                <textarea name="content" placeholder="Tuliskan isi artikel..." required>{{ old('content') }}</textarea>
                @error('content')
                    <small style="color:#ff3b30;">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex justify-between align-center">
                <a href="{{ route('admin.index') }}" class="btn btn-gray">&larr; Kembali</a>
                <button type="submit" class="btn">Simpan Postingan</button>
            </div>

        </form>
    </div>
</div>

@endsection
