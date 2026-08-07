@extends('layouts.app')

@section('content')

<!-- JUDUL ARTIKEL -->
<div class="page-title">
    <small>{{ $post->category?->name ?? 'Artikel' }}</small>
    <h1 style="font-size:28px;">{{ $post->title }}</h1>
</div>

<!-- ISI ARTIKEL -->
<div class="article">
    @foreach (array_filter(array_map('trim', explode("\n", $post->content))) as $para)
        <p>{{ $para }}</p>
    @endforeach
</div>

<!-- TOMBOL BAWAH -->
<div class="d-flex justify-between align-center mt-4" style="max-width:660px; margin-left:auto; margin-right:auto;">
    <a href="{{ route('posts.index') }}" class="btn btn-gray">&larr; Semua Postingan</a>
    <a href="{{ route('posts.edit', $post) }}" class="btn">Edit Artikel</a>
</div>

@endsection
