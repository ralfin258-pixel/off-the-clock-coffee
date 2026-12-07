@extends('layout')

@section('title', 'Kelola Menu Kopi')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold" style="color: #35251e;">Kelola Menu Kopi</h2>
            <p class="text-muted mb-0">Daftar menu Off the Clock Coffee</p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="/admin/dashboard"
               class="btn btn-outline-dark">
                ← Dashboard
            </a>

            <a href="{{ route('admin.menus.pdf') }}"
               class="btn btn-outline-danger">
                <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
            </a>

            <a href="{{ route('admin.menus.create') }}"
               class="btn text-white"
               style="background-color: #35251e;">
                + Tambah Menu
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Gambar</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($menus as $menu)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @if($menu->gambar)
                                        @php
                                            $gambar = trim($menu->gambar);

                                            if (str_starts_with($gambar, 'http')) {
                                                $gambarUrl = $gambar;
                                            } elseif (str_starts_with($gambar, 'uploads/')) {
                                                $gambarUrl = asset($gambar);
                                            } else {
                                                $gambarUrl = asset('uploads/' . $gambar);
                                            }
                                        @endphp

                                        <img src="{{ $gambarUrl }}"
                                             alt="{{ $menu->nama_menu }}"
                                             width="65"
                                             height="55"
                                             style="object-fit: cover; border-radius: 8px;">
                                    @else
                                        <span class="text-muted">Tidak ada</span>
                                    @endif
                                </td>

                                <td class="fw-semibold">{{ $menu->nama_menu }}</td>
                                <td>{{ $menu->kategori }}</td>
                                <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>

                                <td>
                                    <span class="badge bg-success">
                                        {{ $menu->status }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('admin.menus.edit', $menu->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.menus.destroy', $menu->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data menu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
