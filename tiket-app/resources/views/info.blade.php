@extends('layouts.main')

@section('content')
    <div class="text-center mb-5">
        <h1 class="h2">Ticket Pricing</h1>
        <p class="lead" style="color: var(--gray-color);">Choose the experience that's right for you.</p>
    </div>

    <div class="row justify-content-center g-4">
        @foreach ($data as $key => $item)
            <div class="col-lg-4">
                <div class="card h-100 text-center shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title h3" style="color: var(--primary-color);">{{ $item->jenis_tiket }}</h5>
                        <p class="card-text my-4 flex-grow-1">A great choice for an amazing concert experience.</p>
                        <p class="card-text display-5 fw-bold" style="color: var(--dark-color);">{{ $item->harga_tiket }}</p>
                        <div class="mt-auto">
                            <a href="/" class="btn btn-outline-primary mt-3">Order Now</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
