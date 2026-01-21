@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="home">

    <!-- HERO -->
    <section class="hero game-bg">
        <img src="{{ asset('images/profile.jpg') }}" alt="Foto Zahwa" class="hero-img">

        <h1>Hi, I’m Zahwa 👋</h1>
        <p class="hero-subtitle">
            Pelajar SMK PPLG · Web & Game Developer Pemula
        </p>

        <p class="hero-desc">
            Aku suka membangun dunia kecil lewat kode.
            Masih belajar, sering bingung,
            tapi selalu penasaran dan ingin berkembang 🎮🌱
        </p>
    </section>

    <!-- FUN FACT -->
    <section class="section funfact">
        <div class="card">
            <h2>Fun Facts About Me 🎮</h2>

            <div class="funfact-grid">
                <div class="funfact-card">🎮 Lebih suka game santai</div>
                <div class="funfact-card">🧠 Ide game muncul pas mau tidur</div>
                <div class="funfact-card">💻 Ngoding bisa lupa waktu</div>
                <div class="funfact-card">🌱 Belajar pelan tapi konsisten</div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="section">
        <div class="card">
            <h2>Tentang Saya</h2>
            <p>
                Saya adalah pelajar SMK jurusan Pengembangan Perangkat Lunak dan Gim (PPLG).
                Ketertarikan saya pada dunia coding dimulai dari rasa penasaran
                tentang bagaimana sebuah game atau website bisa bekerja.
            </p>

            <p>
                Saat ini saya fokus belajar pengembangan web menggunakan Laravel
                dan mulai mendalami game development sebagai passion utama saya.
            </p>
        </div>
    </section>

    <!-- DEVELOPER TYPE -->
    <section class="section alt game-bg-light">
        <div class="card">
            <h2>Saya Developer Seperti Apa?</h2>

            <p>
                Saya bukan developer yang langsung jago.
                Saya tipe yang suka mencoba, gagal,
                lalu mencoba lagi sampai benar-benar paham.
            </p>

            <ul class="dev-list">
                <li>🧩 Suka memecahkan masalah dengan logika</li>
                <li>🎨 Peduli tampilan dan pengalaman user</li>
                <li>📚 Mau belajar walaupun bingung di awal</li>
                <li>🔥 Tidak mudah menyerah</li>
            </ul>
        </div>
    </section>

    <!-- HOBI -->
    <section class="section">
        <div class="card">
            <h2>Hobi & Minat</h2>
            <p>
                Di waktu luang, saya suka membuat game sederhana,
                menggambar doodle, mencoba desain UI website,
                serta bermain game untuk mencari inspirasi mekanik dan cerita.
            </p>
        </div>
    </section>

    <!-- FAVORITE GAMES -->
    <section class="section alt">
        <div class="card">
            <h2>Game Favorit 🎮</h2>

            <div class="game-list">
                <div class="game-card">Stardew Valley</div>
                <div class="game-card">Cyberpunk 2077</div>
                <div class="game-card">Call of Duty Mobile</div>
                <div class="game-card">Visual Novel Games</div>
            </div>
        </div>
    </section>

    <!-- JOURNEY -->
    <section class="section timeline">
        <div class="card">
            <h2>My Journey 🚀</h2>

            <div class="timeline-item">
                <span>2024</span>
                <p>Masuk SMK PPLG dan mulai belajar dasar pemrograman</p>
            </div>

            <div class="timeline-item">
                <span>2025</span>
                <p>Membuat website dan game sederhana untuk latihan</p>
            </div>

            <div class="timeline-item">
                <span>Now</span>
                <p>Fokus belajar Laravel, UI/UX, dan game development</p>
            </div>
        </div>
    </section>

    <!-- MINI GAME -->
    <section class="section mini-game">
        <div class="card">
            <h2>Mini Game: Gain XP 🎮</h2>
            <p>Klik tombol untuk menaikkan XP!</p>

            <p class="xp-text">XP: <span id="xp">0</span></p>

            <button class="btn-game" onclick="addXP()">Gain XP</button>
        </div>
    </section>

    <!-- CTA -->
    <section class="section cta">
        <div class="card">
            <h2>Penasaran dengan project saya?</h2>
            <a href="/project" class="btn">Lihat Project →</a>
        </div>
    </section>

</div>
@endsection
