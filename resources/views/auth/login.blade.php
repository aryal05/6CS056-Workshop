<x-layouts.app title="Log In">
    <section class="auth-card">
        <h1>Log In</h1>
        <p>Sign in to manage courses and students.</p>

        <form action="{{ route('login.store') }}" method="POST">
            @csrf
            <x-form-input name="email" label="Email" type="email" autocomplete="email" required autofocus />
            <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required />

            <div class="actions">
                <button type="submit" class="btn">Log In</button>
                <a href="{{ route('register') }}" class="link">Create an account</a>
            </div>
        </form>
    </section>
</x-layouts.app>
