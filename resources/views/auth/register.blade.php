<x-layouts.app title="Register">
    <section class="auth-card">
        <h1>Register</h1>
        <p>Create a staff account. New accounts receive the standard user role.</p>

        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            <x-form-input name="name" label="Name" autocomplete="name" required autofocus />
            <x-form-input name="email" label="Email" type="email" autocomplete="email" required />
            <x-form-input name="password" label="Password" type="password" autocomplete="new-password" required />
            <x-form-input name="password_confirmation" label="Confirm Password" type="password" autocomplete="new-password" required />

            <div class="actions">
                <button type="submit" class="btn">Register</button>
                <a href="{{ route('login') }}" class="link">Already registered?</a>
            </div>
        </form>
    </section>
</x-layouts.app>
