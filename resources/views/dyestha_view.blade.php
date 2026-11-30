<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Modul Dyestha</title>
    <style>
        body { font-family: sans-serif; max-width: 720px; margin: 40px auto; padding: 0 16px; color: #111; }
        h2 { font-size: 20px; margin-bottom: 16px; }
        input, textarea, button { padding: 8px 10px; border: 1px solid #ccc; font-size: 14px; }
        input, textarea { width: 100%; box-sizing: border-box; margin-bottom: 10px; }
        button { background: #111; color: #fff; border: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; font-size: 14px; }
        th { background: #f5f5f5; }
        .aksi { display: flex; gap: 8px; align-items: center; }
        a { color: #111; text-decoration: underline; font-size: 14px; }
    </style>
</head>
<body>
    <h2>{{ $editItem ? 'Edit Data' : 'Tambah Data' }}</h2>

    <form action="{{ $editItem ? '/dyestha/' . $editItem->id : '/dyestha' }}" method="POST">
        @csrf
        @if($editItem)
            @method('PUT')
        @endif
        <input type="text" name="judul" placeholder="Judul" value="{{ $editItem->judul ?? '' }}" required>
        <textarea name="keterangan" rows="2" placeholder="Keterangan (opsional)">{{ $editItem->keterangan ?? '' }}</textarea>
        <button type="submit">{{ $editItem ? 'Simpan Perubahan' : 'Tambah' }}</button>
        @if($editItem)
            <a href="/dyestha" style="margin-left: 10px;">Batal</a>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td class="aksi">
                        <a href="/dyestha?edit={{ $item->id }}">Edit</a>
                        <form action="/dyestha/{{ $item->id }}" method="POST" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:#555;">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>