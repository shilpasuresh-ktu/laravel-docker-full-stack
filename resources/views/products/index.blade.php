@extends('layouts.app')

@section('content')

<div class="grid grid-cols-3 gap-4">

  @foreach($products as $product)
  <div class="bg-white rounded-lg shadow-md">
    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="rounded-t-lg">
    <div class="p-4">
      <h2 class="text-xl font-medium mb-2">{{ $product->name }}</h2>
      <p class="text-gray-700">
        Category: {{ $product->category->name }}
      </p>

      <button class="bg-blue-500 text-white px-4 py-2 rounded-full hover:bg-blue-600 modal-open" data-product="{{ $product }}">
        View Details
      </button>

    </div>
  </div>

  @endforeach

</div>

<div class="relative modal hidden z-10" aria-labelledby="product" role="dialog" aria-modal="true">
  <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

  <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
      <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
          <img src="" alt="" class="modal-image rounded-lg">

          <div class="mb-2 flex gap-2">
            <h2 class="text-xl font-medium modal-title"></h2>
            <span class="text-md text-gray-600 modal-id"></span>
          </div>
          <p class="modal-description"></p>
          <form action="" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-full hover:bg-blue-600">
              Add to Cart
            </button>
          </form>
        </div>
        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">

          <button type="button" class="mt-3 modal-close inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

<script>
  $('.modal-open').click(function() {

    let product = $(this).data('product')
    $('.modal-title').text(product.name)
    $('.modal-id').text(`#${product.id}`)
    $('.modal-description').text(product.description)
    $('.modal-image').attr('src', product.image)
    $('.modal form').attr('action', `/cart/add/${product.id}`);
    $('.modal').removeClass('hidden')

  })
  $('.modal-close').click(function() {
    $('.modal').addClass('hidden')
  })
</script>
@endsection