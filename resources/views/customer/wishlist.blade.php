@extends('layouts.store')
@section('title','Wishlist')
@section('content')
<section class="container py-5"><h1>Wishlist</h1><div class="row g-4">@foreach($items as $item)<div class="col-md-3">@include('store.partials.product-card',['product'=>$item->product])</div>@endforeach</div></section>
@endsection
