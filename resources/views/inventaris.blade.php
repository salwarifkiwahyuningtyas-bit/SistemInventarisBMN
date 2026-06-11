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

        @if(auth()->user()->role == 'admin')

            <a href="/inventaris/create" class="btn btn-primary">
                Tambah Aset
            </a>

        @endif

    </div>

    <table class="table table-bordered table-hover bg-white">

        <tr class="table-primary">

            <th>Kode Aset</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Lokasi Ruangan</th>
            <th>Foto Aset</th>
            <th>Tanggal Diterima</th>
            <th>Kondisi</th>

            @if(auth()->user()->role == 'admin')
                <th>Aksi</th>
            @endif

        </tr>

        @foreach ($dataInventaris as $inventaris)

        <tr>

            <td>{{ $inventaris->kode_aset }}</td>

            <td>{{ $inventaris->nama_barang }}</td>

            <td>{{ $inventaris->kategori }}</td>

            <td>
                {{ $inventaris->ruangan->nama_ruangan ?? 'Belum ada Ruangan' }}
            </td>

            <td>

                @if($inventaris->foto_aset)

                    <img src="{{ asset('storage/' . $inventaris->foto_aset) }}"
                         width="80"
                         alt="Foto Aset">

                @else

                    <span class="text-muted">
                        Tidak ada foto
                    </span>

                @endif

            </td>

            <td>{{ $inventaris->tanggal_diterima }}</td>

            <td>{{ $inventaris->kondisi }}</td>

            @if(auth()->user()->role == 'admin')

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

            @endif

        </tr>

        @endforeach

    </table>

</div>

</body>

</html>