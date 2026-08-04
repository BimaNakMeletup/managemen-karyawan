<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Karyawan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1e1b4b;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #1e1b4b;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #1e1b4b;
            color: #fff;
            font-size: 11px;
            text-transform: uppercase;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
            color: #666;
        }
        @page {
            size: auto;
            margin: 15mm;
        }
        @media print {
            body {
                margin: 0;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="background: #4f46e5; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: bold;">
            Cetak / Download PDF
        </button>
    </div>

    <div class="header">
        <h2>Laporan Data Karyawan</h2>
        <p>Dicetak Pada: {{ date('d F Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">NO</th>
                <th>NIP</th>
                <th>NAMA KARYAWAN</th>
                <th>EMAIL</th>
                <th>JABATAN</th>
                <th>DEPARTEMEN</th>
                <th>TGL DAFTAR</th>
            </tr>
        </thead>
        <tbody>
            @forelse($karyawan as $index => $item)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $item->nip }}</td>
                <td><strong>{{ $item->nama }}</strong></td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->jabatan }}</td>
                <td>{{ $item->departemen ? $item->departemen->nama_departemen : '-' }}</td>
                <td>{{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Belum ada data karyawan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>StaffHub Pro Management System</p>
    </div>

</body>
</html>
