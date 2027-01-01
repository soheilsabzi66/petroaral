@extends('layouts.app')
@section('title', __('messages.login'))
@section('content')
<div class="max-w-md mx-auto my-16 bg-white p-8 rounded-xl shadow">
  <h1 class="text-xl font-bold brand-navy mb-4">بازیابی رمز عبور</h1>
  <form method="POST" action="{{ route('forgot', ['locale'=>app()->getLocale()]) }}" class="space-y-4">
    @csrf
    <input name="email" type="email" required class="w-full border rounded px-3 py-2" dir="ltr" placeholder="Email">
    <button class="w-full bg-brand-navy text-white py-2 rounded font-bold">{{ __('messages.send') }}</button>
  </form>
</div>
@endsection