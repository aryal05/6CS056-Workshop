<x-layouts.app title="Register">
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-semibold text-gray-900 mb-6">Register</h1>

        <form action="{{ url('/register') }}" method="POST">
            @csrf

            <x-form-input
                name="name"
                label="Name"
                type="text"
                required
            />

            <x-form-input
                name="email"
                label="Email"
                type="email"
                required
            />

            <x-form-input
                name="password"
                label="Password"
                type="password"
                required
            />

            <x-form-input
                name="password_confirmation"
                label="Confirm Password"
                type="password"
                required
            />

            <button type="submit"
                    class="w-full inline-flex justify-center items-center px-4 py-2 rounded-md text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer transition-colors">
                Register
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already have an account?
            <a href="{{ url('/login') }}" class="text-blue-600 hover:text-blue-700 font-medium hover:underline">
                Login here
            </a>
        </p>
    </div>
</x-layouts.app>
