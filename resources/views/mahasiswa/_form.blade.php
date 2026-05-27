@php $mhs = $mahasiswa ?? null; @endphp

<div class="mb-3">
    <label class="form-label">NIM</label>
    <input type="text" name="nim" class="form-control @error('nim') is-invalid @enderror"
           value="{{ old('nim', $mhs->nim ?? '') }}">
    @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $mhs->nama ?? '') }}">
    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $mhs->email ?? '') }}">
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Jurusan</label>
    <input type="text" name="jurusan" class="form-control @error('jurusan') is-invalid @enderror"
           value="{{ old('jurusan', $mhs->jurusan ?? '') }}">
    @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Angkatan</label>
    <input type="text" name="angkatan" class="form-control @error('angkatan') is-invalid @enderror"
           value="{{ old('angkatan', $mhs->angkatan ?? '') }}" maxlength="4">
    @error('angkatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>