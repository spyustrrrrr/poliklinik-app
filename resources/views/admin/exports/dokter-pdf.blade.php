<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Dokter</title>
    @include('admin.exports._style')
</head>
<body>
    <h2>Data Dokter</h2>
    <div class="sub">Poliklinik &middot; Dicetak {{ now()->format('d/m/Y H:i') }} &middot; Total {{ $dokters->count() }} dokter</div>

    <table>
        <thead>
            <tr>
                <th>No</th><th>Nama Dokter</th><th>Email</th><th>No. KTP</th>
                <th>No. HP</th><th>Alamat</th><th>Poli</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dokters as $dokter)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $dokter->nama }}</td>
                <td>{{ $dokter->email }}</td>
                <td>{{ $dokter->no_ktp }}</td>
                <td>{{ $dokter->no_hp }}</td>
                <td>{{ $dokter->alamat }}</td>
                <td>{{ optional($dokter->poli)->nama_poli ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="7" class="center">Belum ada data dokter</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
