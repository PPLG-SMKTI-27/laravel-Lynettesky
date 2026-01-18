<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Project Zahwa</title>
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen bg-pink-50 flex items-center justify-center p-6">

    <div class="max-w-6xl w-full">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-pink-700 mb-3">
                Project Saya
            </h1>
            <p class="text-pink-500">
                Kumpulan project yang pernah saya kerjakan
            </p>
        </div>

        <!-- Cards -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:scale-105 transition">
                <!-- Image -->
                <div class="h-40 bg-pink-100 flex items-center justify-center text-pink-400">
                    Foto Project
                </div>

                <!-- Content -->
                <div class="p-6">
                    <h2 class="text-xl font-semibold text-pink-700 mb-2">
                        Simple game - Godot
                    </h2>
                    <p class="text-gray-600 mb-4">
                        Game sederhana yang dibuat menggunakan
                        Godot Engine.
                    </p>
                    <span class="inline-block text-sm bg-pink-100 text-pink-600 px-3 py-1 rounded-full">
                        Godot Engine
                    </span>
                </div>
            </div>

            <!-- Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:scale-105 transition">
                <div class="h-40 bg-pink-100 flex items-center justify-center text-pink-400">
                    Foto Project
                </div>

                <div class="p-6">
                    <h2 class="text-xl font-semibold text-pink-700 mb-2">
                        Website Peminjaman Buku
                    </h2>
                    <p class="text-gray-600 mb-4">
                        Website berbasis Laravel untuk mengelola
                        peminjaman dan pengembalian buku.
                    </p>
                    <span class="inline-block text-sm bg-pink-100 text-pink-600 px-3 py-1 rounded-full">
                        Laravel
                    </span>
                </div>
            </div>

            <!-- Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:scale-105 transition">
                <div class="h-40 bg-pink-100 flex items-center justify-center text-pink-400">
                    Foto Project
                </div>

                <div class="p-6">
                    <h2 class="text-xl font-semibold text-pink-700 mb-2">
                        Game 2D platformer
                    </h2>
                    <p class="text-gray-600 mb-4">
                        Game Platformer sederhana yang dibuat menggunakan
                        Gamemaker Studio.
                    </p>
                    <span class="inline-block text-sm bg-pink-100 text-pink-600 px-3 py-1 rounded-full">
                        Gamemaker Studio
                    </span>
                </div>
            </div>

        </div>

        <!-- Back Button -->
        <div class="text-center mt-12">
            <a href="{{ url('/') }}"
               class="inline-block px-6 py-3 bg-pink-600 text-white rounded-xl
                      hover:bg-pink-700 transition shadow-md">
                ← Kembali ke Home
            </a>
        </div>
    </div>

</body>
</html>
