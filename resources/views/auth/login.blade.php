<x-layouts.app title="Login">
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-semibold text-gray-900 mb-6">Login</h1>

        <form action="{{ url('/login') }}" method="POST">
            @csrf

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

            <button type="submit"
                    class="w-full inline-flex justify-center items-center px-4 py-2 rounded-md text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer transition-colors">
                Login
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Don't have an account?
            <a href="{{ url('/register') }}" class="text-blue-600 hover:text-blue-700 font-medium hover:underline">
                Register here
            </a>
        </p>
    </div>
</x-layouts.app>
