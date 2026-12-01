@extends('layouts.app')

@section('content')
<section class="min-h-[80vh] bg-stone-200 px-4 py-6 flex items-center justify-center">
    <div class="w-full max-w-md rounded-2xl border border-stone-500 bg-white p-6 shadow-md">
        <!-- title form -->
        <div class="text-center mb-8">
            <h1 class="text-2xl font-poppins text-gray-900 font-semibold tracking-tight">Sign in as Admin</h1>
        </div>

        <form action="POST" action="{{ route('login.attempt') }}" class="space-y-3">
            @csrf

            <!-- input email -->
            <div>
                <label for="email" class="mb-2 block text-xs font-bold text-gray-900 uppercase tracking-wider">Email</label>
                <div class="relative">
                    <input type="email" name="email" class="w-full rounded-md border px-4 py-1 text-sm @error('email') border-red-500 @else border-stone 400 @enderror transition-all">
                </div>

            </div>
            <!-- input password -->
            <div>
                <label for="password" class="mb-2 block text-xs font-bold text-gray-900 uppercase tracking-wider">Password</label>
                <div class="relative">
                    <input type="password" name="password" class="w-full rounded-md border px-4 py-1 text-sm">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full rounded-xl bg-stone-400 hover:bg-stone-500 text-stone-900 font-bold py-2 shadow=xs transform uppercase">Sign in</button>
            </div>
        </form>

    </div>
</section>
@endsection