@extends('layouts.app')

@section('title', 'Dashboard')
@section('topbar-title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <div class="page-title">Dashboard</div>
        <div class="muted mt-1">Ringkasan aktivitas dan hasil sistem pendukung keputusan lokasi cabang.</div>
    </div>
    <div class="panel px-3 py-2 small">
        <i class="bi bi-calendar3 me-2 text-primary"></i>{{ now()->translatedFormat('l, d F Y') }}
    </div>
</div>

<div class="panel p-3 mb-4 d-flex flex-wrap align-items-center gap-3">
    <div class="user-avatar" style="width:48px;height:48px;font-size:18px">
        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
    </div>
    <div class="flex-grow-1">
        <div class="fw-bold">Selamat datang, {{ auth()->user()->name }}</div>
        <div class="muted small">Anda masuk sebagai pengguna SiLokasi-Cabang.</div>
    </div>
    <span class="role-pill">{{ $roleLabels[auth()->user()->role] ?? auth()->user()->role }}</span>
</div>

<div class="row g-3 mb-4">
    @php
        $cards = [
            ['label' => 'Pengguna Sistem', 'value' => $statistics['users'], 'icon' => 'people', 'color' => '#3478f6', 'bg' => '#eaf1ff'],
            ['label' => 'Alternatif Lokasi', 'value' => $statistics['alternatives'], 'icon' => 'geo-alt', 'color' => '#16a477', 'bg' => '#e4f7f0'],
            ['label' => 'Kriteria Penilaian', 'value' => $statistics['criteria'], 'icon' => 'list-check', 'color' => '#9a65df', 'bg' => '#f2eaff'],
            ['label' => 'Data Penilaian', 'value' => $statistics['assessments'], 'icon' => 'clipboard-data', 'color' => '#e59a30', 'bg' => '#fff3df'],
            ['label' => 'Hasil TOPSIS', 'value' => $statistics['topsis'], 'icon' => 'bar-chart-line', 'color' => '#2699bb', 'bg' => '#e4f7fc'],
            ['label' => 'Data Voting', 'value' => $statistics['votes'], 'icon' => 'hand-thumbs-up', 'color' => '#df718b', 'bg' => '#ffedf1'],
            ['label' => 'Hasil Borda', 'value' => $statistics['borda'], 'icon' => 'trophy', 'color' => '#b58b25', 'bg' => '#fff7d9'],
            ['label' => 'Keputusan Akhir', 'value' => $statistics['decisions'], 'icon' => 'check2-circle', 'color' => '#687b96', 'bg' => '#edf1f6'],
        ];
    @endphp

    @foreach($cards as $card)
        <div class="col-6 col-xl-3">
            <div class="panel stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="stat-label">{{ $card['label'] }}</div>
                    <div class="stat-icon" style="color:{{ $card['color'] }};background:{{ $card['bg'] }}">
                        <i class="bi bi-{{ $card['icon'] }}"></i>
                    </div>
                </div>
                <div class="stat-number">{{ number_format($card['value']) }}</div>
                <div class="muted small mt-1">Data tersimpan dalam sistem</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <div class="section-title">Peringkat Alternatif Borda</div>
                    <div class="muted small mt-1">Lima peringkat teratas dari hasil yang tersimpan</div>
                </div>
                <i class="bi bi-trophy text-warning fs-5"></i>
            </div>

            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr><th>Peringkat</th><th>Kode</th><th>Nama Lokasi</th><th class="text-end">Poin</th></tr>
                    </thead>
                    <tbody>
                    @forelse($ranking as $item)
                        <tr>
                            <td>
                                @if($item->rank == 1)
                                    <span class="badge text-bg-warning">#{{ $item->rank }}</span>
                                @else
                                    <span class="text-secondary fw-bold">#{{ $item->rank }}</span>
                                @endif
                            </td>
                            <td class="fw-bold">{{ $item->alternative->code ?? '-' }}</td>
                            <td>{{ $item->alternative->name ?? 'Alternatif tidak ditemukan' }}</td>
                            <td class="text-end fw-bold">{{ number_format($item->total_points) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada hasil Borda.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel h-100">
            <div class="p-3 border-bottom">
                <div class="section-title">Kriteria Penilaian</div>
                <div class="muted small mt-1">Bobot dan atribut setiap kriteria</div>
            </div>
            <div class="p-3">
                @forelse($criteria as $criterion)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <div>
                                <span class="fw-bold">{{ $criterion->code }}</span>
                                <span class="text-secondary ms-1">{{ $criterion->name }}</span>
                            </div>
                            <span class="fw-bold">{{ number_format((float)$criterion->weight * 100, 2) }}%</span>
                        </div>
                        <div class="progress" style="height:7px;background:#edf1f6">
                            <div class="progress-bar" style="width:{{ min(100, max(0, (float)$criterion->weight * 100)) }}%;background:#3478f6"></div>
                        </div>
                        <div class="muted mt-1" style="font-size:10px">{{ ucfirst($criterion->attribute) }}</div>
                    </div>
                @empty
                    <div class="text-secondary text-center py-3">Belum ada kriteria.</div>
                @endforelse

                @if($weightCheck)
                    <div class="border-top pt-3 mt-3 d-flex justify-content-between align-items-center">
                        <span class="small fw-bold">Total bobot</span>
                        <span class="fw-bold">{{ $weightCheck->total_bobot ?? '-' }}</span>
                    </div>
                    <div class="small text-secondary mt-1">
                        Status validasi: {{ $weightCheck->status ?? 'Belum tersedia' }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="muted small text-center mt-4">
    SiLokasi-Cabang · Group Decision Support System
</div>
@endsection