<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Edit Inventaris</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-lg border-0">

        <div class="card-header bg-primary text-white">

            <h3 class="mb-0">
                Form Edit Data Inventaris
            </h3>

        </div>

        <div class="card-body">

            <form action="/inventaris/{{ $inventaris->id }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Kode Aset
                    </label>

                    <input type="text"
                           name="kode_aset"
                           value="{{ old('kode_aset', $inventaris->kode_aset) }}"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Nama Barang
                    </label>

                    <input type="text"
                           name="nama_barang"
                           value="{{ old('nama_barang', $inventaris->nama_barang) }}"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Kategori
                    </label>

                    <select name="kategori" class="form-select">

                        <option value="Mebel"
                            {{ $inventaris->kategori == 'Mebel' ? 'selected' : '' }}>
                            Mebel
                        </option>

                        <option value="Elektronik"
                            {{ $inventaris->kategori == 'Elektronik' ? 'selected' : '' }}>
                            Elektronik
                        </option>

                        <option value="Kendaraan"
                            {{ $inventaris->kategori == 'Kendaraan' ? 'selected' : '' }}>
                            Kendaraan
                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Lokasi
                    </label>

                    <input type="text"
                           name="lokasi"
                           value="{{ old('lokasi', $inventaris->lokasi) }}"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Tanggal Diterima
                    </label>

                    <input type="date"
                           name="tanggal_diterima"
                           value="{{ old('tanggal_diterima', $inventaris->tanggal_diterima) }}"
                           class="form-control">

                </div>

                <div class="mb-4">

                    <label class="form-label fw-bold">
                        Kondisi
                    </label>

                    <select name="kondisi" class="form-select">

                        <option value="Baik"
                            {{ $inventaris->kondisi == 'Baik' ? 'selected' : '' }}>
                            Baik
                        </option>

                        <option value="Rusak ringan"
                            {{ $inventaris->kondisi == 'Rusak ringan' ? 'selected' : '' }}>
                            Rusak ringan
                        </option>

                        <option value="Rusak berat"
                            {{ $inventaris->kondisi == 'Rusak berat' ? 'selected' : '' }}>
                            Rusak berat
                        </option>

                    </select>

                </div>

                <button type="submit"
                        class="btn btn-primary">

                    Update Data

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>