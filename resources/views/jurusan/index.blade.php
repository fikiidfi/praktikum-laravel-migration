<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Jurusan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #222;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        p {
            margin-bottom: 20px;
        }

        .success {
            background-color: #d4edda;
            border: 1px solid #8bc89a;
            color: #155724;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .tambah {
            display: inline-block;
            margin-bottom: 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #555;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #eee;
        }

        .jumlah {
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <h1>Data Jurusan</h1>

    <p>Daftar data jurusan yang tersimpan.</p>

    {{-- Menampilkan pesan berhasil --}}
    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tombol tambah jurusan --}}
    <div class="tambah">
        <a href="{{ route('jurusan.create') }}">
            + Tambah Jurusan
        </a>
    </div>

    {{-- Tabel data jurusan --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Jurusan</th>
                <th>Nama Jurusan</th>
                <th>Jenjang</th>
                <th>Akreditasi</th>
                <th>Status Aktif</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($jurusans as $j)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $j->kode }}</td>
                    <td>{{ $j->nama }}</td>
                    <td>{{ $j->jenjang }}</td>
                    <td>{{ $j->akreditasi }}</td>
                    <td>{{ $j->status_aktif }}</td>
                    <td>{{ $j->keterangan }}</td>

                    <td>
                        <a href="{{ route('jurusan.edit', $j->id) }}">
                            Ubah
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">
                        Belum ada data jurusan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="jumlah">
        Jumlah data jurusan: {{ $jurusans->count() }}
    </div>

</body>
</html>

