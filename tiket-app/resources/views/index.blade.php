@extends('layouts.main')

@section('content')
    <div class="text-center mb-5">
        <h1 class="h2">Get Your Pass to the Show</h1>
        <p class="lead" style="color: var(--gray-color);">Fill out the form below to secure your spot.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form method="post" action="{{ route('newtiket.rekap') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <div class="col-md-12">
                        <label for="nama" class="form-label">Full Name</label>
                        <input type="text" name="nama" id="nama" class="form-control form-control-lg" required />
                    </div>

                    <div class="col-md-6">
                        <label for="pilihan" class="form-label">Ticket Type</label>
                        <select name="pilihan" id="pilihan" class="form-select form-select-lg" required>
                            @foreach ($pilihan as $value)
                                <option value="{{ $value->id }}">{{ $value->nama_tiket }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="event" class="form-label">Event</label>
                        <select name="event" id="event" class="form-select form-select-lg" required>
                            @foreach ($event as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="jumlah" class="form-label">Number of People</label>
                        <select name="jumlah" id="jumlah" class="form-select form-select-lg" required>
                            @foreach ($jumlah as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="date" class="form-label">Date</label>
                        <input type="date" name="date" id="date" class="form-control form-control-lg" required>
                    </div>

                    <div class="col-12 text-center mt-5">
                        <button type="submit" class="btn btn-primary">
                            Proceed to Confirmation
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
