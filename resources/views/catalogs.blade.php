@extends('layouts.app')
@section('title', __('messages.nav_catalogs'))
@section('content')
<div class="max-w-7xl mx-auto px-4 py-14">
  <h1 class="text-3xl font-bold brand-navy mb-8">{{ __('messages.nav_catalogs') }}</h1>
  @if($catalogs->isEmpty())
    <p class="text-slate-600">به‌زودی کاتالوگ‌ها اضافه می‌شوند.</p>
  @else
    <div class="grid md:grid-cols-3 gap-6">
      @foreach($catalogs as $c)
        <div class="bg-white rounded-xl shadow-sm p-4">
          <h3 class="font-bold brand-navy">{{ $c->title() }}</h3>
          <p class="text-sm text-slate-600 mt-1">{{ $c->desc() }}</p>
          <a href="{{ asset('download/'.$c->file_path) }}" target="_blank" class="inline-block mt-3 text-brand-gold font-bold">دانلود PDF</a>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection