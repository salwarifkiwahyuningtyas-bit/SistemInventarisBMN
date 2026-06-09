<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Data Aset BMN</title>
</head>
<body class="bg-light">

<div class="container-fluid p-5">

<h1>Data Inventarisasi Aset BMN Fakultas</h1>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="d-flex justify-content mb-3">
    <a href="/aset/create" class="btn btn-primary">
        Tambah Aset
    </a>
</div>

<table class="table table-bordered table-hover bg-white">

<tr class="table-primary">
    <th>Kode Aset</th>
    <th>Nama Barang</th>
    <th>Kategori</th>
    <th>Lokasi Ruangan</th>
    <th>Tahun Perolehan</th>
    <th>Kondisi</th>
    <th>Aksi</th>
</tr>

@foreach ($dataAset as $aset)

<tr>
    <td>{{ $aset->kode_aset }}</td>
    <td>{{ $aset->nama_barang }}</td>
    <td>{{ $aset->kategori_barang }}</td>
    <td>{{ $aset->lokasi_ruangan }}</td>
    <td>{{ $aset->tahun_perolehan }}</td>
    <td>{{ $aset->kondisi }}</td>

    <td>
        <a href="/aset/{{ $aset->id }}/edit"
           class="btn btn-primary btn-sm">
            Edit
        </a>

        <form action="/aset/{{ $aset->id }}"
              method="POST"
              style="display:inline;"
              onsubmit="return confirm('Yakin ingin menghapus data aset ini?')">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn btn-danger btn-sm">
                Hapus
            </button>

        </form>
    </td>
</tr>

@endforeach

</table>

</div>

</body>
</html>