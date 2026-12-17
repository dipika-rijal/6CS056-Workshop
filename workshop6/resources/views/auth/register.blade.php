<x-layouts.app title="Register">
    <div class="mx-auto flex w-full max-w-md flex-col justify-center py-8">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-bold text-slate-900">Create an account</h1>
            <p class="mt-1 text-sm text-slate-600">Register to manage your own courses.</p>

            <form action="{{ route('register') }}" method="POST" class="mt-6 space-y-5">
                @csrf

                <x-form-input name="name" label="Name" />
                <x-form-input name="email" label="Email" type="email" />
                <x-form-input name="password" label="Password" type="password" />
                <x-form-input name="password_confirmation" label="Confirm Password" type="password" />

                <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                    <button type="submit"
                            class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700">
                        Register
                    </button>
                    <a href="{{ route('login') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline">
                        Already have an account?
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>