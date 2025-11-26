@extends('layouts.main')

@section('content')
    <div class="text-center mb-5">
        <h1 class="h2">Thank You for Your Order!</h1>
        <p class="lead" style="color: var(--gray-color);">Please review your order details below.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="border rounded-3">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center p-4">
                        <span style="color: var(--gray-color);">Full Name</span>
                        <span class="fw-bold">{{ $nama }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center p-4">
                        <span style="color: var(--gray-color);">Ticket Type</span>
                        <span class="fw-bold">{{ $pilihan }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center p-4">
                        <span style="color: var(--gray-color);">Event</span>
                        <span class="fw-bold">{{ $event }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center p-4">
                        <span style="color: var(--gray-color);">Quantity</span>
                        <span class="fw-bold">{{ $jumlah }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center p-4">
                        <span style="color: var(--gray-color);">Date</span>
                        <span class="fw-bold">{{ $tanggal }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center p-4">
                        <span style="color: var(--gray-color);">Price per Ticket</span>
                        <span class="fw-bold">Rp {{ number_format($harga, 0, ',', '.') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center p-4 bg-light">
                        <span class="h5 mb-0">Total Price</span>
                        <span class="h5 mb-0" style="color: var(--primary-color);">Rp {{ number_format($totalharga, 0, ',', '.') }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
