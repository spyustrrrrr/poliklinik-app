<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pasien</title>
    @include('admin.exports._style')
</head>
<body>
    <h2>Data Pasien</h2>
    <div class="sub">Poliklinik &middot; Dicetak {{ now()->format('d/m/Y H:i') }} &middot; Total {{ $pasiens->count() }} pasien</div>

    <table>
        <thead>
            <tr>
                <th>No</th><th>Nama Pasien</th><th>Email</th><th>No. KTP</th>
                <th>No. HP</th><th>Alamat</th><th>No. RM</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pasiens as $pasien)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pasien->nama }}</td>
                <td>{{ $pasien->email }}</td>
                <td>{{ $pasien->no_ktp }}</td>
                <td>{{ $pasien->no_hp }}</td>
                <td>{{ $pasien->alamat }}</td>
                <td>{{ $pasien->no_rm ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="7" class="center">Belum ada data pasien</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
