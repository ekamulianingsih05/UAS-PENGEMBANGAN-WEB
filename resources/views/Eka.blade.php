<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk Skincare - Eka</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-rose-50/50 text-slate-800 min-h-screen">

    <!-- Header -->
    <header class="bg-white border-b border-rose-100 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-rose-600">Skincare Inventory — Eka</h1>
                <p class="text-sm text-slate-500">Sistem CRUD Manajemen Produk Skincare</p>
            </div>
            <div class="flex gap-3 text-sm">
                <div class="bg-rose-50 border border-rose-200 px-4 py-2 rounded-lg">
                    <span class="text-slate-500">Total Produk:</span>
                    <span class="font-bold text-rose-600">{{ $produks->count() }}</span>
                </div>
                <div class="bg-emerald-50 border border-emerald-200 px-4 py-2 rounded-lg">
                    <span class="text-slate-500">Total Stok:</span>
                    <span class="font-bold text-emerald-600">{{ $produks->sum('stok') }} pcs</span>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8 space-y-6">

        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-700 font-bold">&times;</button>
            </div>
        @endif

        <!-- Notifikasi Error Validasi -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                <p class="font-semibold mb-1">Terjadi kesalahan input:</p>
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Tambah Produk -->
        <section class="bg-white p-6 rounded-xl shadow-sm border border-rose-100">
            <h2 class="text-lg font-semibold text-slate-800 mb-4">Tambah Produk Skincare Baru</h2>
            <form action="{{ route('eka.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Produk *</label>
                    <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" required
                        placeholder="Contoh: Low pH Good Morning Cleanser"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Merek (Brand) *</label>
                    <input type="text" name="merek" value="{{ old('merek') }}" required
                        placeholder="Contoh: COSRX, Skintific, Wardah"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori *</label>
                    <select name="kategori" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-rose-400">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Cleanser" {{ old('kategori') == 'Cleanser' ? 'selected' : '' }}>Cleanser</option>
                        <option value="Toner" {{ old('kategori') == 'Toner' ? 'selected' : '' }}>Toner</option>
                        <option value="Serum" {{ old('kategori') == 'Serum' ? 'selected' : '' }}>Serum</option>
                        <option value="Moisturizer" {{ old('kategori') == 'Moisturizer' ? 'selected' : '' }}>Moisturizer</option>
                        <option value="Sunscreen" {{ old('kategori') == 'Sunscreen' ? 'selected' : '' }}>Sunscreen</option>
                        <option value="Masker" {{ old('kategori') == 'Masker' ? 'selected' : '' }}>Masker</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp) *</label>
                    <input type="number" name="harga" value="{{ old('harga') }}" min="0" required
                        placeholder="Contoh: 125000"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Stok *</label>
                    <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi / Manfaat</label>
                    <input type="text" name="deskripsi" value="{{ old('deskripsi') }}"
                        placeholder="Keterangan singkat produk..."
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                </div>

                <div class="md:col-span-3 flex justify-end pt-2">
                    <button type="submit"
                        class="bg-rose-600 hover:bg-rose-700 text-white font-medium text-sm px-5 py-2.5 rounded-lg transition cursor-pointer">
                        + Simpan Produk
                    </button>
                </div>
            </form>
        </section>

        <!-- Tabel Daftar Produk -->
        <section class="bg-white rounded-xl shadow-sm border border-rose-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <h2 class="text-lg font-semibold text-slate-800">Daftar Produk Skincare</h2>

                <!-- Form Pencarian -->
                <form action="{{ route('eka.index') }}" method="GET" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama, merek, kategori..."
                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                    <button type="submit"
                        class="bg-slate-800 hover:bg-slate-900 text-white text-sm px-4 py-1.5 rounded-lg transition cursor-pointer">
                        Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('eka.index') }}"
                            class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm px-3 py-1.5 rounded-lg transition">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-rose-50/80 text-slate-600 text-xs uppercase tracking-wider border-b border-rose-100">
                            <th class="py-3.5 px-4">No</th>
                            <th class="py-3.5 px-4">Produk & Deskripsi</th>
                            <th class="py-3.5 px-4">Merek</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4">Harga</th>
                            <th class="py-3.5 px-4">Stok</th>
                            <th class="py-3.5 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($produks as $index => $item)
                            <tr class="hover:bg-rose-50/30 transition">
                                <td class="py-3.5 px-4 text-slate-500">{{ $index + 1 }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-slate-800">{{ $item->nama_produk }}</div>
                                    @if($item->deskripsi)
                                        <div class="text-xs text-slate-500 mt-0.5">{{ $item->deskripsi }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-medium text-slate-700">{{ $item->merek }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-block bg-rose-100 text-rose-700 text-xs font-medium px-2.5 py-1 rounded-full">
                                        {{ $item->kategori }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-medium text-slate-800">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-semibold {{ $item->stok > 5 ? 'text-emerald-600' : 'text-amber-600' }}">
                                        {{ $item->stok }} pcs
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Tombol Edit -->
                                        <button type="button"
                                            onclick='openEditModal(@json($item))'
                                            class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-medium px-3 py-1.5 rounded-md transition cursor-pointer">
                                            Edit
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('eka.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk {{ $item->nama_produk }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white text-xs font-medium px-3 py-1.5 rounded-md transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    Belum ada data produk skincare. Silakan tambahkan produk baru di atas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- Modal Edit Produk -->
    <div id="editModal" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-xl">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-lg font-bold text-slate-800">Edit Produk Skincare</h3>
                <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>

            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Produk *</label>
                    <input type="text" id="edit_nama_produk" name="nama_produk" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Merek *</label>
                        <input type="text" id="edit_merek" name="merek" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Kategori *</label>
                        <select id="edit_kategori" name="kategori" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-rose-400">
                            <option value="Cleanser">Cleanser</option>
                            <option value="Toner">Toner</option>
                            <option value="Serum">Serum</option>
                            <option value="Moisturizer">Moisturizer</option>
                            <option value="Sunscreen">Sunscreen</option>
                            <option value="Masker">Masker</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp) *</label>
                        <input type="number" id="edit_harga" name="harga" min="0" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Stok *</label>
                        <input type="number" id="edit_stok" name="stok" min="0" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi / Manfaat</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="2"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-rose-400"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeEditModal()"
                        class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm font-medium px-4 py-2 rounded-lg transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="bg-rose-600 hover:bg-rose-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(item) {
            const form = document.getElementById('editForm');
            form.action = `/eka/${item.id}`;

            document.getElementById('edit_nama_produk').value = item.nama_produk;
            document.getElementById('edit_merek').value = item.merek;
            document.getElementById('edit_kategori').value = item.kategori;
            document.getElementById('edit_harga').value = item.harga;
            document.getElementById('edit_stok').value = item.stok;
            document.getElementById('edit_deskripsi').value = item.deskripsi || '';

            const modal = document.getElementById('editModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>