<x-layout title="Kinarya | Login">
    <div class="container py-16 md:py-24 flex items-center justify-center min-h-[calc(100vh-80px)]">
        <div class="w-full max-w-md bg-white p-8 rounded-3xl shadow-sm border border-neutral-300">
            <div class="text-center mb-8">
                <img src="{{ asset('images/Logo.png') }}" alt="Kinarya" class="h-16 w-auto mx-auto mb-6">
                <h1 class="font-heading font-bold text-3xl text-primary mb-2">Login</h1>
                <p class="text-tertiary/70 text-sm">Masuk untuk mengelola data UMKM Kinarya.</p>
            </div>

            @if($errors->any())
                <div class="mb-6 bg-red-50 text-red-600 px-4 py-3 rounded-xl border border-red-200 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-tertiary mb-2">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus class="w-full px-4 py-3 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-tertiary mb-2">Password</label>
                    <input type="password" name="password" id="password" required class="w-full px-4 py-3 rounded-xl border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                </div>
                
                <x-button type="submit" variant="primary" class="w-full justify-center py-3">Login</x-button>
            </form>
        </div>
    </div>
</x-layout>
