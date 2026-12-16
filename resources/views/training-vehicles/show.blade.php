@extends('layouts.app')

@section('title', 'Detail kendaraan')
@section('eyebrow', 'ARMADA KENDARAAN')

@section('content')
    <div class="page-heading">
        <div><h2>{{ $vehicle->unit_name }}</h2><p>Informasi lengkap dan riwayat penggunaan unit kendaraan.</p></div>
        <div class="actions">
            <a class="button secondary" href="{{ route('training-vehicles.index') }}">Kembali</a>
            <a class="button" href="{{ route('training-vehicles.edit', $vehicle) }}">Edit kendaraan</a>
        </div>
    </div>

    <div class="detail-grid">
        <section class="card">
            <div class="card-header">
                <div><h3>Informasi kendaraan</h3><p>Identitas dan spesifikasi unit.</p></div>
                <span class="badge {{ $vehicle->status === 'available' ? 'success' : ($vehicle->status === 'maintenance' ? 'warning' : 'neutral') }}">
                    {{ ['available' => 'Tersedia', 'maintenance' => 'Perawatan', 'unavailable' => 'Tidak tersedia'][$vehicle->status] ?? $vehicle->status }}
                </span>
            </div>
            <div class="card-body detail-list">
                <div class="detail-item"><small>Nama unit</small><strong>{{ $vehicle->unit_name }}</strong></div>
                <div class="detail-item"><small>Nomor plat</small><strong>{{ $vehicle->plate_number }}</strong></div>
                <div class="detail-item"><small>Merek dan model</small><strong>{{ $vehicle->make_and_model }}</strong></div>
                <div class="detail-item"><small>Tahun</small><strong>{{ $vehicle->year }}</strong></div>
                <div class="detail-item"><small>Transmisi</small><strong>{{ $vehicle->transmission_type === 'automatic' ? 'Otomatis' : 'Manual' }}</strong></div>
                <div class="detail-item"><small>Tarif dasar</small><strong>Rp{{ number_format((float) $vehicle->hourly_rate, 0, ',', '.') }} / jam</strong></div>
                <div class="detail-item"><small>Biaya tambahan</small><strong>Rp{{ number_format((float) $vehicle->additional_hourly_charge, 0, ',', '.') }} / jam</strong></div>
                <div class="detail-item"><small>Tarif per jam saat ini</small><strong class="quota-number">Rp{{ number_format($vehicle->calculateHourlyRate(), 0, ',', '.') }}</strong></div>
            </div>
        </section>

        <section class="card">
            <div class="card-header"><div><h3>Ringkasan penggunaan</h3><p>Total jadwal praktik dan ujian.</p></div></div>
            <div class="card-body detail-list">
                <div class="detail-item"><small>Jadwal praktik</small><strong class="quota-number">{{ $vehicle->practiceSchedules->count() }}</strong></div>
                <div class="detail-item"><small>Ujian simulasi</small><strong class="quota-number">{{ $vehicle->simulationExams->count() }}</strong></div>
            </div>
        </section>

        <section class="card" style="grid-column: 1 / -1">
            <div class="card-header"><div><h3>Catat perawatan</h3><p>Tambahkan riwayat servis atau perbaikan kendaraan.</p></div></div>
            <div class="card-body">
                <form method="POST" action="{{ route('training-vehicles.maintenances.store', $vehicle) }}">
                    @csrf
                    <div class="form-grid">
                        <div class="field"><label for="maintenance_type">Jenis perawatan *</label><input id="maintenance_type" name="maintenance_type" value="{{ old('maintenance_type') }}" required placeholder="Ganti oli / servis berkala"></div>
                        <div class="field"><label for="maintenance_date">Tanggal perawatan *</label><input id="maintenance_date" type="date" name="maintenance_date" value="{{ old('maintenance_date', now()->toDateString()) }}" required></div>
                        <div class="field"><label for="cost">Biaya (Rp) *</label><input id="cost" type="number" step="1000" min="0" name="cost" value="{{ old('cost', 0) }}" required></div>
                        <div class="field"><label for="odometer">Kilometer</label><input id="odometer" type="number" min="0" name="odometer" value="{{ old('odometer') }}" placeholder="Contoh: 45000"></div>
                        <div class="field full"><label for="notes">Catatan</label><textarea id="notes" name="notes" placeholder="Pekerjaan, suku cadang, atau keluhan kendaraan">{{ old('notes') }}</textarea></div>
                    </div>
                    <div class="form-footer"><button class="button" type="submit">Simpan perawatan</button></div>
                </form>
            </div>
        </section>

        <section class="card" style="grid-column: 1 / -1">
            <div class="card-header"><div><h3>Riwayat perawatan</h3><p>Daftar servis dan perbaikan kendaraan.</p></div></div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Tanggal</th><th>Jenis perawatan</th><th>Kilometer</th><th>Biaya</th><th>Catatan</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @forelse ($vehicle->maintenances->sortByDesc('maintenance_date') as $maintenance)
                        <tr>
                            <td>{{ $maintenance->maintenance_date->translatedFormat('d M Y') }}</td>
                            <td class="cell-primary">{{ $maintenance->maintenance_type }}</td>
                            <td>{{ $maintenance->odometer ? number_format($maintenance->odometer, 0, ',', '.').' km' : '-' }}</td>
                            <td>Rp{{ number_format((float) $maintenance->cost, 0, ',', '.') }}</td>
                            <td>{{ $maintenance->notes ?: '-' }}</td>
                            <td><span class="badge {{ $maintenance->completed_at ? 'success' : 'warning' }}">{{ $maintenance->completed_at ? 'Selesai' : 'Dalam perawatan' }}</span></td>
                            <td>
                                @if (!$maintenance->completed_at)
                                    <form method="POST" action="{{ route('training-vehicles.maintenances.complete', [$vehicle, $maintenance]) }}">
                                        @csrf @method('PATCH')
                                        <button class="button small" type="submit">Selesai</button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state"><strong>Belum ada riwayat perawatan</strong><p>Catatan servis kendaraan akan tampil di sini.</p></div></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card" style="grid-column: 1 / -1">
            <div class="card-header"><div><h3>Jadwal praktik terakhir</h3><p>Riwayat penggunaan untuk latihan praktik.</p></div></div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Siswa</th><th>Instruktur</th><th>Tanggal</th><th>Waktu</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($vehicle->practiceSchedules->sortByDesc('schedule_date')->take(5) as $schedule)
                        <tr>
                            <td class="cell-primary">{{ $schedule->student->name }}</td>
                            <td>{{ $schedule->instructor->name }}</td>
                            <td>{{ $schedule->schedule_date->translatedFormat('d M Y') }}</td>
                            <td>{{ $schedule->start_time }}–{{ $schedule->end_time }}</td>
                            <td><span class="badge {{ $schedule->status === 'completed' ? 'success' : ($schedule->status === 'cancelled' ? 'danger' : 'warning') }}">{{ ['scheduled' => 'Terjadwal', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'][$schedule->status] ?? $schedule->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty-state"><strong>Belum ada jadwal praktik</strong><p>Riwayat penggunaan kendaraan akan tampil di sini.</p></div></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
