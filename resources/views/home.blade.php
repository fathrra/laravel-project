@extends('layouts.app')

@section('content')

<!-- HERO -->
<div class="hero">
    <h1>My Blog</h1>

    <p>
        Tempat berbagi tutorial, pengalaman, dan pemikiran seputar teknologi.
    </p>

    <a href="{{ route('posts.index') }}" class="btn">
        Lihat Semua Postingan →
    </a>
</div>

<!-- POSTINGAN TERBARU -->

<p class="text-muted" style="margin-bottom:14px;">
    POSTINGAN TERBARU
</p>

@if ($posts->count())

<div class="grid-3">

    @foreach ($posts as $post)

    <a href="{{ route('posts.show', $post) }}" class="card">

        <div class="card-img">
            {{ $loop->iteration }}
        </div>

        <div class="card-body">

            <div class="badge">
                {{ $post->category?->name ?? 'Umum' }}
            </div>

            <h3>
                {{ $post->title }}
            </h3>

            <p>
                {{ \Illuminate\Support\Str::limit($post->content, 90) }}
            </p>

        </div>

        <div class="card-foot">
            Baca Selengkapnya →
        </div>

    </a>

    @endforeach

</div>

@else

<p style="color:#aeaeb2;text-align:center;padding:40px;">

    Belum ada postingan.

    <a href="{{ route('posts.create') }}">
        Tulis sekarang →
    </a>

</p>

@endif

@endsection