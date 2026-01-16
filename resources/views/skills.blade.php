@extends('layouts.app')

@section('title', 'Skill Saya')

@section('content')
<div class="container py-5">

    <h2 class="mb-4 text-center">✨ Skill Saya ✨</h2>

    {{-- FORM TAMBAH SKILL --}}
    <form action="{{ route('skills.store') }}" method="POST" class="mb-4">
        @csrf
        <div class="row g-2">
            <div class="col-md-8">
                <input type="text" name="name" class="form-control" placeholder="Contoh: HTML, CSS, Laravel" required>
            </div>
            <div class="col-md-4">
                <button class="btn btn-success w-100">Tambah Skill</button>
            </div>
        </div>
    </form>

    {{-- LIST SKILL --}}
    <div class="row g-3">
        @forelse ($skills as $skill)
            <div class="col-md-4">
                <div class="card skill-card p-3 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>{{ $skill->name }}</span>
                        <form action="{{ route('skills.destroy', $skill->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                    {{-- Progress Bar Aesthetic --}}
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

{{-- CSS Tambahan --}}
<style>
.skill-card {
    transition: transform .3s ease, box-shadow .3s ease;
    border-radius: 15px;
    background: #fdf0f5; /* soft pastel pink */
    cursor: pointer;
    animation: slideUp 0.6s ease;
}
.skill-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.12);
}
@keyframes slideUp {
    from { opacity:0; transform:translateY(20px); }
    to { opacity:1; transform:translateY(0); }
}
</style>

@endsection