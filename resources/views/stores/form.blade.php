<x-app-layout>
    {{-- <x-slot name="title"> DashBoard </x-slot> --}}
    @slot('title', $page_meta['title'])
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __($page_meta['title']) }}
        </h2>
    </x-slot>
	<x-container>
		<x-card class="max-w-2xl pt-3">
			<x-card.header>
				<x-card.title>{{ $page_meta['title'] }}</x-card.title>
				<x-card.description>{{ $page_meta['description'] }}</x-card.description>
			</x-card.header>
			<x-card.content>
				<form action="{{ $page_meta['url'] }}" method="POST" enctype="multipart/form-data" class="[&>div]:mb-6" novalidate>
					@method($page_meta['method'])
					@csrf
					<div>
						<x-input-label for="logo" class="sr-only" :value="__('logo')" />
						<x-text-input id="logo" type="file" name="logo" required />
						<x-input-error :messages="$errors->get('logo')" class="mt-2" />
					</div>
					<div>
						<x-input-label for="name" :value="__('name')" />
						<x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $store->name)" required />
						<x-input-error :messages="$errors->get('name')" class="mt-2" />
					</div>
					<div>
						<x-input-label for="description" :value="__('description')" />
						<x-card.textarea id="description" class="block mt-1 w-full" type="text" name="description" required >
							{{ old('description', $store->description) }}
						</x-card.textarea>
						<x-input-error :messages="$errors->get('description')" class="mt-2" />
					</div>

					<x-primary-button>{{ $page_meta['btnText'] }}</x-primary-button>
				</form>
			</x-card.content>
		</x-card>
	</x-container>
</x-app-layout>
