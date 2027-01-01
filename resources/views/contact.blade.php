@extends('layouts.app')
@section('title', __('messages.nav_contact'))
@section('content')
<div class="max-w-2xl mx-auto my-14 bg-white p-8 rounded-xl shadow">
  <h1 class="text-2xl font-bold brand-navy mb-6">{{ __('messages.nav_contact') }}</h1>
  <form method="POST" action="{{ route('contact.store', ['locale'=>app()->getLocale()]) }}" class="space-y-4">
    @csrf
    <div><label class="text-sm">{{ __('messages.name') }}</label><input name="name" required class="w-full border rounded px-3 py-2"></div>
    <div><label class="text-sm">{{ __('messages.email') }}</label><input name="email" type="email" required class="w-full border rounded px-3 py-2" dir="ltr"></div>
    <div><label class="text-sm">موضوع</label><input name="subject" class="w-full border rounded px-3 py-2"></div>
    <div><label class="text-sm">{{ __('messages.message') }}</label><textarea name="body" rows="4" required class="w-full border rounded px-3 py-2"></textarea></div>
    <button class="bg-brand-gold text-white px-6 py-2 rounded font-bold">{{ __('messages.send') }}</button>
  </form>
</div>
@endsection