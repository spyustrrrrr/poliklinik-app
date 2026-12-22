<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Obat</title>
    @include('admin.exports._style')
</head>
<body>
    <h2>Data Obat</h2>
    <div class="sub">Poliklinik &middot; Dicetak {{ now()->format('d/m/Y H:i') }} &middot; Total {{ $obats->count() }} obat</div>

    <table>
        <thead>
            <tr>
                <th>No</th><th>Nama Obat</th><th>Kemasan</th>
                <th class="right">Stok</th><th class="right">Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse($obats as $obat)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $obat->nama_obat }}</td>
                <td>{{ $obat->kemasan ?? '-' }}</td>
                <td class="right">{{ $obat->stok }}</td>
                <td class="right">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="center">Belum ada data obat</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
