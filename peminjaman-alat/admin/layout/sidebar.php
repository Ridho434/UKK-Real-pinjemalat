<aside class="w-64 min-h-screen bg-gradient-to-b from-blue-600 to-purple-700 text-white flex flex-col p-5">

    <!-- BRAND -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold tracking-wide">eSarpra</h2>
        <p class="text-xs text-white/70 mt-1">Admin panel</p>
    </div>

    <!-- PROFILE -->
    <div class="bg-white/10 rounded-lg p-3 mb-6 flex items-center gap-3">
        <div class="w-10 h-10 rounded-full bg-white/30 flex items-center justify-center font-bold">
            <?= strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
        </div>
        <div>
            <p class="text-sm font-semibold leading-tight"><?= $_SESSION['nama']; ?></p>
            <span class="text-xs text-white/70">Administrator</span>
        </div>
    </div>

    <!-- MENU -->
    <ul class="space-y-1 flex-1">
        <?php
        function navItem($href, $icon, $label, $active=false){
            $base = "flex items-center gap-3 p-2 rounded-lg transition";
            $activeClass = $active
                ? "bg-white text-blue-600 font-semibold shadow"
                : "hover:bg-white/20";
            echo "
            <li>
                <a href='$href' class='$base $activeClass'>
                    <i class='fa-solid fa-$icon w-5 text-center'></i>
                    <span>$label</span>
                </a>
            </li>";
        }

        $page = basename($_SERVER['PHP_SELF']);
        ?>

        <?php navItem('dashboard.php','chart-line','Dashboard',$page=='dashboard.php'); ?>
        <?php navItem('petugas.php','user-shield','Petugas',$page=='petugas.php'); ?>
        <?php navItem('users.php','users','User',$page=='users.php'); ?>
        <?php navItem('alat.php','toolbox','Alat',$page=='alat.php'); ?>
        <?php navItem('kategori.php','folder-open','Kategori',$page=='kategori.php'); ?>

        <hr class="border-white/20 my-3">

        <?php navItem('peminjaman.php','file-lines','Peminjaman',$page=='peminjaman.php'); ?>
        <?php navItem('pengembalian.php','rotate-left','Pengembalian',$page=='pengembalian.php'); ?>
        <?php navItem('laporan.php','print','Laporan',$page=='laporan.php'); ?>
        <?php navItem('log_aktivitas.php','clipboard-list','Log Aktivitas',$page=='log_aktivitas.php'); ?>
    </ul>

    <!-- LOGOUT -->
    <a href="../auth/logout.php"
       class="mt-4 flex items-center justify-center gap-2 bg-red-500 hover:bg-red-600 p-2 rounded-lg transition font-semibold">
        <i class="fa-solid fa-right-from-bracket"></i>
        Logout
    </a>

</aside>
