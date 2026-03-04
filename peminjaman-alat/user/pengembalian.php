<?php
require '../config/database.php';
require '../middleware/auth_check.php';
cekRole('user');

// =======================
// AJUKAN PENGEMBALIAN
// =======================
if (isset($_GET['kembalikan'])) {
    $id = $_GET['kembalikan'];

    // pastikan peminjaman milik user ini
    $cek = mysqli_query($conn, "
        SELECT * FROM peminjaman 
        WHERE id='$id' 
        AND user_id='$_SESSION[id]' 
        AND status='disetujui'
    ");

    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($conn, "
            UPDATE peminjaman 
            SET status='menunggu_pengembalian'
            WHERE id='$id'
        ");

        mysqli_query($conn, "
            INSERT INTO log_aktivitas (user_id, aktivitas)
            VALUES ('$_SESSION[id]', 'Mengajukan pengembalian alat')
        ");

        echo "<script>
            alert('Pengembalian berhasil diajukan, silakan serahkan alat ke petugas');
            location='pengembalian.php';
        </script>";
    }
}

// =======================
// DATA PEMINJAMAN USER
// =======================
$data = mysqli_query($conn, "
    SELECT peminjaman.*, alat.nama_alat
    FROM peminjaman
    JOIN alat ON peminjaman.alat_id = alat.id
    WHERE peminjaman.user_id='$_SESSION[id]'
    AND peminjaman.status IN ('disetujui','menunggu_pengembalian')
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengembalian Alat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-gray-100 flex">

<?php include 'layout/sidebar.php'; ?>

<div class="flex-1 p-8">

    <!-- HEADER -->
    <h1 class="text-2xl font-bold mb-6 text-gray-800">
        Pengembalian Alat
    </h1>

    <!-- CARD -->
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Alat</th>
                        <th class="px-4 py-3 text-center">Jumlah</th>
                        <th class="px-4 py-3">Tanggal Kembali</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                <?php while($row=mysqli_fetch_assoc($data)): ?>
                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-4 py-3 font-medium text-gray-800">
                            <?= htmlspecialchars($row['nama_alat']) ?>
                        </td>

                        <td class="px-4 py-3 text-center">
                            <?= $row['jumlah'] ?>
                        </td>

                        <td class="px-4 py-3">
                            <?= $row['tanggal_kembali'] ?>
                        </td>

                        <td class="px-4 py-3 text-center">
                            <?php if ($row['status'] == 'disetujui'): ?>
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-medium">
                                    Dipinjam
                                </span>
                            <?php else: ?>
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-medium">
                                    Menunggu
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="px-4 py-3 text-center">
                            <?php if ($row['status'] == 'disetujui'): ?>
                                <a href="?kembalikan=<?= $row['id'] ?>"
                                   onclick="return confirm('Ajukan pengembalian alat ini?')"
                                   class="inline-block bg-red-500 text-white px-4 py-1.5 rounded-lg text-xs hover:bg-red-600 transition">
                                    Kembalikan
                                </a>
                            <?php else: ?>
                                <span class="text-gray-400 text-xs">
                                    Diproses
                                </span>
                            <?php endif; ?>
                        </td>

                    </tr>
                <?php endwhile; ?>

                </tbody>

            </table>
        </div>

    </div>

    <!-- BACK BUTTON
    <a href="dashboard.php"
       class="inline-flex items-center mt-6 text-blue-600 hover:underline">
        ← Kembali ke Dashboard
    </a> -->

</div>


</body>
</html>
