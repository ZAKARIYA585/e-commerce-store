@extends('layouts.store')
@section('title','Contact')
@section('content')
<section class="container py-5"><h1>Contact</h1><form method="POST" action="{{ route('contact.store') }}" class="card card-vintage p-4 col-lg-8">@csrf @foreach(['name','email','phone','subject'] as $field)<label class="form-label">{{ Str::headline($field) }}</label><input class="form-control mb-3" name="{{ $field }}" @if($field !== 'phone') required @endif>@endforeach<label class="form-label">Message</label><textarea class="form-control" name="message" rows="5" required></textarea><button class="btn btn-vintage mt-3">Send Message</button></form></section>
@endsection
