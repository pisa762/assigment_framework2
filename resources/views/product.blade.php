@extends('layouts.master')

@section('content')

<div class="products">

    @foreach($products as $product)

    <div class="card">

        <img src="{{ $product['image'] }}" alt="">

        <div class="card-content">

            <p class="brand">{{ $product['brand'] }}</p>

            <h2>{{ $product['name'] }}</h2>

            <p>{{ $product['description'] }}</p>

            <div class="price">
                ${{ $product['price'] }}
            </div>

        </div>

    </div>

    @endforeach

</div>

@endsection