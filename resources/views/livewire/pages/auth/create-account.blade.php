<div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow-md mt-10">
    <h2 class="text-3xl font-semibold text-center mb-6 text-gray-800">Complete Your Profile</h2>

    <form wire:submit.prevent="saveProfile">
        <!-- Full Name -->
        <div class="mb-6">
            <x-input-label for="full_name" :value="__('Full Name')" />
            <x-text-input wire:model="full_name" id="full_name" type="text" class="block w-full px-4 py-2 mt-1 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" required autofocus />
            <x-input-error :messages="$errors->get('full_name')" class="mt-2 text-red-600" />
        </div>

        <!-- Birthday -->
        <div class="mb-6">
            <x-input-label for="birthday" :value="__('Birthday')" />
            <x-text-input wire:model="birthday" id="birthday" type="date" class="block w-full px-4 py-2 mt-1 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" required />
            <x-input-error :messages="$errors->get('birthday')" class="mt-2 text-red-600" />
        </div>

        <!-- Email -->
        <div class="mb-6">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" type="email" class="block w-full px-4 py-2 mt-1 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600" />
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-center mt-6">
            <x-primary-button class="bg-blue-500 text-white hover:bg-blue-600 rounded-lg px-6 py-2">
                {{ __('Save Profile') }}
            </x-primary-button>
        </div>
    </form>
</div>
