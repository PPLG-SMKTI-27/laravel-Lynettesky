@extends('layouts.app')

@section('title', 'Projects')

@section('content')
<div class="projects-page">

    <!-- HEADER -->
    <section class="hero game-bg">
        <h1>My Projects 🎮</h1>
        <p class="hero-desc">
            Kumpulan project web & game yang saya buat
            sebagai proses belajar dan eksplorasi.
        </p>
    </section>

    <!-- PROJECT LIST -->
    <section class="section">
        <div class="project-grid">

            <!-- PROJECT CARD -->
            <div class="project-card">
                <div class="project-header">
                    <h3>Portfolio Website</h3>
                    <span class="status done">Done</span>
                </div>

                <p class="project-desc">
                    Website portfolio pribadi menggunakan Laravel
                    dengan konsep layout, section, dan styling custom.
                </p>

                <div class="project-tech">
                    <span>Laravel</span>
                    <span>Blade</span>
                    <span>CSS</span>
                </div>
            </div>

            <!-- PROJECT CARD -->
            <div class="project-card">
                <div class="project-header">
                    <h3>Game simple</h3>
                    <span class="status progress">On Progress</span>
                </div>

                <p class="project-desc">
                    Game pixel sederhana yang dibuat menggunakan Gamemaker
                    dengan mekanik dasar dan level sederhana.
                </p>

                <div class="project-tech">
                    <span>Gamemaker</span>
                    {{-- <span>CSS</span>
                    <span>JavaScript</span> --}}
                </div>
            </div>

            <!-- PROJECT CARD -->
            <div class="project-card">
                <div class="project-header">
                    <h3>Simple Game Prototype</h3>
                    <span class="status progress">On Progress</span>
                </div>

                <p class="project-desc">
                    Prototype game 2D sederhana sebagai latihan
                    logika dan gameplay dasar.
                </p>

                <div class="project-tech">
                    <span>Godot</span>
                    <span>Game Design</span>
                    <span>Logic</span>
                </div>
            </div>

        </div>
    </section>

    <!-- CTA -->
    <section class="section cta">
        <div class="card">
            <h2>More coming soon 🚀</h2>
            <p>
                Project akan terus bertambah seiring
                dengan perkembangan skill saya.
            </p>
        </div>
    </section>

</div>
@endsection
