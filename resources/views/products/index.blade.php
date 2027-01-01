@extends('layouts.app')
@section('title', __('messages.nav_products'))
@section('content')
<div class="max-w-7xl mx-auto px-4 py-14">
  <h1 class="text-3xl font-bold brand-navy mb-8">{{ __('messages.nav_products') }}</h1>
  <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach($products as $p)
      <a href="{{ route('products.show', ['locale'=>app()->getLocale(),'slug'=>$p->slug]) }}" class="block bg-white rounded-xl overflow-hidden hover:shadow-md transition">
        <img src="{{ asset('assets/images/products/'.$p->image) }}" class="h-40 w-full object-cover">
        <div class="p-4">
          <h3 class="font-bold brand-navy">{{ $p->title() }}</h3>
          <p class="text-sm text-slate-600 mt-1">{{ Str::limit($p->desc(), 80) }}</p>
        </div>
      </a>
    @endforeach
  </div>
</div>
@endsection