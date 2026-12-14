@extends('layouts.app')

@section('title', 'Paket jam')
@section('eyebrow', 'PAKET KURSUS')

@section('content')
    <div class="page-heading">
        <div><h2>Paket jam latihan</h2><p>Atur harga, kuota, dan transmisi yang didukung oleh paket.</p></div>
        <a class="button" href="{{ route('hour-packages.create') }}">+ Tambah paket</a>
    </div>
    <section class="card">
        <div class="card-header"><div><h3>Daftar paket</h3><p>{{ $packages->total() }} paket tersedia</p></div></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Nama paket</th><th>Kuota</th><th>Harga</th><th>Transmisi</th><th>Masa berlaku</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($packages as $package)
                    <tr>
                        <td class="cell-primary">{{ $package->name }}<span class="cell-secondary">{{ $package->notes ?: 'Tanpa catatan' }}</span></td>
                        <td><strong>{{ number_format((float) $package->hours, 2, ',', '.') }} jam</strong></td>
                        <td>Rp{{ number_format((float) $package->price, 0, ',', '.') }}</td>
                        <td><span class="badge neutral">{{ ['manual' => 'Manual', 'automatic' => 'Otomatis', 'both' => 'Semua transmisi'][$package->transmission_supported] ?? $package->transmission_supported }}</span></td>
                        <td>{{ $package->validity_days ? $package->validity_days.' hari' : 'Tanpa batas' }}</td>
                        <td><div class="row-actions">
                            <a class="button secondary small" href="{{ route('hour-packages.edit', $package) }}">Edit</a>
                            <form class="inline-form" method="POST" action="{{ route('hour-packages.destroy', $package) }}" onsubmit="return confirm('Hapus paket ini?')">
                                @csrf @method('DELETE')
                                <button class="button danger small" type="submit">Hapus</button>
                            </form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty-state"><strong>Belum ada paket jam</strong><p>Buat paket latihan agar dapat diaktifkan untuk siswa.</p><a class="button" href="{{ route('hour-packages.create') }}">Tambah paket</a></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $packages->links('pagination::simple-tailwind') }}
    </section>
@endsection
