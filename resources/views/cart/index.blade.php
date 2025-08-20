@extends('layouts.app')

@section('content')


<h1>Shopping Cart</h1>

@if(count($products) > 0)
<div id="cart-items">
@foreach($products as $product)

<div class="flex items-center mb-2" data-product-id="{{ $product->id }}">
    <img src="{{ $product->image }}" width="100" alt="{{ $product->name }}">

    <div class="ml-4">
        <div class="mb-2 flex gap-2" >
        <h3 class="text-gray-700 font-bold">{{ $product->name }}</h3>
        <span class="text-md text-gray-600"># {{$product -> id }}</span>

        </div>
        <span class="text-sm">{{ $product->description }}</span>
    </div>
</div>

@endforeach
</div>

<button id="share-cart-btn" class="button">Share to Whatsapp</button>

@else
<p>Your cart is empty</p>
@endif

<script>
    $('#share-cart-btn').click(function() {
        // Get cart items
        let message = "Your Cart Items: \n";
        
        $('#cart-items').children().each(function() {
            let itemId = $(this).data('product-id');
            let itemName = $(this).find('h3').text();
            let itemDesc = $(this).find('span').text();
            message += "ID: " + itemId + ", " + itemName + ": " + itemDesc + "\n";
        });

        let url = "https://api.whatsapp.com/send?text=" + encodeURIComponent(message);
        window.open(url);
    });
</script>

@endsection
