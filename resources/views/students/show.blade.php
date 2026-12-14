@extends('layouts.app')

@section('title', 'Detail siswa')
@section('eyebrow', 'PROFIL PESERTA KURSUS')

@section('content')
    <div class="page-heading">
        <div><h2>{{ $student->name }}</h2><p>Ringkasan kontak dan paket latihan siswa.</p></div>
        <div class="actions">
            <a class="button secondary" href="{{ route('students.index') }}">Kembali</a>
            <a class="button" href="{{ route('students.edit', $student) }}">Edit profil</a>
        </div>
    </div>

    <div class="detail-grid">
        <section class="card">
            <div class="card-header"><div><h3>Informasi siswa</h3><p>Data kontak dan status peserta.</p></div><span class="badge {{ $student->is_active ? 'success' : 'neutral' }}">{{ $student->is_active ? 'Aktif' : 'Nonaktif' }}</span></div>
            <div class="card-body detail-list">
                <div class="detail-item"><small>Nomor telepon</small><strong>{{ $student->phone }}</strong></div>
                <div class="detail-item"><small>Email</small><strong>{{ $student->email ?: 'Belum diisi' }}</strong></div>
                <div class="detail-item"><small>Sisa kuota</small><strong class="quota-number">{{ number_format((float) $student->remaining_hours, 2, ',', '.') }} jam</strong></div>
                <div class="detail-item"><small>Alamat</small><strong>{{ $student->address }}</strong></div>
            </div>
        </section>

        <section class="card">
            <div class="card-header"><div><h3>Aktifkan paket jam</h3><p>Pilih paket untuk menambah kuota siswa.</p></div></div>
            <div class="card-body">
                @if ($student->is_active)
                    <form method="POST" action="{{ route('students.packages.store', $student) }}">
                        @csrf
                        <div class="field">
                            <label for="hour_package_id">Paket jam *</label>
                            <select id="hour_package_id" name="hour_package_id" required>
                                <option value="">Pilih paket</option>
                                @foreach ($hourPackages as $package)
                                    <option value="{{ $package->id }}" @selected(old('hour_package_id') == $package->id)>{{ $package->name }} — {{ number_format((float) $package->hours, 1, ',', '.') }} jam</option>
                                @endforeach
                            </select>
                        </div>
                        <button class="button" style="margin-top:14px" type="submit">Aktifkan paket</button>
                    </form>
                @else
                    <div class="empty-state"><strong>Siswa nonaktif</strong><p>Aktifkan siswa terlebih dahulu untuk menambahkan paket.</p></div>
                @endif
            </div>
        </section>

        <section class="card" style="grid-column: 1 / -1">
            <div class="card-header"><div><h3>Riwayat paket</h3><p>Kuota tersisa dan masa berlaku pembelian siswa.</p></div></div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Paket</th><th>Dibeli</th><th>Berlaku sampai</th><th>Jam</th><th>Sisa</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($student->packages as $studentPackage)
                        <tr>
                            <td class="cell-primary">{{ $studentPackage->hourPackage->name }}</td>
                            <td>{{ $studentPackage->purchased_at->format('d M Y') }}</td>
                            <td>{{ $studentPackage->expires_at?->format('d M Y') ?? 'Tanpa batas' }}</td>
                            <td>{{ number_format((float) $studentPackage->used_hours, 2, ',', '.') }} / {{ number_format((float) $studentPackage->total_hours, 2, ',', '.') }}</td>
                            <td><strong>{{ number_format((float) $studentPackage->remaining_hours, 2, ',', '.') }} jam</strong></td>
                            <td><span class="badge {{ $studentPackage->status === 'active' ? 'success' : ($studentPackage->status === 'exhausted' ? 'neutral' : 'warning') }}">{{ ucfirst($studentPackage->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state"><strong>Belum ada paket</strong><p>Paket aktif siswa akan tampil di sini.</p></div></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
