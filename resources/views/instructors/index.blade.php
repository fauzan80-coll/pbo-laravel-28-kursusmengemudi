@extends('layouts.app')

@section('title', 'Instruktur')
@section('eyebrow', 'MANAJEMEN INSTRUKTUR')

@section('content')
    <div class="page-heading">
        <div><h2>Daftar instruktur</h2><p>Kelola lisensi, spesialisasi transmisi, dan status instruktur.</p></div>
        <a class="button" href="{{ route('instructors.create') }}">+ Tambah instruktur</a>
    </div>
    <section class="card">
        <div class="card-header"><div><h3>Semua instruktur</h3><p>{{ $instructors->total() }} data terdaftar</p></div></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Nama</th><th>Kontak</th><th>Nomor SIM</th><th>Spesialisasi</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($instructors as $instructor)
                    <tr>
                        <td class="cell-primary">{{ $instructor->name }}<span class="cell-secondary">{{ $instructor->certification ?: 'Sertifikasi belum dicatat' }}</span></td>
                        <td>{{ $instructor->phone }}</td>
                        <td>{{ $instructor->license_number }}</td>
                        <td><span class="badge neutral">{{ $instructor->transmission_specialization === 'both' ? 'Manual & Otomatis' : ucfirst($instructor->transmission_specialization) }}</span></td>
                        <td><span class="badge {{ $instructor->is_active ? 'success' : 'neutral' }}">{{ $instructor->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td><div class="row-actions">
                            <a class="button secondary small" href="{{ route('instructors.edit', $instructor) }}">Edit</a>
                            <form class="inline-form" method="POST" action="{{ route('instructors.destroy', $instructor) }}" onsubmit="return confirm('Hapus instruktur ini?')">
                                @csrf @method('DELETE')
                                <button class="button danger small" type="submit">Hapus</button>
                            </form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty-state"><strong>Belum ada instruktur</strong><p>Tambahkan instruktur beserta spesialisasi transmisinya.</p><a class="button" href="{{ route('instructors.create') }}">Tambah instruktur</a></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $instructors->links('pagination::simple-tailwind') }}
    </section>
@endsection
