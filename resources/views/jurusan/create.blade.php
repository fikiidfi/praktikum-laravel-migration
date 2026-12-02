<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jurusan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        h1 {
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }

        input, select, textarea {
            width: 100%;
            max-width: 450px;
            padding: 9px;
            box-sizing: border-box;
        }

        button {
            padding: 10px 18px;
            cursor: pointer;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <h1>Tambah Data Jurusan</h1>

    <form action="{{ route('jurusan.store') }}" method="POST">
        @csrf

        {{-- Kode Jurusan --}}
        <div class="form-group">
            <label>Kode Jurusan</label>

            <input type="text" id="kode" name="kode"
                value="{{ old('kode') }}" readonly>

            @error('kode')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Nama Jurusan --}}
        <div class="form-group">
            <label>Nama Jurusan</label>

            <input type="text" id="nama" name="nama"
                value="{{ old('nama') }}">

            @error('nama')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Jenjang Pendidikan --}}
        <div class="form-group">
            <label>Jenjang Pendidikan</label>

            <select name="jenjang">
                <option value="">-- Pilih Jenjang --</option>

                <option value="S1" {{ old('jenjang') == 'S1' ? 'selected' : '' }}>S1</option>
                <option value="S2" {{ old('jenjang') == 'S2' ? 'selected' : '' }}>S2</option>
                <option value="S3" {{ old('jenjang') == 'S3' ? 'selected' : '' }}>S3</option>
            </select>

            @error('jenjang')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Akreditasi --}}
        <div class="form-group">
            <label>Akreditasi</label>

            <select name="akreditasi">
                <option value="">-- Pilih Akreditasi --</option>

                <option value="Unggul" {{ old('akreditasi') == 'Unggul' ? 'selected' : '' }}>Unggul</option>
                <option value="Baik Sekali" {{ old('akreditasi') == 'Baik Sekali' ? 'selected' : '' }}>Baik Sekali</option>
                <option value="Baik" {{ old('akreditasi') == 'Baik' ? 'selected' : '' }}>Baik</option>
            </select>

            @error('akreditasi')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Status Aktif --}}
        <div class="form-group">
            <label>Status Aktif</label>

            <select name="status_aktif">
                <option value="">-- Pilih Status --</option>

                <option value="Aktif" {{ old('status_aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Nonaktif" {{ old('status_aktif') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>

            @error('status_aktif')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Keterangan --}}
        <div class="form-group">
            <label>Keterangan</label>

            <textarea name="keterangan" rows="4">{{ old('keterangan') }}</textarea>

            @error('keterangan')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol --}}
        <button type="submit">Simpan</button>

        <a href="{{ route('jurusan.index') }}">Kembali</a>

    </form>

    <script>
        // Membuat kode jurusan secara otomatis
        const nama = document.getElementById('nama');
        const kode = document.getElementById('kode');

        nama.addEventListener('input', function () {
            let kata = this.value.trim().split(/\s+/);

            if (this.value.trim() === '') {
                kode.value = '';
            } else if (kata.length === 1) {
                kode.value = kata[0].substring(0, 2).toUpperCase();
            } else {
                kode.value = kata.slice(0, 2)
                    .map(k => k.charAt(0).toUpperCase())
                    .join('');
            }
        });
    </script>

</body>
</html>
