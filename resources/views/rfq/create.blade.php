@extends('layouts.app')
@section('title', __('messages.request_quote'))
@section('content')
<div class="max-w-2xl mx-auto my-12 bg-white p-8 rounded-xl shadow">
  <h1 class="text-2xl font-bold brand-navy mb-6">{{ __('messages.request_quote') }}</h1>
  <form method="POST" action="{{ route('rfq.store', ['locale'=>app()->getLocale()]) }}" class="grid md:grid-cols-2 gap-4">
    @csrf
    <input type="hidden" name="product_id" value="{{ $productId }}">
    <div><label class="text-sm">{{ __('messages.name') }}</label><input name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required class="w-full border rounded px-3 py-2"></div>
    <div><label class="text-sm">{{ __('messages.email') }}</label><input name="email" type="email" value="{{ old('email', auth()->user()->email ?? '') }}" required class="w-full border rounded px-3 py-2" dir="ltr"></div>
    <div><label class="text-sm">{{ __('messages.phone') }}</label><input name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" required class="w-full border rounded px-3 py-2" dir="ltr"></div>
    <div><label class="text-sm">{{ __('messages.company') }}</label><input name="company" value="{{ old('company', auth()->user()->company ?? '') }}" class="w-full border rounded px-3 py-2"></div>
    <div class="md:col-span-2"><label class="text-sm">{{ __('messages.message') }}</label><textarea name="message" rows="4" required class="w-full border rounded px-3 py-2">{{ old('message') }}</textarea></div>
    <div class="md:col-span-2"><button class="bg-brand-gold text-white px-6 py-2 rounded font-bold">{{ __('messages.send') }}</button></div>
  </form>
</div>
@endsection