@extends('layouts.store')

@section('title', 'Contact')

@section('content')
<section class="container py-5">
    <div class="text-center mb-4">
        <div class="kicker">Support</div>
        <h1>Contact</h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">
            <form method="POST" action="{{ route('contact.store') }}" class="card card-vintage p-4">
                @csrf

                @foreach(['name', 'email', 'phone', 'subject'] as $field)
                    <label class="form-label">{{ Str::headline($field) }}</label>
                    <input class="form-control mb-3" name="{{ $field }}" @if($field !== 'phone') required @endif>
                @endforeach

                <label class="form-label">Message</label>
                <textarea class="form-control" name="message" rows="5" required></textarea>

                <button class="btn btn-vintage mt-3 w-100">Send Message</button>
            </form>
        </div>
    </div>
</section>
@endsection
