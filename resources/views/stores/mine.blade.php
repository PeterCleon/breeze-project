<x-app-layout>
    @slot('title', 'My Stores')
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Stores') }}
        </h2>
    </x-slot>

    <x-container>
		{{-- @dd($store->count()) --}}
		@if ($stores->count())
			<div class="grid grid-cols-4 gap-6">
				@foreach ($stores as $store)
					<x-stores.item :$store />
				@endforeach
			</div>
		@else
			<p class="text-sinc-500">
				You don't have store, please create a new one. <a class="text-blue-500" href="{{ route('stores.create') }}">Create Here!</a>
			</p>
		@endif
	</x-container>
</x-app-layout>
