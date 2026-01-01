@extends('layout')

@section('konten')
<style>
    .card-soft {
        border-radius: 18px;
        backdrop-filter: blur(10px);
        background: rgba(255,255,255,0.65);
        transition: .2s ease;
        border: 1px solid rgba(255,255,255,0.3);
    }
    .card-soft:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
</style>

<div class="container-fluid py-4">

    {{-- METRIC CARDS --}}
    <div class="row g-4">

        @php
            $items = [
                ['Siswa', 'siswa', 'ni ni-single-02', '#4e73df'],
                ['Guru', 'guru', 'ni ni-hat-3', '#1cc88a'],
                ['Kelas', 'kelas', 'ni ni-building', '#36b9cc'],
                ['Mapel', 'mapel', 'ni ni-books', '#f6c23e'],
            ];
        @endphp

        @foreach ($items as $item)
            <div class="col-lg-3 col-6">
                <div class="card card-soft shadow-sm p-3">
                    <div class="d-flex">
                        <div>
                            <p class="text-sm text-muted mb-1">{{ $item[0] }}</p>
                            <h3 class="fw-bold">{{ $metrics[$item[1]] }}</h3>
                        </div>
                        <div class="ms-auto">
                            <span class="icon icon-shape text-white text-center"
                                style="border-radius:14px;padding:12px;background: {{ $item[3] }}">
                                <i class="{{ $item[2] }}"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>


    {{-- CHARTS --}}
    <div class="row mt-4">
        <div class="col-lg-8 mb-4">
            <div class="card card-soft shadow-sm p-3">
                <h6 class="mb-3 fw-bold">Aktivitas Siswa Mingguan</h6>
                <canvas id="lineChart"></canvas>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card card-soft p-3 shadow-sm">
                <h6 class="mb-3 fw-bold">Konten E-Learning</h6>
                <ul class="list-group">

                    <li class="list-group-item d-flex justify-content-between">
                        <span>Total Materi</span>
                        <strong>{{ $metrics['materi'] }}</strong>
                    </li>

                    <li class="list-group-item d-flex justify-content-between">
                        <span>Total Video</span>
                        <strong>{{ $metrics['video'] }}</strong>
                    </li>

                    <li class="list-group-item d-flex justify-content-between">
                        <span>Total Podcast</span>
                        <strong>{{ $metrics['podcast'] }}</strong>
                    </li>

                </ul>
            </div>
        </div>
    </div>


    {{-- TABLE --}}
    <div class="row">
        <div class="col-12">
            <div class="card card-soft shadow-sm p-3">
                <h6 class="fw-bold mb-3">Pendaftaran Kelas Terbaru</h6>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pendaftaranTerbaru as $p)
                                <tr>
                                    <td>{{ $p->user->name }}</td>
                                    <td>{{ $p->kelas->nama_kelas }}</td>
                                    <td>
                                        <span class="badge
                                            @if($p->status=='disetujui') bg-success
                                            @elseif($p->status=='ditolak') bg-danger
                                            @else bg-warning @endif">
                                            {{ ucfirst($p->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $p->created_at->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

</div>


{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById("lineChart"), {
    type: "line",
    data: {
        labels: {!! json_encode($chart['labels']) !!},
        datasets: [{
            label: "Aktivitas",
            data: {!! json_encode($chart['activity']) !!},
            tension: 0.4,
            borderWidth: 3,
        }]
    }
});
</script>

@endsection
