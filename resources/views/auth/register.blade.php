<x-layouts.app title="Register">
    {{-- Centred panel: full width on mobile, max-w-md on larger screens --}}
    <div class="flex justify-center py-4 sm:py-10">
        <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-bold text-gray-900">Create an account</h1>
            <p class="mt-1 mb-6 text-sm text-gray-500">Register to start managing courses and students.</p>

            <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
                @csrf

                <x-form-input name="name" label="Name" />

                <x-form-input name="email" label="Email" type="email" />

                <x-form-input name="password" label="Password" type="password" />

                <x-form-input name="password_confirmation" label="Confirm Password" type="password" />

                <button type="submit" class="w-full inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Register</button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">Login</a>
            </p>
        </div>
    </div>
</x-layouts.app>
