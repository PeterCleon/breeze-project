<x-app-layout>
    @slot('title', 'Stores')
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Stores') }}
        </h2>
    </x-slot>

	<x-container>
        <div class="grid grid-cols-4 gap-6">
            @foreach($stores as $store)
                <x-card class="relative">
                    <a class="absolute inset-0 size-full" href="{{ route('stores.show', $store) }}"></a>
                    <div class="p-6 pb-0">
                        @if ($store->logo)
                                <img src="{{ Storage::url($store->logo) }}" alt="{{ $store->logo }}" class="rounded-lg size-16">
                        @else
                            <div class="bg-zinc-700 rounded-lg size-16"></div>
                        @endif
                   </div>
                    <x-card.header>
                        <x-card.title>{{ $store->name }}</x-card.title>
                        <x-card.description>{{ str($store->description)->limit() }}</x-card.description>
                        
                        {{-- @dump(auth()->user()->id) --}}
                        @auth
                            @if ($store->user_id === auth()->user()->id)
                            <a href="{{ route('stores.edit', $store) }}" class="underline text-blue-500 font-semibold">
                                Edit
                            </a>                      
                            @endif
                        @endauth
                    </x-card.header>
                </x-card>
            @endforeach
        </div>
    </x-container>
</x-app-layout>
