<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Jurnal Mengajar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
            text-align: left;
        }
        th {
            background: #f2f2f2;
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        .header h3 {
            margin: 0;
        }
        .kop {
            text-align: center;
        }
        .kop h2, .kop p {
            margin: 0;
            line-height: 1.4;
        }
    </style>
</head>
<body>
    <div class="kop">
        <h2 style="margin: 0; font-weight: 700;">SMK NEGERI 12 GARUT</h2>
        <p style="margin: 0;">Jl. Cimanuk No.285, Pataruman, Kec. Tarogong Kidul, Kabupaten Garut, Jawa Barat 44151</p>
        <p style="margin: 0;">Telp : 0896-5563-6255</p>
    </div>
    <hr style="border: 0; border-top: 2px solid #000; margin: 8px 0 14px 0;">
    <div class="header">
        <h3>LAPORAN JURNAL MENGAJAR</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Mapel</th>
                <th>Kelas</th>
                <th>Materi</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($agendas as $agenda)
                @if($agenda->schedule)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ \Carbon\Carbon::parse($agenda->tanggal)->format('d/m/Y') }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($agenda->schedule->jam_mulai)->format('H:i') }} - 
                        {{ \Carbon\Carbon::parse($agenda->schedule->jam_selesai)->format('H:i') }}
                    </td>
                    <td>{{ $agenda->schedule->mapel->namamapel ?? '-' }}</td>
                    <td>{{ $agenda->schedule->kelas->kelas ?? '-' }}</td>
                    <td>{{ $agenda->materi }}</td>
                    <td>
                        @php
                            $photoPath = !empty($agenda->foto_kegiatan) && file_exists(public_path($agenda->foto_kegiatan))
                                ? public_path($agenda->foto_kegiatan)
                                : (!empty($agenda->photo) && file_exists(public_path($agenda->photo))
                                    ? public_path($agenda->photo)
                                    : null);
                        @endphp
                        @if($photoPath)
                            <img src="{{ $photoPath }}" width="80" alt="foto">
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @endif
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

