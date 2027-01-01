@extends('layouts.app')
@section('title', __('messages.nav_projects'))
@section('content')
<div class="max-w-7xl mx-auto px-4 py-14">
  <h1 class="text-3xl font-bold brand-navy mb-8">{{ __('messages.nav_projects') }}</h1>
  <div class="grid md:grid-cols-3 gap-6">
    @forelse($projects as $p)
      <div class="bg-white rounded-xl overflow-hidden shadow-sm">
        <img src="{{ asset('assets/images/projects/'.$p->image) }}" class="h-48 w-full object-cover">
        <div class="p-4"><h3 class="font-bold brand-navy">{{ $p->title() }}</h3><p class="text-sm text-slate-600 mt-1">{{ $p->desc() }}</p></div>
      </div>
    @empty
      <p class="text-slate-600">به‌زودی پروژه‌ها اضافه می‌شوند.</p>
    @endforelse
  </div>
</div>
@endsection