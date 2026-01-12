<!DOCTYPE html>
<html>
<head>
    <title>Laporan Poliklinik PNL</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { margin-top: 30px; text-align: right; font-style: italic; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN HARIAN POLIKLINIK PNL</h2>
        <p>Tanggal: {{ now()->format('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Mahasiswa</th>
                <th>No Antrian</th>
                <th>Diagnosa</th>
                <th>Resep Obat</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pasien as $key => $p)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $p->user->name }}</td>
                <td>{{ $p->no_antrian }}</td>
                <td>{{ $p->diagnosa ?? '-' }}</td>
                <td>{{ $p->resep ?? '-' }}</td>
                <td>{{ strtoupper($p->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>