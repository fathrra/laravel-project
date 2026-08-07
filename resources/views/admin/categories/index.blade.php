@extends('layouts.app')

@section('content')

<!-- JUDUL HALAMAN -->
<div class="page-title">
    <small>Manajemen</small>
    <h1>Kelola Kategori</h1>
</div>

<div class="row" style="align-items:start;">

    <!-- FORM -->
    <div class="col-4">
        <p class="text-muted mb-3">TAMBAH BARU</p>
        <div class="form-wrap">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Nama Kategori</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Teknologi" required>
                    @error('name')
                        <small style="color:#ff3b30;">{{ $message }}</small>
                    @enderror
                </div>
                <button type="submit" class="btn" style="width:100%;">Simpan</button>
            </form>
        </div>
    </div>

    <!-- LIST -->
    <div class="col-8">
        <p class="text-muted mb-3">DAFTAR KATEGORI</p>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:50px;">ID</th>
                        <th>Nama</th>
                        <th style="width:80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                    <tr>
                        <td class="text-muted">{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align:center; padding:28px; color:#aeaeb2;">
                            Belum ada kategori.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
