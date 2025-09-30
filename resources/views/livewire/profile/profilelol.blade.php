<x-app-layout>
    <div class="relative w-full max-w-screen-xl mx-auto px-6 sm:px-12 py-12 bg-white shadow-xl rounded-none sm:rounded-3xl text-[17px]">
        
        <!-- Tombol Logout di kanan atas -->
        <div class="absolute top-6 right-6">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="bg-gray-800 hover:bg-gray-900 text-white font-semibold px-6 py-2 rounded-lg text-base transition">
                    Logout
                </button>
            </form>
        </div>

        <!-- Tombol Back -->
        <div class="mb-10">
            <a href="/app" class="inline-flex items-center text-lg font-medium text-gray-600 hover:text-gray-800 transition">
                ← Back to Home
            </a>
        </div>

        <!-- Informasi Profil -->
        <div class="mb-10 border border-gray-200 rounded-xl p-6 bg-gray-50">
            <h2 class="text-2xl font-semibold text-gray-800 mb-2">Profile Information</h2>
            <ul class="text-gray-700 text-lg space-y-1">
                <li><strong>Birthdate:</strong> {{ auth()->user()->birthdate ?? '-' }}</li>
                <li><strong>Status:</strong> {{ auth()->user()->status ?? '-' }}</li>
                <li><strong>Email:</strong> {{ auth()->user()->email }}</li>
                <li><strong>Username:</strong> {{ auth()->user()->username ?? '-' }}</li>
                <li><strong>Joined:</strong> {{ auth()->user()->created_at->format('F d, Y') }}</li>
                <li><strong>Campus:</strong> {{ auth()->user()->campus ?? '-' }}</li>

            </ul>
        </div>

        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div class="mb-8 px-6 py-4 text-green-700 bg-green-100 rounded-xl shadow-sm text-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Update -->
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-10 pb-20">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div>
                <label class="block text-lg font-semibold text-gray-800 mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                    class="w-full border border-gray-300 p-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 text-lg">
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-lg font-semibold text-gray-800 mb-2">Description</label>
                <textarea name="description" rows="5"
                    class="w-full border border-gray-300 p-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 text-lg">{{ old('description', auth()->user()->description) }}</textarea>
            </div>

            <!-- Birthdate -->
            <div>
                <label class="block text-lg font-semibold text-gray-800 mb-2">Birthdate</label>
                <input type="date" name="birthdate" value="{{ old('birthdate', auth()->user()->birthdate) }}"
                    class="w-full border border-gray-300 p-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 text-lg">
            </div>

            <!-- Password -->
            <div>
                <label class="block text-lg font-semibold text-gray-800 mb-2">New Password <span class="text-gray-400 text-base">(optional)</span></label>
                <input type="password" name="password"
                    class="w-full border border-gray-300 p-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 text-lg">
            </div>

            @php
                $existingPhotos = auth()->user()->photos ?? [];
            @endphp

            <!-- Gender -->
            <div>
                <label class="block text-lg font-semibold text-gray-800 mb-2">Gender</label>
                <select name="gender"
                    class="w-full border border-gray-300 p-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 text-lg">
                    <option value="">Select Gender</option>
                    <option value="male" {{ old('gender', auth()->user()->gender) == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender', auth()->user()->gender) == 'female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('gender')
                    <p class="text-base text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div>
                <label class="block text-lg font-semibold text-gray-800 mb-2">Status</label>
                <select name="status" class="w-full border border-gray-300 p-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 text-lg">
                    <option value="">Select Status</option>
                    <option value="single" {{ old('status', auth()->user()->status) == 'single' ? 'selected' : '' }}>Single</option>
                    <option value="taken" {{ old('status', auth()->user()->status) == 'taken' ? 'selected' : '' }}>Taken</option>
                    <option value="complicated" {{ old('status', auth()->user()->status) == 'complicated' ? 'selected' : '' }}>Complicated</option>
                </select>
                @error('status')
                    <p class="text-base text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Campus (Menambahkan pilihan kampus) -->
            <div>
                <label class="block text-lg font-semibold text-gray-800 mb-2">Campus</label>
                <select name="campus" class="w-full border border-gray-300 p-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 text-lg">
                    <option value="">Select Campus</option>
                    <option value="BINUS @Kemanggisan" {{ old('campus', auth()->user()->campus) == 'BINUS @Kemanggisan' ? 'selected' : '' }}>BINUS @Kemanggisan</option>
                    <option value="BINUS @Alam Sutera" {{ old('campus', auth()->user()->campus) == 'BINUS @Alam Sutera' ? 'selected' : '' }}>BINUS @Alam Sutera</option>
                    <option value="BINUS @Senayan" {{ old('campus', auth()->user()->campus) == 'BINUS @Senayan' ? 'selected' : '' }}>BINUS @Senayan</option>
                    <option value="BINUS @Bekasi" {{ old('campus', auth()->user()->campus) == 'BINUS @Bekasi' ? 'selected' : '' }}>BINUS @Bekasi</option>
                    <option value="BINUS @Bandung" {{ old('campus', auth()->user()->campus) == 'BINUS @Bandung' ? 'selected' : '' }}>BINUS @Bandung</option>
                    <option value="BINUS @Malang" {{ old('campus', auth()->user()->campus) == 'BINUS @Malang' ? 'selected' : '' }}>BINUS @Malang</option>
                    <option value="BINUS @Semarang" {{ old('campus', auth()->user()->campus) == 'BINUS @Semarang' ? 'selected' : '' }}>BINUS @Semarang</option>
                </select>
                @error('campus')
                    <p class="text-base text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

           <!-- Fakultas -->
            <div>
                <label class="block text-lg font-semibold text-gray-800 mb-2">Faculty</label>
                <select name="faculty_id" 
                        class="w-full border border-gray-300 p-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 text-lg"
                        id="faculty-select">
                    <option value="">Select Faculty</option>
                    @foreach($faculties as $faculty)
                        <option value="{{ $faculty->id }}" 
                                {{ old('faculty_id', auth()->user()->faculty_id) == $faculty->id ? 'selected' : '' }}>
                            {{ $faculty->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Jurusan -->
            <div id="major-container" style="display: none;">
                <label class="block text-lg font-semibold text-gray-800 mb-2">Major</label>
                <select name="major_id" 
                        class="w-full border border-gray-300 p-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 text-lg"
                        id="major-select">
                    <option value="">Select Major</option>
                </select>
            </div>


            <!-- Upload 4 Foto -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @for ($i = 0; $i < 4; $i++)
                    <div class="relative w-full h-[350px] border-2 border-dashed rounded-2xl overflow-hidden group hover:shadow-lg transition-all">
                        <input type="file"
                            name="photos[{{ $i }}]"
                            accept="image/*"
                            onchange="previewImage(event, {{ $i }})"
                            class="absolute inset-0 opacity-0 cursor-pointer z-10" />

                        <div class="absolute inset-0 flex items-center justify-center bg-gray-100 group-hover:bg-gray-200 transition">
                            <svg id="icon-{{ $i }}" xmlns="http://www.w3.org/2000/svg"
                                class="h-16 w-16 text-gray-400 {{ isset($existingPhotos[$i]) ? 'hidden' : '' }}"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>

                            <img id="preview-{{ $i }}"
                                src="{{ isset($existingPhotos[$i]) ? asset('storage/' . $existingPhotos[$i]) : '' }}"
                                class="w-full h-full object-cover {{ isset($existingPhotos[$i]) ? '' : 'hidden' }}" />
                        </div>
                    </div>
                @endfor
            </div>

            <!-- Tombol Save -->
            <div class="pt-10">
                <button type="submit"
                    class="w-full sm:w-auto bg-orange-500 hover:bg-orange-600 text-white font-bold px-10 py-4 rounded-xl text-lg transition">
                    Save Profile
                </button>
            </div>
        </form>

        <!-- Delete Account di kanan bawah -->
        <div class="absolute bottom-6 right-6">
            <form action="{{ route('profile.delete') }}" method="POST" onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-3 rounded-xl text-base transition">
                    Delete Account
                </button>
            </form>
        </div>
    </div>

    <!-- Preview Script -->
    <script>
        function previewImage(event, index) {
            const reader = new FileReader();
            reader.onload = function () {
                const preview = document.getElementById('preview-' + index);
                const icon = document.getElementById('icon-' + index);
                preview.src = reader.result;
                preview.classList.remove('hidden');
                if (icon) icon.classList.add('hidden');
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
    <!-- Fakultas & Jurusan Script -->
    <script>
document.addEventListener('DOMContentLoaded', function () {
    const facultySelect = document.getElementById('faculty-select');
    const majorSelect = document.getElementById('major-select');
    const majorContainer = document.getElementById('major-container');

    // Ambil nilai default dari Laravel (untuk edit profile)
    const selectedFacultyId = "{{ old('faculty_id', auth()->user()->faculty_id) }}";
    const selectedMajorId = "{{ old('major_id', auth()->user()->major_id) }}";

    function loadMajors(facultyId, preselectedMajorId = null) {
        fetch(`/majors-by-faculty/${facultyId}`)
            .then(response => response.json())
            .then(data => {
                majorSelect.innerHTML = '<option value="">Select Major</option>';
                data.majors.forEach(major => {
                    const option = document.createElement('option');
                    option.value = major.id;
                    option.textContent = major.name;
                    if (preselectedMajorId && preselectedMajorId == major.id) {
                        option.selected = true;
                    }
                    majorSelect.appendChild(option);
                });
                majorContainer.style.display = 'block';
            });
    }

    // Event ketika fakultas berubah
    facultySelect.addEventListener('change', function () {
        const facultyId = this.value;
        if (facultyId) {
            loadMajors(facultyId);
        } else {
            majorSelect.innerHTML = '<option value="">Select Major</option>';
            majorContainer.style.display = 'none';
        }
    });

    // Saat halaman pertama kali dimuat & fakultas sudah dipilih
    if (selectedFacultyId) {
        loadMajors(selectedFacultyId, selectedMajorId);
    }
});
</script>
</x-app-layout>
