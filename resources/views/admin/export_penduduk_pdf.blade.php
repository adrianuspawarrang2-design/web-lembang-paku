<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Penduduk</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        h1 {
            text-align: center;
            margin-bottom: 2px;
        }
        h5 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }
        th {
            background-color: #ddd;
        }
        .group-header {
            background-color: #f0f0f0;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Laporan Data Induk Penduduk</h1>
    <h5>Lembang Paku - Tana Toraja</h5>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>NIK</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>SHDK</th>
                <th>Agama</th>
                <th>Pendidikan</th>
                <th>Pekerjaan</th>
                <th>Nama Ayah</th>
                <th>Nama Ibu</th>
            </tr>
        </thead>
        <tbody>
            @php $noGroup = 1; @endphp
            @foreach ($residents as $kk => $group)
                @php $household = $group->first()->household; @endphp
                <tr class="group-header">
                    <td colspan="3"><strong>No KK:</strong> {{ optional($household)->nomor_kartu_keluarga ?? '-' }}</td>
                    <td colspan="9"><strong>Alamat:</strong> {{ optional($household)->alamat ?? '-' }}</td>
                </tr>
                @foreach ($group as $resident)
                <tr>
                    <td>{{ $noGroup++ }}</td>
                    <td>{{ $resident->nama_lengkap }}</td>
                    <td>{{ $resident->nik }}</td>
                    <td>{{ $resident->tempat_lahir }}</td>
                    <td>{{ $resident->tanggal_lahir }}</td>
                    <td>{{ $resident->jenis_kelamin === 'laki_laki' ? 'Laki-Laki' : 'Perempuan' }}</td>
                    <td>{{ $resident->status_hubungan }}</td>
                    <td>{{ $resident->agama }}</td>
                    <td>{{ $resident->pendidikan }}</td>
                    <td>{{ $resident->pekerjaan }}</td>
                    <td>{{ $resident->nama_lengkap_ayah }}</td>
                    <td>{{ $resident->nama_lengkap_ibu }}</td>
                </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <h2>Data Statistik Penduduk Per-Tahun</h2>
    <table>
        <thead>
            <tr>
                <th>Tahun</th>
                <th>Pertambahan Penduduk</th>
                <th>Pindah Penduduk</th>
                <th>Meninggal Dunia</th>
            </tr>
        </thead>
        <tbody>
            @php
                // gabungkan semua tahun dari 3 sumber agar tidak ada yg terlewat
                $allYears = collect()
                    ->merge($jumlahPerTahun->pluck('tahun'))
                    ->merge($pindahPerTahun->pluck('tahun'))
                    ->merge($meninggalPerTahun->pluck('tahun'))
                    ->unique()
                    ->sort();
            @endphp
    
            @foreach ($allYears as $tahun)
                @php
                    $tambah = $jumlahPerTahun->firstWhere('tahun', $tahun)->jumlah ?? 0;
                    $pindah = $pindahPerTahun->firstWhere('tahun', $tahun)->jumlah ?? 0;
                    $meninggal = $meninggalPerTahun->firstWhere('tahun', $tahun)->jumlah ?? 0;
                @endphp
                <tr>
                    <td>{{ $tahun }}</td>
                    <td>{{ $tambah }}</td>
                    <td>{{ $pindah }}</td>
                    <td>{{ $meninggal }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    
<br>

</body>
</html>
