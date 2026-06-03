@extends ('layouts.app')

@section('content')
<div class="container py-2">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <div>
            <h1 class="h2 text-dark fw-bold">Penyelesaian Latihan Modul Relationship</h1>
            <p class="text-muted mb-0">Kumpulan hasil eksekusi query Eloquent untuk Latihan 1 (Soal 1 - 4)</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-primary text-white fw-bold py-3">
                    Soal 2: Jurusan Terbanyak
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-2">Jurusan dengan jumlah akumulasi mahasiswa paling banyak saat ini:</p>
                    @if($popularMajor)
                        <h5 class="card-title fw-bold text-primary mb-2">{{ $popularMajor->name }}</h5>
                        <p class="card-text mb-0">
                            <span class="badge bg-success px-3 py-2 fs-6">{{ $popularMajor->students_count }} Mahasiswa</span>
                        </p>
                    @else
                        <div class="alert alert-warning mb-0 py-2">Data jurusan tidak ditemukan.</div>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-info text-white fw-bold py-3">
                    Soal 3: Mata Kuliah Mahasiswa Tertentu
                </div>
                <div class="card-body">
                    @if($specificStudent)
                        <div class="mb-3 border-bottom pb-2">
                            <span class="text-muted small d-block">Nama Mahasiswa:</span>
                            <strong class="text-dark fs-5">{{ $specificStudent->name }}</strong>
                            <span class="text-muted d-block small">NIM: {{ $specificStudent->nim }}</span>
                        </div>
                        <h6 class="fw-bold text-secondary mb-2">Daftar Mata Kuliah Diambil:</h6>
                        <ul class="list-group list-group-flush">
                            @foreach($specificStudent->subjects as $subject)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                    <span>{{ $subject->name }}</span>
                                    <span class="badge bg-secondary rounded-pill">{{ $subject->sks }} SKS</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="alert alert-danger mb-0 py-2">Data mahasiswa tidak ditemukan.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-dark text-white fw-bold py-3">
                    Soal 1: Semua Mahasiswa Beserta Jurusan & Mata Kuliah
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3" style="width: 20%;">NIM</th>
                                    <th style="width: 25%;">Nama</th>
                                    <th style="width: 25%;">Jurusan</th>
                                    <th class="pe-3" style="width: 30%;">Mata Kuliah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $student)
                                <tr>
                                    <td class="ps-3 fw-bold text-secondary">{{ $student->nim }}</td>
                                    <td class="fw-semibold text-dark">{{ $student->name }}</td>
                                    <td>{{ $student->major->name }}</td>
                                    <td class="pe-3">
                                        @foreach($student->subjects as $subject)
                                            <span class="badge bg-light text-dark border me-1 mb-1">{{ $subject->name }}</span>
                                        @endforeach
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white fw-bold py-3">
                    Soal 4: Total SKS yang Diambil Setiap Mahasiswa
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">NIM</th>
                                    <th>Nama Mahasiswa</th>
                                    <th class="pe-3 text-end">Total Beban SKS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $student)
                                <tr>
                                    <td class="ps-3 text-secondary">{{ $student->nim }}</td>
                                    <td class="fw-semibold text-dark">{{ $student->name }}</td>
                                    <td class="pe-3 text-end fw-bold text-success">
                                        {{ $student->subjects->sum('sks') }} SKS
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection