@extends('layouts.app')
@section('title', __('messages.register'))
@section('content')
<div class="max-w-lg mx-auto my-16 bg-white p-8 rounded-xl shadow">
  <h1 class="text-2xl font-bold brand-navy mb-6">{{ __('messages.register') }}</h1>
  <form method="POST" action="{{ route('register', ['locale'=>app()->getLocale()]) }}" class="space-y-4">
    @csrf
    <div><label class="block text-sm mb-1">{{ __('messages.name') }}</label>
      <input name="name" value="{{ old('name') }}" required class="w-full border rounded px-3 py-2"></div>
    <div><label class="block text-sm mb-1">{{ __('messages.email') }}</label>
      <input name="email" type="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2" dir="ltr"></div>
    <div class="grid grid-cols-2 gap-3">
      <div><label class="block text-sm mb-1">{{ __('messages.phone') }}</label>
        <input name="phone" value="{{ old('phone') }}" class="w-full border rounded px-3 py-2" dir="ltr"></div>
      <div><label class="block text-sm mb-1">{{ __('messages.company') }}</label>
        <input name="company" value="{{ old('company') }}" class="w-full border rounded px-3 py-2"></div>
    </div>
    <div><label class="block text-sm mb-1">{{ __('messages.password') }}</label>
      <input name="password" type="password" required class="w-full border rounded px-3 py-2" dir="ltr"></div>
    <div><label class="block text-sm mb-1">{{ __('messages.password') }} (تکرار)</label>
      <input name="password_confirmation" type="password" required class="w-full border rounded px-3 py-2" dir="ltr"></div>
    <button class="w-full bg-brand-gold text-white py-2 rounded font-bold">{{ __('messages.register') }}</button>
  </form>
</div>
@endsection