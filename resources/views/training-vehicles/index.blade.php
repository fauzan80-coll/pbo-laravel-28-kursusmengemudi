@extends('layouts.app')

@section('title', 'Unit kendaraan')
@section('eyebrow', 'ARMADA KENDARAAN')

@section('content')
    <div class="page-heading">
        <div><h2>Unit kendaraan latihan</h2><p>Pantau ketersediaan, transmisi, dan tarif kendaraan.</p></div>
        <a class="button" href="{{ route('training-vehicles.create') }}">+ Tambah kendaraan</a>
    </div>
    <section class="card" style="margin-bottom:17px">
        <div class="card-body">
            <form method="GET" action="{{ route('training-vehicles.index') }}" class="form-grid" style="grid-template-columns:minmax(220px,2fr) minmax(150px,1fr) minmax(150px,1fr) auto;align-items:end">
                <div class="field">
                    <label for="search">Cari armada</label>
                    <input id="search" name="search" value="{{ request('search') }}" placeholder="Nama unit, plat, atau model">
                </div>
                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">Semua status</option>
                        <option value="available" @selected(request('status') === 'available')>Tersedia</option>
                        <option value="maintenance" @selected(request('status') === 'maintenance')>Perawatan</option>
                        <option value="unavailable" @selected(request('status') === 'unavailable')>Tidak tersedia</option>
                    </select>
                </div>
                <div class="field">
                    <label for="transmission">Transmisi</label>
                    <select id="transmission" name="transmission">
                        <option value="">Semua transmisi</option>
                        <option value="manual" @selected(request('transmission') === 'manual')>Manual</option>
                        <option value="automatic" @selected(request('transmission') === 'automatic')>Otomatis</option>
                    </select>
                </div>
                <div class="actions">
                    <button class="button" type="submit">Cari</button>
                    <a class="button secondary" href="{{ route('training-vehicles.index') }}">Reset</a>
                </div>
            </form>
        </div>
    </section>
    <section class="card">
        <div class="card-header"><div><h3>Armada</h3><p>{{ $vehicles->total() }} unit terdaftar</p></div></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Unit kendaraan</th><th>Plat nomor</th><th>Transmisi</th><th>Tahun</th><th>Tarif / jam</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($vehicles as $vehicle)
                    <tr>
                        <td class="cell-primary">{{ $vehicle->unit_name }}<span class="cell-secondary">{{ $vehicle->make_and_model }}</span></td>
                        <td>{{ $vehicle->plate_number }}</td>
                        <td><span class="badge neutral">{{ ucfirst($vehicle->transmission_type) }}</span></td>
                        <td>{{ $vehicle->year }}</td>
                        <td>Rp{{ number_format($vehicle->calculateHourlyRate(), 0, ',', '.') }}</td>
                        <td><span class="badge {{ $vehicle->status === 'available' ? 'success' : ($vehicle->status === 'maintenance' ? 'warning' : 'neutral') }}">{{ ['available' => 'Tersedia', 'maintenance' => 'Perawatan', 'unavailable' => 'Tidak tersedia'][$vehicle->status] ?? $vehicle->status }}</span></td>
                        <td><div class="row-actions">
                            <a class="button secondary small" href="{{ route('training-vehicles.show', $vehicle) }}">Detail</a>
                            <a class="button secondary small" href="{{ route('training-vehicles.edit', $vehicle) }}">Edit</a>
                            <form class="inline-form" method="POST" action="{{ route('training-vehicles.destroy', $vehicle) }}" onsubmit="return confirm('Hapus unit kendaraan ini?')">
                                @csrf @method('DELETE')
                                <button class="button danger small" type="submit">Hapus</button>
                            </form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty-state"><strong>Armada masih kosong</strong><p>Tambahkan unit mobil untuk digunakan dalam latihan.</p><a class="button" href="{{ route('training-vehicles.create') }}">Tambah kendaraan</a></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $vehicles->links('pagination::simple-tailwind') }}
    </section>
@endsection
