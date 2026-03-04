<?php session_start(); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-600 via-blue-500 to-purple-600">

    <!-- Card -->
    <div class="w-full max-w-md bg-white/90 backdrop-blur-lg rounded-2xl shadow-2xl p-8 animate-fade-in">

        <!-- Title -->
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-2">
            Selamat Datang 👋
        </h2>
        <p class="text-center text-gray-500 mb-6">
            Login untuk melanjutkan
        </p>

        <!-- Form -->
        <form action="process_login.php" method="POST" class="space-y-4">

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Email
                </label>
                <input
                    type="email"
                    name="email"
                    placeholder="contoh@email.com"
                    required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                >
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Password
                </label>
                <input
                    type="password"
                    name="password"
                    placeholder="••••••••"
                    required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                >
            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-2.5 rounded-lg font-semibold hover:scale-[1.02] hover:shadow-lg active:scale-95 transition-all"
            >
                Login
            </button>

        </form>

        <!-- Footer -->
        <p class="text-center text-xs text-gray-400 mt-6">
            © <?= date('Y') ?> Aplikasi Peminjaman
        </p>
    </div>

    <!-- Animation -->
    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fade-in 0.6s ease-out;
        }
    </style>

</body>
</html>
