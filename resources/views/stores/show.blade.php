<x-app-layout>
    @slot('title', $store->name)
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __($store->name) }}
        </h2>
		@auth
			@if ($store->user_id === auth()->user()->id)
				<a href="{{ route('stores.products.create', $store) }}" class="underline text-blue-500 font-semibold">
					Create Product
				</a>                      
			@endif
		@endauth
    </x-slot>

	<x-container>
        <div class="grid grid-cols-4 gap-6">
			@foreach ($products as $product)
				<x-card class="relative">
					{{-- <a class="absolute inset-0 size-full" href="{{ route('stores.show', $store) }}"></a> --}}
					<a class="absolute size-full inset-0" href="{{ route('products.show', [$store, $product]) }}"></a>
					<x-card.header>
						<x-card.title>{{ $product->name }}</x-card.title>
						<x-card.description>{{ Number::currency($product->price, 'IDR', 'id_ID') }}</x-card.description>						
					</x-card.header>
				</x-card>	
			@endforeach
        </div>
		<div class="mt-6">
			{{ $products->links() }}
		</div>
    </x-container>
</x-app-layout>
