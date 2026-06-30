<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>KRS - {{ $user->name ?? '' }}</title>
    <style>
        body { font-family: DejaVu Sans, Helvetica, Arial, sans-serif; font-size: 12px; color: #111; }
        .header { text-align: center; margin-bottom: 10px; }
        .univ { font-size: 16px; font-weight: bold; }
        .meta { margin-top: 6px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px 8px; }
        th { background: #f2f2f2; font-weight: bold; }
        .right { text-align: right; }
        .footer { margin-top: 20px; }
        .signature { width: 45%; display: inline-block; vertical-align: top; }
        .sig-line { margin-top: 60px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="univ">UNIVERSITAS SIAKAD</div>
        <div class="meta">Sistem Informasi Akademik</div>
    </div>

    <div>
        <table style="border:0;">
            <tr>
                <td style="border:0; padding:0; width:50%;">
                    <strong>Nama:</strong> {{ $user->name ?? '-' }}<br>
                    <strong>NPM:</strong> {{ $user->email ?? '-' }}
                </td>
                <td style="border:0; padding:0; width:50%; text-align:right;">
                    <strong>Semester:</strong> {{ $semester }}<br>
                </td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:8%;">No</th>
                <th>Kode MK</th>
                <th>Nama Mata Kuliah</th>
                <th style="width:12%;">SKS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($krsList as $i => $item)
                @php
                    $mk = data_get($item, 'matakuliah') ?: (object) ['kode_matakuliah'=>data_get($item,'kode_matakuliah','-'),'nama_matakuliah'=>data_get($item,'nama','-'),'sks'=>data_get($item,'sks',0)];
                @endphp
                <tr>
                    <td class="right">{{ $loop->iteration }}</td>
                    <td>{{ $mk->kode_matakuliah ?? '-' }}</td>
                    <td>{{ $mk->nama_matakuliah ?? ($mk->nama ?? '-') }}</td>
                    <td class="right">{{ $mk->sks ?? 0 }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center; padding:20px;">Belum ada mata kuliah</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <div style="text-align:right; font-weight:bold;">Total SKS: {{ $totalSKS ?? 0 }}</div>

        <div style="margin-top:30px;">
            <div class="signature">
                Mengetahui,<br>
                Dosen Wali
                <div class="sig-line">(_________________________)</div>
            </div>
            <div class="signature" style="float:right; text-align:left;">
                Mahasiswa,<br>
                {{ $user->name ?? '' }}
                <div class="sig-line">(_________________________)</div>
            </div>
        </div>
    </div>
</body>
</html>