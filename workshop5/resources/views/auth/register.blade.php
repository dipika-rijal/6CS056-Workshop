<x-layouts.app title="Register">
    <div class="auth-wrapper">
        <div class="card auth-card">
            <h1>Create an account</h1>
            <p class="auth-subtitle">Register to manage your own courses.</p>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <x-form-input name="name" label="Name" />
                <x-form-input name="email" label="Email" type="email" />
                <x-form-input name="password" label="Password" type="password" />
                <x-form-input name="password_confirmation" label="Confirm Password" type="password" />

                <div class="actions-row">
                    <button type="submit" class="btn">Register</button>
                    <a href="{{ route('login') }}">Already have an account?</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>