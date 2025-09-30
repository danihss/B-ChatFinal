<?php

use App\Livewire\Forms\LoginForm;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

}; ?>

<div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if ($errors->any())
        <div class="text-red-500 mb-4">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

   <form method="POST" action="{{ route('login') }}">
    @csrf

    <!-- Email -->
    <div>
        <label for="email">Email</label>
        <input id="email" class="w-full border p-2 rounded" type="email" name="email" required autofocus>
    </div>

    <!-- Password -->
    <div class="mt-4">
        <label for="password">Password</label>
        <input id="password" class="w-full border p-2 rounded" type="password" name="password" required>
    </div>

    <!-- Remember Me -->
    <div class="mt-4">
        <label>
            <input type="checkbox" name="remember"> Remember Me
        </label>
    </div>

    <div class="mt-4">
        <button type="submit" class="bg-orange-500 text-white px-4 py-2 rounded">Login</button>
    </div>
    </form>

</div>
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if ($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal',
            text: '{{ $errors->first() }}',
            confirmButtonColor: '#f97316'
        });
    @endif
</script>
@endsection

