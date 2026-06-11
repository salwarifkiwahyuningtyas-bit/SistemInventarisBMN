<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Tambah Inventaris</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-lg border-0">

        <div class="card-header bg-primary text-white">

            <h3 class="mb-0">
                Form Tambah Data Inventaris
            </h3>

        </div>

        <div class="card-body">

            <form action="/inventaris" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Kode Aset
                    </label>

                    <input type="text"
                           name="kode_aset"
                           value="{{ old('kode_aset') }}"
                           class="form-control">

                    @error('kode_aset')
                        <div class="text-danger small">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Nama Barang
                    </label>

                    <input type="text"
                           name="nama_barang"
                           value="{{ old('nama_barang') }}"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Kategori
                    </label>

                    <select name="kategori" class="form-select">

                        <option value="">-- Pilih Kategori --</option>

                        <option value="Mebel">Mebel</option>

                        <option value="Elektronik">Elektronik</option>

                        <option value="Kendaraan">Kendaraan</option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Lokasi Ruangan
                    </label>

                    <select name="ruangan_id" class="form-select">

                        <option value="">
                            -- Pilih Ruangan --
                        </option>

                        @foreach($ruangans as $ruangan)

                            <option value="{{ $ruangan->id }}"
                                {{ old('ruangan_id') == $ruangan->id ? 'selected' : '' }}>

                                {{ $ruangan->nama_ruangan }}
                                -
                                {{ $ruangan->gedung }}

                            </option>

                        @endforeach

                    </select>

                    @error('ruangan_id')
                        <div class="text-danger small">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Foto Fisik Aset
                    </label>

                    <input type="file"
                           name="foto_aset"
                           accept="image/*"
                           class="form-control">

                    @error('foto_aset')
                        <div class="text-danger small">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Tanggal Diterima
                    </label>

                    <input type="date"
                           name="tanggal_diterima"
                           value="{{ old('tanggal_diterima') }}"
                           class="form-control">

                </div>

                <div class="mb-4">

                    <label class="form-label fw-bold">
                        Kondisi
                    </label>

                    <select name="kondisi" class="form-select">

                        <option value="">-- Pilih Kondisi --</option>

                        <option value="Baik">Baik</option>

                        <option value="Rusak ringan">Rusak ringan</option>

                        <option value="Rusak berat">Rusak berat</option>

                    </select>

                </div>

                <button type="submit" class="btn btn-primary">

                    Simpan Data

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>