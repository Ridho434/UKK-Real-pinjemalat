<?php
require '../config/database.php';
require '../middleware/auth_check.php';
cekRole('user');

$data = mysqli_query($conn, "
    SELECT peminjaman.*, alat.nama_alat
    FROM peminjaman
    JOIN alat ON peminjaman.alat_id = alat.id
    WHERE peminjaman.user_id='$_SESSION[id]'
    ORDER BY peminjaman.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Peminjaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-gray-100 flex">

<?php include 'layout/sidebar.php'; ?>

<div class="flex-1">

    <!-- HEADER -->
    <div class="px-6 pt-6 pb-4">
        <h1 class="text-2xl font-bold text-gray-800">
            Riwayat Peminjaman
        </h1>
        <p class="text-sm text-gray-500">
            Riwayat seluruh aktivitas peminjaman kamu.
        </p>
    </div>

    <!-- CARD -->
    <div class="mx-6 mb-6 bg-white rounded-xl shadow overflow-hidden">

        <?php if (mysqli_num_rows($data) > 0): ?>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-3">Alat</th>
                        <th class="px-6 py-3">Tanggal Pinjam</th>
                        <th class="px-6 py-3">Tanggal Kembali</th>
                        <th class="px-6 py-3 text-center">Status</th>
                        <th class="px-6 py-3 text-center">Denda</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                <?php while($row = mysqli_fetch_assoc($data)): ?>
                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-6 py-4 font-medium text-gray-800">
                            <?= htmlspecialchars($row['nama_alat']) ?>
                        </td>

                        <td class="px-6 py-4">
                            <?= date('d M Y', strtotime($row['tanggal_pinjam'])) ?>
                        </td>

                        <td class="px-6 py-4">
                            <?= date('d M Y', strtotime($row['tanggal_kembali'])) ?>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <?php if ($row['status'] == 'pending'): ?>
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    Pending
                                </span>
                            <?php elseif ($row['status'] == 'disetujui'): ?>
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    Disetujui
                                </span>
                            <?php elseif ($row['status'] == 'selesai'): ?>
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    Selesai
                                </span>
                            <?php elseif ($row['status'] == 'ditolak'): ?>
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    Ditolak
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <?php if ($row['denda'] > 0): ?>
                                <span class="text-red-600 font-semibold">
                                    Rp <?= number_format($row['denda'], 0, ',', '.') ?>
                                </span>
                            <?php else: ?>
                                <span class="text-green-600 font-medium">
                                    -
                                </span>
                            <?php endif; ?>
                        </td>

                    </tr>
                <?php endwhile; ?>

                </tbody>

            </table>
        </div>

        <?php else: ?>

        <div class="p-10 text-center text-gray-500 text-sm">
            Belum ada riwayat peminjaman.
        </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
