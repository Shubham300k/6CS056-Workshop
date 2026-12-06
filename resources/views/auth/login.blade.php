<x-layouts.app title="Login">
    <h1>Login</h1>

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <x-form-input name="email" label="Email" type="email" />

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn">Login</button>
        <a href="{{ route('register') }}">Don't have an account? Register</a>
    </form>
</x-layouts.app>
