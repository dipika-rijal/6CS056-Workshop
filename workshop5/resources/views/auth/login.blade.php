<x-layouts.app title="Login">
    <div class="auth-wrapper">
        <div class="card auth-card">
            <h1>Login</h1>
            <p class="auth-subtitle">Sign in to manage courses and students.</p>

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <x-form-input name="email" label="Email" type="email" />
                <x-form-input name="password" label="Password" type="password" />

                <div class="actions-row">
                    <button type="submit" class="btn">Login</button>
                    <a href="{{ route('register') }}">Create an account</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>