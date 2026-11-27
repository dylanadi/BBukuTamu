<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Pameran</title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 24px 16px;
            color: #1f2937;
        }
        .card {
            max-width: 440px;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }
        h1 {
            margin: 0 0 6px;
            font-size: 22px;
        }
        p {
            margin: 0 0 20px;
            color: #6b7280;
            font-size: 14px;
        }
        .field {
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 6px;
        }
        input, textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
        }
        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 4px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Buku Tamu Pameran</h1>
        <p>Silakan isi data berikut untuk melanjutkan ke E-Katalog.</p>

        <form action="{{ route('guests.store') }}" method="POST">
            @csrf

            <div class="field">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
                @error('nama')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="telp">No. HP</label>
                <input type="tel" id="telp" name="telp" value="{{ old('telp') }}" placeholder="08xxxxxxxxxx" required>
                @error('telp')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
                @error('alamat')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Simpan & Buka E-Katalog</button>
        </form>
    </div>
</body>
</html>
