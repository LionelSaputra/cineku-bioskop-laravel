@extends('layouts.app')

@section('title', 'Now Playing - CineKu Bioskop')

@section('content')
<div class="container">
    <div class="hero-banner text-white rounded-4 p-4 p-md-5 mb-4 shadow-sm">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <span class="badge bg-danger mb-2 px-3 py-2">NOW PLAYING</span>
                <h1 class="display-6 fw-bold mb-2">Pesan Tiket Bioskop Lebih Mudah di CineKu</h1>
                <p class="text-white-50 mb-0">
                    Pilih film favorit yang sedang tayang, tentukan jadwal, dan simpan e-ticket kamu langsung di My Ticket.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="#now-playing" class="btn btn-danger btn-lg px-4 me-2">Lihat Film</a>
                @auth
                    <a href="{{ route('tickets.index') }}" class="btn btn-outline-light btn-lg px-3">My Ticket</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-3">Login</a>
                @endauth
            </div>
        </div>
    </div>

    <div id="now-playing" class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h4 fw-bold mb-0">Now Playing</h2>
            <small class="text-muted">Klik film untuk melihat sinopsis dan membeli tiket</small>
        </div>
        <span class="badge text-bg-dark px-3 py-2 rounded-pill">{{ $movies->count() }} Film Tayang</span>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
        @forelse ($movies as $movie)
            <div class="col">
                <div class="card movie-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <a href="{{ route('movies.show', $movie) }}">
                        <img src="{{ asset($movie->poster) }}" class="poster-img" alt="{{ $movie->title }}">
                    </a>

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge text-bg-secondary">{{ $movie->genre }}</span>
                            <span class="badge text-bg-light border text-dark">{{ $movie->age_rating }} &middot; {{ $movie->duration }} mnt</span>
                        </div>

                        <h5 class="card-title fw-bold mb-2">
                            <a href="{{ route('movies.show', $movie) }}" class="text-decoration-none text-dark">
                                {{ $movie->title }}
                            </a>
                        </h5>

                        <p class="card-text text-muted small flex-grow-1">
                            {{ \Illuminate\Support\Str::limit($movie->synopsis, 95) }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-2">
                            <div>
                                <div class="small text-muted">Harga Tiket</div>
                                <div class="fw-bold text-danger">
                                    Rp {{ number_format($movie->price, 0, ',', '.') }}
                                </div>
                            </div>
                            <a href="{{ route('movies.show', $movie) }}" class="btn btn-danger rounded-3 px-3">
                                Detail &amp; Buy
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary text-center py-4">
                    Belum ada film yang sedang tayang.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
