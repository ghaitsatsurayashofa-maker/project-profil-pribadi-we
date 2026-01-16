@extends('layouts.app')

@section('title', 'Home')

@section('content')

{{-- HERO SECTION --}}
<section class="hero-section fade-in">
    <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start">
            <h1 class="hero-title">
                Hi, I’m <span class="highlight">Ghaitsa</span> 👋
            </h1>
            <p class="hero-sub">
                Mahasiswa Ilmu Komputer <br>
                Semester 1 / 8
            </p>

            <p class="hero-desc">
                Website ini merupakan project profil pribadi berbasis
                <b>Laravel 11</b> yang memadukan frontend & backend.
            </p>

            <a href="{{ route('about') }}" class="btn btn-pastel mt-3">
                Kenalan Yuk ✨
            </a>
        </div>

        <div class="col-md-6 text-center mt-4 mt-md-0">
            <div class="photo-wrapper float-anim">
                <img src="{{ asset('images/profile.jpg') }}" alt="Foto Profil">
            </div>
        </div>
    </div>
</section>

{{-- SKILL PREVIEW --}}
<section class="mt-5 slide-up">
    <h4 class="fw-bold mb-3">✨ Skills Preview</h4>

    <div class="skill-box">
        @if(isset($skills) && $skills->count() > 0)
            @foreach ($skills as $skill)
                <span class="skill-pill">{{ $skill->name }}</span>
            @endforeach
        @else
            <span class="text-muted">Belum ada skill</span>
        @endif
    </div>
</section>

{{-- FUN FACT --}}
<section class="mt-5 soft-card fade-in">
    <h5 class="fw-bold">🌸 Fun Fact</h5>
    <p class="mb-0">
        Saya tertarik dengan desain web, animasi UI, dan tampilan
        yang soft & nyaman dilihat.
    </p>
</section>

@endsection