@extends('layouts.app')

@section('title', 'Siswa')
@section('eyebrow', 'DATA PESERTA KURSUS')

@section('content')
    <div class="page-heading">
        <div><h2>Daftar siswa</h2><p>Kelola data dan pantau kuota latihan setiap siswa.</p></div>
        <a class="button" href="{{ route('students.create') }}">+ Tambah siswa</a>
    </div>

    <section class="card">
        <div class="card-header">
            <div><h3>Semua siswa</h3><p>{{ $students->total() }} data terdaftar</p></div>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Nama siswa</th><th>Kontak</th><th>Sisa jam</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td><span class="cell-primary">{{ $student->name }}</span><span class="cell-secondary">{{ $student->email ?: 'Email belum diisi' }}</span></td>
                        <td>{{ $student->phone }}</td>
                        <td><strong>{{ number_format((float) $student->remaining_hours, 2, ',', '.') }} jam</strong></td>
                        <td><span class="badge {{ $student->is_active ? 'success' : 'neutral' }}">{{ $student->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td><div class="row-actions">
                            <a class="button secondary small" href="{{ route('students.show', $student) }}">Detail</a>
                            <a class="button secondary small" href="{{ route('students.edit', $student) }}">Edit</a>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="empty-state"><strong>Belum ada siswa</strong><p>Tambahkan siswa untuk mulai mengelola kursus.</p><a class="button" href="{{ route('students.create') }}">Tambah siswa</a></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $students->links('pagination::simple-tailwind') }}
    </section>
@endsection
