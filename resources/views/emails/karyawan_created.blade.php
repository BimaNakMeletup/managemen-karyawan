<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Karyawan Didaftarkan</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; }
        .card { background-color: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 600px; margin: auto; }
        .header { border-bottom: 2px solid #3b82f6; padding-bottom: 15px; margin-bottom: 20px; }
        .header h2 { color: #1e293b; margin: 0; }
        .content table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .content th, .content td { padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        .content th { background-color: #f8fafc; color: #64748b; }
        .footer { margin-top: 25px; font-size: 12px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <h2>Notifikasi Pendaftaran Karyawan Baru</h2>
        </div>
        <div class="content">
            <p>Halo <strong>{{ $karyawan->nama }}</strong>,</p>
            <p>Data profil karyawan Anda telah berhasil dibuat di sistem kami. Berikut adalah rincian data Anda:</p>
            <table>
                <tr>
                    <th>NIP</th>
                    <td>{{ $karyawan->nip }}</td>
                </tr>
                <tr>
                    <th>Nama Lengkap</th>
                    <td>{{ $karyawan->nama }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $karyawan->email }}</td>
                </tr>
                <tr>
                    <th>Jabatan</th>
                    <td>{{ $karyawan->jabatan }}</td>
                </tr>
                <tr>
                    <th>Departemen</th>
                    <td>{{ $karyawan->departemen ? $karyawan->departemen->nama_departemen : '-' }}</td>
                </tr>
            </table>
        </div>
        <div class="footer">
            <p>Email ini dikirim secara otomatis oleh Sistem Management Karyawan.</p>
        </div>
    </div>
</body>
</html>
