<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Penduduk</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        h1 { text-align: center; font-size: 18px; margin-bottom: 20px; }

        .cards { display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 20px; }
        .card {
            flex: 1;
            border: 2px solid;
            border-radius: 8px;
            padding: 12px;
            min-width: 150px;
        }
        .red { background: #FEE2E2; border-color: #DC2626; }
        .yellow { background: #FEF3C7; border-color: #CA8A04; }
        .green { background: #DCFCE7; border-color: #16A34A; }
        .blue { background: #DBEAFE; border-color: #2563EB; }
        .purple { background: #EDE9FE; border-color: #7C3AED; }

        .card-title { font-size: 12px; margin: 0; }
        .card-value { font-size: 20px; font-weight: bold; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 6px; font-size: 11px; }
        th { background: #E5E7EB; text-transform: uppercase; }
        tr:nth-child(even) { background: #F9FAFB; }
    </style>
</head>
<body>
    <h1>Data Induk Penduduk</h1>

    {{-- Tabel Penduduk --}}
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
            @php $no=1; @endphp
            @foreach ($residents as $householdId => $householdResidents)
                @php $firstResident = $householdResidents->first(); @endphp
                <tr>
                    <td colspan="3"><b>No KK:</b> {{ $firstResident->household->nomor_kartu_keluarga }}</td>
                    <td colspan="9"><b>Alamat:</b> {{ $firstResident->household->alamat }}</td>
                </tr>
                @foreach ($householdResidents as $resident)
                    <tr>
                        <td>{{ $no++ }}</td>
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
</body>
</html>
