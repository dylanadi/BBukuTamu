<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tamu Pameran</title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 24px 16px;
            color: #1f2937;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 10px 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }
        th {
            background: #f9fafb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Daftar Tamu ({{ $guests->count() }})</h1>
            <a href="{{ route('guests.create') }}">+ Form Buku Tamu</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($guests as $guest)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $guest->nama }}</td>
                        <td>{{ $guest->telp }}</td>
                        <td>{{ $guest->alamat }}</td>
                        <td>{{ $guest->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada tamu yang mengisi buku tamu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
