<x-guest-layout>
    <x-authentication-card>
    <x-slot name="logo">
            <div style="text-align: center;">
                <h1 class="heading-animation">
                    Welcome to News Archive System
                </h1>
                <div style="display: inline-block;">
                    <x-authentication-card-logo />
                </div>
            </div>
        </x-slot>

        <x-validation-errors class="mb-4" />

        @session('status')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <x-label for="service_no" value="{{ __('Service No') }}" />
                <x-input id="service_no" class="block mt-1 w-full input-field" type="text" name="service_no" :value="old('service_no')" required autofocus autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" class="block mt-1 w-full input-field" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="block mt-4">
                <label for="remember_me" class="flex items-center">
                    <x-checkbox id="remember_me" name="remember" />
                    <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-button class="ms-4 btn-primary">
                    {{ __('Log in') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>

<style>
body {
    background: url('/logo/login.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #E0E0E0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.btn-primary {
    background-color: #3A7CA5;
    border-color: #3A7CA5;
}

.btn-primary:hover {
    background-color: #326B8A;
    border-color: #326B8A;
}

.input-field {
    background-color: #2C2C3E;
    border: 1px solid #444;
    color: #E0E0E0;
    padding: 8px;
    border-radius: 5px;
}

.input-field:focus {
    border-color: #3A7CA5;
    outline: none;
}

.alert-danger {
    background-color: #FF4C4C;
    color: #fff;
}

.alert-success {
    background-color: #4CAF50;
    color: #fff;
}

/* Animation for the heading */
.heading-animation {
    font-size: 35px;
    font-weight: bold;
    margin-bottom: 10px;
    color: #E0E0E0;
    opacity: 0;
    transform: translateY(-20px);
    animation: fadeSlideDown 1s forwards;
}

@keyframes fadeSlideDown {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
