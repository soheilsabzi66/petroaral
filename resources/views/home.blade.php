@extends('layouts.app')
@section('title', __('messages.home_title'))
@section('content')
<section class="relative">
<img src="{{ asset('assets/images/banner-hero.jpg') }}" class="w-full object-contain bg-slate-900" style="height:500px; display:block; object-position: center top;" alt="banner">
  <div class="absolute inset-0 bg-gradient-to-l from-slate-900/90 via-slate-900/60 to-transparent flex items-center">
    <div class="max-w-7xl mx-auto px-4 text-white w-full">
      <h1 class="text-3xl md:text-5xl font-extrabold mb-4 leading-tight">{{ __('messages.hero_title') }}</h1>
      <p class="text-lg md:text-xl text-slate-100 max-w-2xl leading-relaxed">{{ __('messages.hero_sub') }}</p>
      <div class="mt-8 flex flex-wrap gap-4">
        <a href="{{ route('products', ['locale'=>app()->getLocale()]) }}" class="bg-brand-gold px-6 py-3 rounded-lg font-bold hover:opacity-90 transition shadow-lg">{{ __('messages.nav_products') }}</a>
        <a href="{{ route('rfq.create', ['locale'=>app()->getLocale()]) }}" class="border-2 border-white px-6 py-3 rounded-lg font-bold hover:bg-white hover:text-slate-900 transition">{{ __('messages.request_quote') }}</a>
      </div>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-16">
  <div class="text-center mb-10">
    <h2 class="text-3xl font-bold brand-navy">{{ __('messages.our_services') }}</h2>
    <div class="w-20 h-1 bg-brand-gold mx-auto mt-3 rounded"></div>
  </div>
  <div class="grid md:grid-cols-4 gap-6">
    @foreach([['design','messages.service_design'],['procurement','messages.service_procurement'],['construction','messages.service_construction'],['commissioning','messages.service_commissioning']] as [$img,$key])
      <div class="bg-white rounded-xl shadow-sm overflow-hidden card-hover">
        <img src="{{ asset('assets/images/services/'.$img.'.jpg') }}" class="h-40 w-full object-cover">
        <div class="p-5">
          <h3 class="font-bold brand-navy text-center">{{ __($key) }}</h3>
        </div>
      </div>
    @endforeach
  </div>
</section>

<section class="bg-white py-16">
  <div class="max-w-7xl mx-auto px-4">
    <div class="text-center mb-10">
      <h2 class="text-3xl font-bold brand-navy">{{ __('messages.our_products') }}</h2>
      <div class="w-20 h-1 bg-brand-gold mx-auto mt-3 rounded"></div>
    </div>
    <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
      @foreach($products as $p)
        <a href="{{ route('products.show', ['locale'=>app()->getLocale(),'slug'=>$p->slug]) }}" class="block bg-slate-50 rounded-xl overflow-hidden card-hover">
          <img src="{{ asset('assets/images/products/'.$p->image) }}" class="h-40 w-full object-cover">
          <div class="p-4">
            <h3 class="font-bold brand-navy">{{ $p->title() }}</h3>
            <p class="text-sm text-slate-600 mt-1">{{ Str::limit($p->desc(), 80) }}</p>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-16">
  <div class="text-center mb-10">
    <h2 class="text-3xl font-bold brand-navy">{{ __('messages.values_title') }}</h2>
    <div class="w-20 h-1 bg-brand-gold mx-auto mt-3 rounded"></div>
  </div>
  <div class="grid md:grid-cols-3 lg:grid-cols-6 gap-4">
    @foreach(['integrity','excellence','innovation','collaboration','sustainability','customer-focus'] as $v)
      <div class="bg-white rounded-xl p-5 text-center shadow-sm card-hover">
        <img src="{{ asset('assets/images/values/'.$v.'.png') }}" class="h-16 mx-auto">
        <p class="mt-3 font-bold text-sm brand-navy">{{ __('messages.value_'.$v) }}</p>
      </div>
    @endforeach
  </div>
</section>
@endsection