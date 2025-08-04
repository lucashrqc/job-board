<x-layout>

    <h1 class="my-16 text-center text-4xl font-medium text-slate-600">Sign in to your account</h1>

    <x-card class="p-10 max-w-md mx-auto">
        <form action="{{ route('auth.store') }}" method="POST">
            @csrf

            <div class="mb-8">
                <label for="email" class="mb-2 block text-sm font-medium text-slate-500">E-mail</label>
                <x-text-input type="email" name="email" value=""></x-text-input>
            </div>

            <div class="mb-8">
                <label for="password" class="mb-2 block text-sm font-medium text-slate-500">Password</label>
                <x-text-input type="password" name="password" value=""></x-text-input>
            </div>

            <div class="mb-8 flex justify-between text-sm font-medium">
                <div>
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" name="remember" value=""
                            class="rounded-sm border border-slate-400" />
                        <label for="">Remember me</label>
                    </div>
                </div>
                <div>
                    <a href="" class="text-indigo-600 hover:underline">
                        Forgot the password?
                    </a>
                </div>
            </div>

            <x-button class="w-full bg-green-50">Login</x-button>
        </form>
    </x-card>
</x-layout>
