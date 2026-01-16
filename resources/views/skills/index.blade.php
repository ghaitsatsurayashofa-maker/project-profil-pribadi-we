@extends('layouts.app')

@section('title', 'Skill Saya')

@section('content')
<div class="container py-5">

    <h2 class="mb-4 text-center slide-up">✨ Skill Saya ✨</h2>

    {{-- FORM TAMBAH SKILL --}}
    <form action="{{ route('skills.store') }}" method="POST" class="mb-4 slide-up">
        @csrf
        <div class="row g-2">
            <div class="col-md-8">
                <input type="text" name="name" class="form-control" placeholder="Contoh: HTML, CSS, Laravel" required>
            </div>
            <div class="col-md-4">
                <button class="btn btn-pastel w-100">Tambah Skill ✨</button>
            </div>
        </div>
    </form>

    {{-- LIST SKILL --}}
    <div class="row g-3">
        @forelse ($skills as $skill)
            <div class="col-md-4">
                <div class="skill-card float-anim p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>{{ $skill->name }}</span>
                        <form action="{{ route('skills.destroy', $skill->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-soft-red">Hapus</button>
                        </form>
                    </div>
                    {{-- Progress Bar --}}
                    <div class="progress" style="height:6px; border-radius:10px;">
                        <div class="progress-bar" style="width:70%; background:linear-gradient(90deg,#f497b6,#c3f0f7);"></div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Belum ada skill 😢</p>
        @endforelse
    </div>

</div>

<style>
/* CARD SKILL AESTHETIC */
.skill-card {
    background: #fceff9;
    border-radius: 20px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    transition: transform .4s ease, box-shadow .4s ease;
}
.skill-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}

/* FLOAT ANIMATION */
.float-anim {
    animation: float 3s ease-in-out infinite;
}
@keyframes float {
    0% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
    100% { transform: translateY(0); }
}

/* BTN PASTEL */
.btn-pastel {
    background: linear-gradient(135deg, #f6a6b2, #c3f0f7);
    color: #fff;
    border: none;
    border-radius: 25px;
    transition: transform .3s ease, box-shadow .3s ease;
}
.btn-pastel:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.12);
}

/* BTN HAPUS SOFT RED */
.btn-soft-red {
    background: #f497b6;
    color: #fff;
    border-radius: 12px;
    border: none;
    transition: transform .3s ease, box-shadow .3s ease;
}
.btn-soft-red:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.12);
}

/* SLIDE UP */
.slide-up {
    animation: slideUp 0.8s ease;
}
@keyframes slideUp {
    from { opacity:0; transform:translateY(20px); }
    to { opacity:1; transform:translateY(0); }
}
</style>
@endsection