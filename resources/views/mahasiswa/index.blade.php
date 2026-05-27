@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Daftar Mahasiswa</h4>
    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">+ Tambah</a>
</div>

<table class="table table-bordered table-hover">
    <thead class="table-primary">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Jurusan</th>
            <th>Angkatan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($mahasiswas as $i => $mhs)
        <tr>
            <td>{{ $mahasiswas->firstItem() + $i }}</td>
            <td>{{ $mhs->nim }}</td>
            <td>{{ $mhs->nama }}</td>
            <td>{{ $mhs->email }}</td>
            <td>{{ $mhs->jurusan }}</td>
            <td>{{ $mhs->angkatan }}</td>
            <td>
                <a href="{{ route('mahasiswa.show', $mhs) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('mahasiswa.edit', $mhs) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('mahasiswa.destroy', $mhs) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">Belum ada data mahasiswa.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $mahasiswas->links() }}
@endsection