@extends('layouts.app')

@section('content')

<!-- JUDUL HALAMAN -->
<div class="page-title">
    <small>Artikel</small>
    <h1>Semua Postingan</h1>
</div>

<!-- TOOLBAR -->
<div class="d-flex justify-between align-center mb-3">
    <span class="text-muted">{{ $posts->total() }} artikel</span>
    <a href="{{ route('posts.create') }}" class="btn">+ Tambah Post</a>
</div>

<!-- TABEL -->
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th style="width:40px;">#</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th style="width:130px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($posts as $post)
            <tr>
                <td class="text-muted">{{ $loop->iteration }}</td>
                <td>{{ $post->title }}</td>
                <td><span class="badge">{{ $post->category?->name ?? 'Umum' }}</span></td>
                <td>
                    <a href="{{ route('posts.show', $post) }}" class="btn btn-gray btn-sm">Baca</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center; padding:32px; color:#aeaeb2;">
                    Belum ada postingan. <a href="{{ route('posts.create') }}" style="color:#0071e3;">Buat sekarang &rarr;</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $posts->links() }}
</div>

@endsection
