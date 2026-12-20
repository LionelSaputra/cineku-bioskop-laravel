@extends('layouts.app')

@section('title', 'Pembelian Selesai - CineKu Bioskop')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="bg-success text-white text-center p-4">
                    <div class="fs-2 fw-bold mb-1">&#10003;</div>
                    <h1 class="h4 fw-bold mb-1">{{ session('pesan') ?? 'Pembelian Tiket Selesai!' }}</h1>
                    <p class="mb-0 small text-white-50">Tunjukkan kode booking ini saat masuk studio.</p>
                </div>

                <div class="card-body p-4">
                    <div class="text-center bg-light border rounded-3 p-3 mb-4">
                        <div class="small text-muted text-uppercase">Kode Booking</div>
                        <div class="fs-3 fw-bold text-dark ticket-code">{{ $ticket->booking_code }}</div>
                    </div>

                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Film</span>
                            <span class="fw-bold">{{ $ticket->movie->title }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Genre / Rating</span>
                            <span>{{ $ticket->movie->genre }} ({{ $ticket->movie->age_rating }})</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Studio</span>
                            <span>{{ $ticket->movie->studio }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Tanggal Tayang</span>
                            <span>{{ $ticket->show_date->format('d M Y') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Jam Tayang</span>
                            <span>{{ $ticket->show_time }} WIB</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Jumlah Tiket</span>
                            <span>{{ $ticket->quantity }} tiket</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Total Bayar</span>
                            <span class="fw-bold text-danger">
                                Rp {{ number_format($ticket->total_price, 0, ',', '.') }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Status</span>
                            <span class="badge text-bg-success px-3">{{ $ticket->status }}</span>
                        </li>
                    </ul>

                    <div class="d-grid d-sm-flex gap-2">
                        <a href="{{ route('tickets.index') }}" class="btn btn-danger flex-fill fw-semibold">
                            Lihat My Ticket
                        </a>
                        <a href="{{ route('movies.index') }}" class="btn btn-outline-secondary flex-fill">
                            Kembali ke Now Playing
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
