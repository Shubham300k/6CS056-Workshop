<x-layouts.app title="Register">
    <h1>Register</h1>

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <x-form-input name="name" label="Name" />

        <x-form-input name="email" label="Email" type="email" />

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation">
        </div>

        <button type="submit" class="btn">Register</button>
        <a href="{{ route('login') }}">Already have an account? Login</a>
    </form>
</x-layouts.app>
