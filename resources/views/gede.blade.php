<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Keuangan - Gede</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

    <div class="max-w-5xl mx-auto py-10 px-4 sm:px-6">
        <!-- Header -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Manajemen Keuangan</h1>
                <p class="text-sm text-slate-500">Modul CRUD Pribadi — Gede</p>
            </div>
            <a href="{{ url('/gede') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                &larr; Kembali ke Beranda
            </a>
        </div>

        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <!-- Notifikasi Error Validasi -->
        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-rose-50 border border-rose-200 p-4 text-sm text-rose-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Ringkasan Saldo -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pemasukan</p>
                <p class="mt-2 text-2xl font-bold text-emerald-600">
                    Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pengeluaran</p>
                <p class="mt-2 text-2xl font-bold text-rose-600">
                    Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Saldo Akhir</p>
                <p class="mt-2 text-2xl font-bold {{ $saldo >= 0 ? 'text-indigo-600' : 'text-rose-600' }}">
                    Rp {{ number_format($saldo, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <!-- Form Tambah / Edit Transaksi -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-8">
            <h2 class="text-lg font-semibold text-slate-800 mb-4">
                {{ isset($editData) ? 'Edit Transaksi' : 'Tambah Transaksi Baru' }}
            </h2>

            <form action="{{ isset($editData) ? route('gede.update', $editData->id) : route('gede.store') }}" method="POST">
                @csrf
                @if (isset($editData))
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    <!-- Tanggal -->
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal</label>
                        <input type="date" name="tanggal"
                            value="{{ old('tanggal', isset($editData) ? $editData->tanggal->format('Y-m-d') : date('Y-m-d')) }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none" required>
                    </div>

                    <!-- Jenis -->
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Jenis</label>
                        <select name="jenis"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none" required>
                            <option value="pemasukan" {{ old('jenis', $editData->jenis ?? '') === 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                            <option value="pengeluaran" {{ old('jenis', $editData->jenis ?? '') === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                        </select>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Kategori</label>
                        <input type="text" name="kategori" placeholder="Contoh: Konsumsi, Gaji"
                            value="{{ old('kategori', $editData->kategori ?? '') }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none" required>
                    </div>

                    <!-- Keterangan -->
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Keterangan</label>
                        <input type="text" name="keterangan" placeholder="Deskripsi transaksi"
                            value="{{ old('keterangan', $editData->keterangan ?? '') }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none" required>
                    </div>

                    <!-- Nominal -->
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Nominal (Rp)</label>
                        <input type="number" name="nominal" min="1" placeholder="50000"
                            value="{{ old('nominal', $editData->nominal ?? '') }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none" required>
                    </div>
                </div>

                <div class="mt-4 flex items-center gap-3">
                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">
                        {{ isset($editData) ? 'Simpan Perubahan' : 'Tambah Transaksi' }}
                    </button>

                    @if (isset($editData))
                        <a href="{{ route('gede.index') }}"
                            class="rounded-lg bg-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-300 transition">
                            Batal
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Riwayat Transaksi -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-lg font-semibold text-slate-800">Riwayat Transaksi</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase text-slate-500">
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Keterangan</th>
                            <th class="py-3 px-4">Jenis</th>
                            <th class="py-3 px-4 text-right">Nominal</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @forelse ($transaksis as $index => $item)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4 text-slate-500">{{ $index + 1 }}</td>
                                <td class="py-3 px-4 whitespace-nowrap">{{ $item->tanggal->format('d M Y') }}</td>
                                <td class="py-3 px-4">{{ $item->kategori }}</td>
                                <td class="py-3 px-4">{{ $item->keterangan }}</td>
                                <td class="py-3 px-4">
                                    @if ($item->jenis === 'pemasukan')
                                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                            Pemasukan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-medium text-rose-700">
                                            Pengeluaran
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right font-semibold whitespace-nowrap {{ $item->jenis === 'pemasukan' ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $item->jenis === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('gede.edit', $item->id) }}"
                                            class="rounded bg-amber-100 px-2.5 py-1 text-xs font-medium text-amber-700 hover:bg-amber-200">
                                            Edit
                                        </a>
                                        <form action="{{ route('gede.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="rounded bg-rose-100 px-2.5 py-1 text-xs font-medium text-rose-700 hover:bg-rose-200">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    Belum ada data transaksi keuangan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>