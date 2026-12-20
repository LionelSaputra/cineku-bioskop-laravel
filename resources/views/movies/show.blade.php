@extends('layouts.app')

@section('title', $movie->title . ' - CineKu Bioskop')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('movies.index') }}" class="text-decoration-none">Now Playing</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $movie->title }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <img src="{{ asset($movie->poster) }}" class="poster-img" alt="{{ $movie->title }}">
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge bg-danger">Now Playing</span>
                    <span class="badge text-bg-secondary">{{ $movie->genre }}</span>
                    <span class="badge text-bg-dark">{{ $movie->age_rating }}</span>
                    <span class="badge text-bg-light border text-dark">{{ $movie->duration }} menit</span>
                    <span class="badge text-bg-light border text-dark">{{ $movie->release_year }}</span>
                </div>

                <h1 class="h2 fw-bold mb-2">{{ $movie->title }}</h1>
                <p class="fs-5 fw-bold text-danger mb-3">
                    Rp {{ number_format($movie->price, 0, ',', '.') }}
                    <span class="fs-6 fw-normal text-muted">/ tiket</span>
                </p>

                <div class="row g-3 bg-light rounded-3 p-3 border my-3">
                    <div class="col-sm-6">
                        <div class="small text-muted">Sutradara</div>
                        <div class="fw-semibold">{{ $movie->director }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="small text-muted">Studio</div>
                        <div class="fw-semibold">{{ $movie->studio }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="small text-muted">Pemeran Utama</div>
                        <div class="fw-semibold">{{ $movie->cast }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="small text-muted mb-1">Jadwal Tayang Hari Ini</div>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach (['13:00', '16:00', '19:00', '21:30'] as $time)
                                <span class="badge text-bg-dark">{{ $time }} WIB</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <h2 class="h6 text-uppercase text-muted fw-bold">Sinopsis</h2>
                <p class="mb-0 text-secondary">{{ $movie->synopsis }}</p>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h2 class="h5 fw-bold mb-3">Buy Ticket</h2>

                @auth
                    <form action="{{ route('tickets.store', $movie) }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="show_date" class="form-label fw-semibold">Tanggal Tayang</label>
                                <input type="date"
                                       id="show_date"
                                       name="show_date"
                                       min="{{ date('Y-m-d') }}"
                                       value="{{ old('show_date', date('Y-m-d')) }}"
                                       class="form-control @error('show_date') is-invalid @enderror">
                                @error('show_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="show_time" class="form-label fw-semibold">Jam Tayang</label>
                                <select id="show_time"
                                        name="show_time"
                                        class="form-select @error('show_time') is-invalid @enderror">
                                    @foreach (['13:00', '16:00', '19:00', '21:30'] as $time)
                                        <option value="{{ $time }}" {{ old('show_time') === $time ? 'selected' : '' }}>
                                            {{ $time }} WIB
                                        </option>
                                    @endforeach
                                </select>
                                @error('show_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="quantity" class="form-label fw-semibold">Jumlah Tiket (1-5)</label>
                                <input type="number"
                                       id="quantity"
                                       name="quantity"
                                       min="1"
                                       max="5"
                                       value="{{ old('quantity', 1) }}"
                                       class="form-control @error('quantity') is-invalid @enderror">
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center bg-light rounded-3 p-3 my-4 border">
                            <span class="fw-semibold text-secondary">Estimasi Total Bayar</span>
                            <span id="total-preview" class="fs-5 fw-bold text-danger">
                                Rp {{ number_format($movie->price * (int) old('quantity', 1), 0, ',', '.') }}
                            </span>
                        </div>

                        <button type="submit" class="btn btn-danger btn-lg w-100 fw-semibold">
                            Buy Ticket
                        </button>
                    </form>

                    <script>
                        (function () {
                            const qtyInput = document.getElementById('quantity');
                            const preview = document.getElementById('total-preview');
                            const price = {{ $movie->price }};
                            qtyInput.addEventListener('input', function () {
                                const qty = Math.max(1, Math.min(5, parseInt(this.value || '1', 10)));
                                preview.textContent = 'Rp ' + (price * qty).toLocaleString('id-ID');
                            });
                        })();
                    </script>
                @else
                    <div class="alert alert-light border d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-0">
                        <div>
                            <div class="fw-semibold">Login diperlukan untuk membeli tiket</div>
                            <small class="text-muted">Masuk atau daftar akun dulu agar tiket tersimpan di My Ticket.</small>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('login') }}" class="btn btn-danger px-4">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-outline-secondary px-3">Register</a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
