<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Sirkulasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
            text-transform: uppercase;
            font-size: 11px;
        }
        .status-dipinjam {
            color: #d97706; /* Kuning/Orange gelap */
            font-weight: bold;
        }
        .status-kembali {
            color: #16a34a; /* Hijau gelap */
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
            font-style: italic;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Laporan Sirkulasi PerpusDigital</h1>
        <p>Data Analytics & Records</p>
        @if($tgl_mulai && $tgl_selesai)
            <p>Periode: {{ $tgl_mulai }} s/d {{ $tgl_selesai }}</p>
        @else
            <p>Periode: Semua Data</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporans as $index => $l)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    <strong>{{ $l->user->name ?? 'User Terhapus' }}</strong><br>
                    <span style="font-size: 10px; color: #666;">{{ $l->user->email ?? '-' }}</span>
                </td>
                <td>{{ $l->buku->judul ?? 'Buku Terhapus' }}</td>
                <td>{{ $l->tanggal_pinjam }}</td>
                <td>{{ $l->tanggal_kembali ?? '-' }}</td>
                <td class="{{ $l->status == 'dipinjam' ? 'status-dipinjam' : 'status-kembali' }}">
                    {{ strtoupper($l->status) }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px;">Belum ada data peminjaman di periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('Y-m-d H:i:s') }}</p>
    </div>

</body>
</html>