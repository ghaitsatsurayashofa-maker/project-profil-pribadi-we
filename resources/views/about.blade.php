@extends('layouts.app')

@section('content')
<div data-aos="fade-right">
    <h2>Tentang Saya</h2>
    <p>
        Saya adalah mahasiswa yang sedang mempelajari Framework Laravel 11
        dan membangun aplikasi web profil pribadi.
    </p>
</div>
<!-- ABOUT HIGHLIGHT -->
<div class="row mt-5 fade-in">
    <div class="col-md-4 mb-3">
        <div class="soft-card text-center">
            <h5>🎓 Program Studi</h5>
            <p class="mb-0">
                Ilmu Komputer<br>
                Semester 1
            </p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="soft-card text-center">
            <h5>💻 Minat</h5>
            <p class="mb-0">
                Web Development<br>
                UI / UX Design
            </p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="soft-card text-center">
            <h5>✨ Tujuan</h5>
            <p class="mb-0">
                Mengembangkan skill teknologi<br>
                dan aplikasi web modern
            </p>
        </div>
    </div>
</div>

<!-- ABOUT QUOTE -->
<div class="row mt-5 fade-in">
    <div class="col-12">
        <div class="quote-box text-center">
            <p class="quote-text">
                “Belajar bukan tentang siapa yang paling cepat,
                tapi siapa yang tidak berhenti.”
            </p>
            <span class="quote-author">
                
            </span>
        </div>
    </div>
</div>

@endsection

