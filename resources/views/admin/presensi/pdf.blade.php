<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 16px; color: #2563EB; margin-bottom: 2px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 7px; text-align: left; }
        th { background: #2563EB; color: #fff; }
        tr:nth-child(even) td { background: #f1f5f9; }
    </style>
</head>
<body>
    <h1>Laporan Presensi</h1>
    <p>Dicetak: {{ now()->format('d M Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th><th>Nama</th><th>NIM</th><th>Matkul</th><th>Masuk</th>
                <th>Pulang</th><th>Status</th><th>Alamat Masuk</th><th>Alamat Pulang</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($presensi as $row)
                <tr>
                    <td>{{ \Illuminate\Support\Carbon::parse($row->date)->format('d M Y') }}</td>
                    <td>{{ $row->user?->name }}</td>
                    <td>{{ $row->user?->nim }}</td>
                    <td>{{ $row->course ? $row->course->code.' — '.$row->course->name : '-' }}</td>
                    <td>{{ $row->check_in_at ? \Illuminate\Support\Carbon::parse($row->check_in_at)->format('H:i') : '-' }}</td>
                    <td>{{ $row->check_out_at ? \Illuminate\Support\Carbon::parse($row->check_out_at)->format('H:i') : '-' }}</td>
                    <td>{{ $row->check_in_status ?? '-' }}</td>
                    <td>{{ $row->check_in_address ?? '-' }}</td>
                    <td>{{ $row->check_out_address ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align:center;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
