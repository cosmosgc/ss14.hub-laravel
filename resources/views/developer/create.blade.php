<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create OAuth App') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('developer.store') }}">
                    @csrf

                    <div class="mb-4">
                        <x-input-label for="name" :value="__('App Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="redirect" :value="__('Redirect URL')" />
                        <x-text-input id="redirect" class="block mt-1 w-full" type="url" name="redirect" :value="old('redirect')" required placeholder="https://example.com/callback" />
                        <p class="mt-1 text-sm text-gray-500">The URL users will be redirected to after authorization.</p>
                        <x-input-error :messages="$errors->get('redirect')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-4">
                        <a href="{{ route('developer.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900">
                            Cancel
                        </a>
                        <x-primary-button>
                            {{ __('Create App') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
