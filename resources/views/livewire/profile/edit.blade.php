<div class="max-w-xl mx-auto p-4">
    <h1 class="text-xl font-bold mb-4">Edit Profil</h1>

    @if (session()->has('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="space-y-4">
        <div>
            <label class="block mb-1">Nama</label>
            <input type="text" wire:model="name" class="w-full border p-2 rounded">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">Bio</label>
            <textarea wire:model="bio" class="w-full border p-2 rounded"></textarea>
            @error('bio') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">Foto Profil</label>
            <input type="file" wire:model="photo" class="w-full">
            @error('photo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

            <div class="mt-2">
                @if ($photos) <!-- Cek jika ada foto -->
                    <div class="grid grid-cols-2 gap-2">
                        @foreach ($photos as $photo)
                            <img src="{{ $photo->temporaryUrl() }}" class="w-24 h-24 object-cover rounded">
                        @endforeach
                    </div>
                @elseif ($currentPhoto)
                    <img src="{{ asset($currentPhoto) }}" class="w-24 h-24 object-cover rounded">
                @endif
            </div>
            
            <!-- Foto Input -->
            <input type="file" wire:model="photos" multiple class="w-full">
            @error('photos.*') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            
        </div>

        <button type="submit" class="bg-orange-500 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>
</div>
