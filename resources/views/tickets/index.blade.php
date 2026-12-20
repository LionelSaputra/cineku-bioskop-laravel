@extends('layouts.app')

@section('title', 'My Ticket - CineKu Bioskop')

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-0">My Ticket</h1>
            <small class="text-muted">Daftar tiket yang telah kamu beli</small>
        </div>
        <a href="{{ route('movies.index') }}" class="btn btn-danger">
            + Beli Tiket Lainnya
        </a>
    </div>

    @if (session('pesan'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            {{ session('pesan') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="small text-muted">Total Transaksi</div>
                <div class="fs-4 fw-bold">{{ $tickets->count() }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="small text-muted">Total Tiket</div>
                <div class="fs-4 fw-bold">{{ $totalTickets }} tiket</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="small text-muted">Total Pengeluaran</div>
                <div class="fs-4 fw-bold text-danger">Rp {{ number_format($totalSpent, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    @forelse ($tickets as $ticket)
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-3 p-md-4">
                <div class="row align-items-center g-3">
                    <div class="col-auto">
                        <img src="{{ asset($ticket->movie->poster) }}"
                             alt="{{ $ticket->movie->title }}"
                             class="ticket-thumb rounded-3">
                    </div>

                    <div class="col">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="badge text-bg-dark ticket-code">{{ $ticket->booking_code }}</span>
                            <span class="badge text-bg-success">{{ $ticket->status }}</span>
                        </div>
                        <h2 class="h5 fw-bold mb-1">{{ $ticket->movie->title }}</h2>
                        <div class="text-muted small">
                            {{ $ticket->show_date->format('d M Y') }} &middot; {{ $ticket->show_time }} WIB &middot; {{ $ticket->quantity }} tiket
                        </div>
                    </div>

                    <div class="col-md-auto text-md-end">
                        <div class="fw-bold text-danger fs-5 mb-2">
                            Rp {{ number_format($ticket->total_price, 0, ',', '.') }}
                        </div>
                        <div class="d-flex gap-2 justify-content-md-end">
                            <a href="{{ route('tickets.complete', $ticket) }}" class="btn btn-outline-secondary btn-sm">
                                Struk
                            </a>
                            <form action="{{ route('tickets.destroy', $ticket) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin membatalkan tiket {{ $ticket->booking_code }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    Batalkan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm rounded-4 text-center p-5">
            <h2 class="h5 fw-bold mb-2">Belum ada tiket</h2>
            <p class="text-muted mb-3">Kamu belum membeli tiket film. Yuk lihat film yang sedang tayang!</p>
            <div>
                <a href="{{ route('movies.index') }}" class="btn btn-danger px-4">Lihat Now Playing</a>
            </div>
        </div>
    @endforelse
</div>
@endsection
