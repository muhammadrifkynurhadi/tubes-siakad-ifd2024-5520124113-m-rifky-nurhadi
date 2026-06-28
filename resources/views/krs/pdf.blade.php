<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>KRS - {{ $mahasiswa->nama }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; color: #334155; line-height: 1.5; }
        h2 { text-align: center; margin: 4px 0; color: #1e3a8a; font-weight: bold; letter-spacing: -0.5px; }
        h4 { text-align: center; margin: 4px 0; color: #64748b; font-weight: normal; }
        p { text-align: center; margin: 2px 0; color: #94a3b8; font-size: 10px; }
        .meta-table { width: 100%; border-collapse: collapse; margin-top: 20px; margin-bottom: 20px; }
        .meta-table td { padding: 6px 10px; border-bottom: 1px solid #f1f5f9; font-size: 12px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .data-table th { background: #1e3a8a; color: #ffffff; padding: 10px 12px; font-weight: bold; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
        .data-table td { padding: 9px 12px; border-bottom: 1px solid #e2e8f0; color: #334155; }
        .data-table tr:last-child td { border-bottom: 2px solid #1e3a8a; }
        .total { text-align: right; font-weight: bold; margin-top: 15px; font-size: 13px; color: #1e3a8a; }
        .footer { margin-top: 50px; text-align: right; font-size: 11px; color: #475569; line-height: 1.6; }
    </style>
</head>
<body>
    <h2>KARTU RENCANA STUDI (KRS)</h2>
    <h4>Sistem Informasi Akademik Sederhana</h4>
    <p>Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB</p>

    <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 15px 0;">

    <table class="meta-table">
        <tr>
            <td width="100"><strong>Nama</strong></td>
            <td>: {{ $mahasiswa->nama }}</td>
            <td width="100"><strong>NPM</strong></td>
            <td>: {{ $mahasiswa->npm }}</td>
        </tr>
        <tr>
            <td><strong>Dosen Wali</strong></td>
            <td>: {{ $mahasiswa->dosenWali->nama ?? '-' }}</td>
            <td><strong>Total SKS</strong></td>
            <td>: {{ $totalSks }} SKS</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th style="width: 100px;">Kode MK</th>
                <th>Nama Mata Kuliah</th>
                <th style="width: 80px;">SKS</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($krs as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->kode_matakuliah }}</td>
                <td>{{ $item->mataKuliah->nama_matakuliah ?? '-' }}</td>
                <td>{{ $item->mataKuliah->sks ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center; color:#888;">
                    Belum ada mata kuliah yang diambil.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <p class="total">Total SKS: {{ $totalSks }}</p>

    <div class="footer">
        Bandung, {{ now()->format('d F Y') }}<br><br><br>
        <strong>{{ $mahasiswa->nama }}</strong><br>
        NPM: {{ $mahasiswa->npm }}
    </div>
</body>
</html>