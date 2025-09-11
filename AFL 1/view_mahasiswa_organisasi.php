
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Mahasiswa & Organisasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center py-10">

    <!-- Navbar -->
    <div class="w-full max-w-3xl mb-10">
        <nav class="bg-blue-100 p-4 rounded-t-lg flex space-x-4 justify-center">
            <a href="view_mahasiswa.php" class="text-gray-700 hover:text-blue-700 font-medium">Mahasiswa</a>
            <span>|</span>
            <a href="view_organisasi.php" class="text-gray-700 hover:text-blue-700 font-medium">Organisasi</a>
            <span>|</span>
            <a href="view_mahasiswa_organisasi.php" class="text-blue-700 font-semibold">Mahasiswa-Organisasi</a>
        </nav>
    </div>

    <!-- Judul -->
    <h1 class="text-3xl font-bold text-blue-800 mb-8">Data Keanggotaan Mahasiswa</h1>

    <!-- Tabel Keanggotaan -->
    <div class="bg-white shadow-md rounded-lg w-full max-w-3xl p-6">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-blue-100">
                    <th class="px-4 py-2 border">Mahasiswa</th>
                    <th class="px-4 py-2 border">Organisasi</th>
                    <th class="px-4 py-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($keanggotaan)): ?>
                    <?php foreach ($keanggotaan as $data): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 border"><?= htmlspecialchars($data['nama_mahasiswa']); ?></td>
                            <td class="px-4 py-2 border"><?= htmlspecialchars($data['nama_organisasi']); ?></td>
                            <td class="px-4 py-2 border text-center">
                                <a href="controller.php?action=hapusKeanggotaan&id=<?= $data['id']; ?>"
                                   class="text-red-600 hover:underline"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                                   Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="px-4 py-4 text-center text-gray-500">Belum ada data keanggotaan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Form Tambah -->
    <div class="bg-white shadow-md rounded-lg w-full max-w-md p-6 mt-10">
        <form method="POST" action="controller.php?action=tambahKeanggotaan" class="space-y-4">
            <div>
                <label class="block mb-1 font-medium">Mahasiswa</label>
                <select name="mahasiswa_id" class="w-full border rounded-lg px-3 py-2" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    <?php foreach ($mahasiswa as $mhs): ?>
                        <option value="<?= $mhs['id']; ?>"><?= htmlspecialchars($mhs['nama']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">Organisasi</label>
                <select name="organisasi_id" class="w-full border rounded-lg px-3 py-2" required>
                    <option value="">-- Pilih Organisasi --</option>
                    <?php foreach ($organisasi as $org): ?>
                        <option value="<?= $org['id']; ?>"><?= htmlspecialchars($org['nama']); ?> (<?= htmlspecialchars($org['kota']); ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit"
                class="w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 rounded-lg shadow-md">
                SIMPAN
            </button>
        </form>
    </div>

</body>
</html>
