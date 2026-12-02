<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Data Jurusan</title>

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

        .form-container {
            border: 1px solid #999;
            padding: 15px;
            max-width: 650px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #999;
            border-radius: 4px;
        }

        button {
            padding: 10px 18px;
            cursor: pointer;
        }

        .error {
            color: red;
            font-size: 13px;
        }

        .aksi {
            margin-top: 20px;
        }

        .aksi a {
            margin-left: 15px;
        }
    </style>
</head>

<body>

    <h1>Ubah Data Jurusan</h1>

    <p>Silakan ubah data jurusan pada form berikut.</p>

    <div class="form-container">

        <form action="{{ route('jurusan.update', $jurusan->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            {{-- Kode Jurusan --}}
            <div class="form-group">
                <label>Kode Jurusan</label>

                <input type="text"
                       name="kode"
                       value="{{ old('kode', $jurusan->kode) }}">

                @error('kode')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Nama Jurusan --}}
            <div class="form-group">
                <label>Nama Jurusan</label>

                <input type="text"
                       name="nama"
                       value="{{ old('nama', $jurusan->nama) }}">

                @error('nama')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Jenjang Pendidikan --}}
            <div class="form-group">
                <label>Jenjang Pendidikan</label>

                <select name="jenjang">
                    <option value="">-- Pilih Jenjang --</option>

                    <option value="S1" {{ old('jenjang', $jurusan->jenjang) == 'S1' ? 'selected' : '' }}>S1</option>

                    <option value="S2" {{ old('jenjang', $jurusan->jenjang) == 'S2' ? 'selected' : '' }}>S2</option>

                    <option value="S3" {{ old('jenjang', $jurusan->jenjang) == 'S3' ? 'selected' : '' }}>S3</option>
                </select>

                @error('jenjang')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Akreditasi --}}
            <div class="form-group">
                <label>Akreditasi</label>

                <select name="akreditasi">
                    <option value="">-- Pilih Akreditasi --</option>

                    <option value="Unggul" {{ old('akreditasi', $jurusan->akreditasi) == 'Unggul' ? 'selected' : '' }}>Unggul</option>

                    <option value="Baik Sekali" {{ old('akreditasi', $jurusan->akreditasi) == 'Baik Sekali' ? 'selected' : '' }}>Baik Sekali</option>

                    <option value="Baik" {{ old('akreditasi', $jurusan->akreditasi) == 'Baik' ? 'selected' : '' }}>Baik</option>
                </select>

                @error('akreditasi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Status Aktif --}}
            <div class="form-group">
                <label>Status Aktif</label>

                <select name="status_aktif">
                    <option value="">-- Pilih Status --</option>

                    <option value="Aktif" {{ old('status_aktif', $jurusan->status_aktif) == 'Aktif' ? 'selected' : '' }}>Aktif</option>

                    <option value="Nonaktif" {{ old('status_aktif', $jurusan->status_aktif) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>

                @error('status_aktif')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Keterangan --}}
            <div class="form-group">
                <label>Keterangan</label>

                <textarea name="keterangan" rows="4">{{ old('keterangan', $jurusan->keterangan) }}</textarea>

                @error('keterangan')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="aksi">
                <button type="submit">
                    Simpan Perubahan
                </button>

                <a href="{{ route('jurusan.index') }}">
                    Batal
                </a>
            </div>

        </form>

    </div>

</body>
</html>


