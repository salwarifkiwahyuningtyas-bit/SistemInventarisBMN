<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Data Inventaris BMN</title>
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

        <a href="/inventaris/create" class="btn btn-primary">
            Tambah Aset
        </a>

    </div>

    <table class="table table-bordered table-hover bg-white">

        <tr class="table-primary">

            <th>Kode Aset</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Lokasi Ruangan</th>
            <th>Tanggal Diterima</th>
            <th>Kondisi</th>
            <th>Aksi</th>

        </tr>

        @foreach ($dataInventaris as $inventaris)

        <tr>

            <td>{{ $inventaris->kode_aset }}</td>

            <td>{{ $inventaris->nama_barang }}</td>

            <td>{{ $inventaris->kategori }}</td>

            <td>{{ $inventaris->lokasi }}</td>

            <td>{{ $inventaris->tanggal_diterima }}</td>

            <td>{{ $inventaris->kondisi }}</td>

            <td>

                <a href="/inventaris/{{ $inventaris->id }}/edit"
                   class="btn btn-primary btn-sm">
                    Edit
                </a>

                <form action="/inventaris/{{ $inventaris->id }}"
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