<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Jurnal Mengajar</title>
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
    </style>
</head>
<body>
    <div class="header">
        <h3>REKAPITULASI JURNAL MENGAJAR (SEMUA GURU)</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Guru</th>
                <th>Mapel / Kelas</th>
                <th>Materi</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($agendas as $agenda)
                @if($agenda->schedule)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($agenda->tanggal)->format('d/m/Y') }}<br>
                        {{ \Carbon\Carbon::parse($agenda->schedule->jam_mulai)->format('H:i') }} - 
                        {{ \Carbon\Carbon::parse($agenda->schedule->jam_selesai)->format('H:i') }}
                    </td>
                    <td>{{ $agenda->schedule->guru->nama ?? '-' }}</td>
                    <td>
                        {{ $agenda->schedule->mapel->namamapel ?? '-' }}
                        <br>
                        <span style="color: #555;">{{ $agenda->schedule->kelas->kelas ?? '-' }}</span>
                    </td>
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
                    <td colspan="6" style="text-align: center;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

