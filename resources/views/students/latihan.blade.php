@extends('layouts.app')

@section('content')
<div class="container py-5">
    {{-- <div class="text-center mb-5">
        <h1 class="display-5 fw-bold text-indigo mb-2">Analisis Relasi Data</h1>
        <div class="bg-indigo" style="width: 80px; height: 4px; margin: 0 auto; border-radius: 2px;"></div>
        <p class="text-muted mt-3">Hasil eksekusi query Eloquent untuk Latihan Relationship</p>
    </div> --}}

    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card mb-4 shadow-sm border-0">
                <div class="card-header bg-dark text-white py-3 fw-bold">
                    <i class="bi bi-table me-2"></i> Soal 1: Data Mahasiswa Lengkap
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="py-3 ps-4">NIM</th>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th class="pe-4">Mata Kuliah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                            <tr>
                                <td class="ps-4 fw-bold text-muted">{{ $student->nim }}</td>
                                <td class="fw-bold">{{ $student->name }}</td>
                                <td>{{ $student->major->name }}</td>
                                <td class="pe-4">
                                    @foreach($student->subjects as $subject)
                                        <span class="badge bg-primary-subtle text-primary border-0 me-1">{{ $subject->name }}</span>
                                    @endforeach
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card mb-4 shadow-sm border-0">
                <div class="card-header bg-indigo text-white py-3 fw-bold">
                    <i class="bi bi-bar-chart-fill me-2"></i> Soal 2: Jurusan Terbanyak
                </div>
                <div class="card-body p-4">
                    @if($popularMajor)
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="mb-0 text-dark">{{ $popularMajor->name }}</h4>
                            <span class="badge bg-teal text-white fs-6 px-3 py-2">{{ $popularMajor->students_count }} Mahasiswa</span>
                        </div>
                    @else
                        <div class="alert alert-warning">Data jurusan tidak ditemukan.</div>
                    @endif
                </div>
            </div>

            <div class="card mb-4 shadow-sm border-0">
                <div class="card-header bg-teal text-white py-3 fw-bold">
                    <i class="bi bi-person-lines-fill me-2"></i> Soal 3: Detail Mata Kuliah Mahasiswa
                </div>
                <div class="card-body p-4">
                    @if($specificStudent)
                        <div class="mb-4">
                            <h5 class="fw-bold">{{ $specificStudent->name }}</h5>
                            <p class="text-muted mb-0">NIM: {{ $specificStudent->nim }}</p>
                        </div>
                        <div class="row row-cols-1 row-cols-md-2 g-3">
                            @foreach($specificStudent->subjects as $subject)
                                <div class="col">
                                    <div class="p-3 border rounded d-flex justify-content-between align-items-center">
                                        <span>{{ $subject->name }}</span>
                                        <small class="badge bg-light text-dark border">{{ $subject->sks }} SKS</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-danger">Data mahasiswa tidak ditemukan.</div>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white py-3 fw-bold">
                    <i class="bi bi-calculator-fill me-2"></i> Soal 4: Total SKS Mahasiswa
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        @foreach($students as $student)
                        <tr>
                            <td class="ps-4 text-muted">{{ $student->nim }}</td>
                            <td class="fw-semibold">{{ $student->name }}</td>
                            <td class="pe-4 text-end">
                                <span class="badge bg-success-subtle text-success border-0 px-3">{{ $student->subjects->sum('sks') }} SKS</span>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .text-indigo { color: #4f46e5; }
    .bg-indigo { background-color: #4f46e5; }
    .bg-teal { background-color: #0d9488; }
</style>
@endsection
