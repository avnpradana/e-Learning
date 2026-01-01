@extends('layout')

@section('konten')
<div class="container-fluid py-4">

{{-- HEADER --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">📊 Nilai Siswa</h5>
            <small class="text-muted">Monitoring hasil ujian</small>
        </div>

        <form method="GET">
            <select name="soal_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- Pilih Ujian --</option>
                @foreach($daftarUjian as $ujian)
                    <option value="{{ $ujian->id }}"
                        {{ $ujianIdTerpilih == $ujian->id ? 'selected' : '' }}>
                        {{ $ujian->judul_soal }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>
</div>

@if($ujianIdTerpilih && $nilai->count())

{{-- 🔥 GRAFIK NILAI --}}
<div class="card mb-4">
    <div class="card-body">
        <canvas id="grafikNilai"></canvas>
    </div>
</div>

{{-- 🔥 RANKING SISWA --}}
<div class="card mb-4">
    <div class="card-header fw-bold">
        🏆 Ranking Siswa
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="border-bottom">
                <tr class="text-muted text-uppercase small">
                    <th style="width:80px">Rank</th>
                    <th>Nama Siswa</th>
                    <th style="width:160px">Jawaban Benar</th>
                    <th style="width:240px">Nilai</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ranking as $i => $r)
                <tr class="text-muted text-uppercase small">
                    <td>
                        @if($i == 0) 🥇
                        @elseif($i == 1) 🥈
                        @elseif($i == 2) 🥉
                        @else {{ $i + 1 }}
                        @endif
                    </td>
                    <td>{{ $r->nama_siswa }}</td>
                    <td>{{ $r->jumlah_benar }}</td>
                    <td>
                        <span class="badge bg-{{ $r->persentase >= 75 ? 'success' : 'danger' }}">
                            {{ number_format($r->persentase, 1) }}%
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- 🔥 EXPORT EXCEL --}}
<div class="d-flex gap-2 mb-4">
    <a href="{{ route('admin.nilai.export.excel', $ujianIdTerpilih) }}"
       class="btn btn-success">
        📥 Export Excel
    </a>
</div>

@else
<div class="alert alert-warning text-center">
    Silakan pilih ujian terlebih dahulu
</div>
@endif

</div>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
@if($ujianIdTerpilih && $nilai->count())
const ctx = document.getElementById('grafikNilai');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($nilai->pluck('nama_siswa')) !!},
        datasets: [{
            label: 'Nilai (%)',
            data: {!! json_encode($nilai->pluck('persentase')) !!},
            backgroundColor: 'rgba(54, 162, 235, 0.7)'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                max: 100
            }
        }
    }
});
@endif
</script>
@endsection
