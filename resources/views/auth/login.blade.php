@extends('layouts.app')
@section('title', __('messages.login'))
@section('content')
<div class="max-w-md mx-auto my-16 bg-white p-8 rounded-xl shadow">
  <h1 class="text-2xl font-bold brand-navy mb-6">{{ __('messages.login') }}</h1>
  <form method="POST" action="{{ route('login', ['locale'=>app()->getLocale()]) }}" class="space-y-4">
    @csrf
    <div><label class="block text-sm mb-1">{{ __('messages.email') }}</label>
      <input name="email" type="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2" dir="ltr"></div>
    <div><label class="block text-sm mb-1">{{ __('messages.password') }}</label>
      <input name="password" type="password" required class="w-full border rounded px-3 py-2" dir="ltr"></div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> {{ __('messages.remember') }}</label>
    <button class="w-full bg-brand-navy text-white py-2 rounded font-bold">{{ __('messages.login') }}</button>
  </form>
  <p class="mt-4 text-sm text-center"><a href="{{ route('register', ['locale'=>app()->getLocale()]) }}" class="brand-navy underline">{{ __('messages.register') }}</a></p>
</div>
@endsection