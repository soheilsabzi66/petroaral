@extends('layouts.app')
@section('title', $product->title())
@section('content')
<div class="max-w-4xl mx-auto px-4 py-14">
  <img src="{{ asset('assets/images/products/'.$product->image) }}" class="w-full h-72 object-cover rounded-xl">
  <h1 class="text-3xl font-bold brand-navy mt-6">{{ $product->title() }}</h1>
  <p class="text-slate-700 leading-8 mt-4">{{ $product->desc() }}</p>
  <a href="{{ route('rfq.create', ['locale'=>app()->getLocale(),'product'=>$product->id]) }}" class="inline-block mt-6 bg-brand-gold text-white px-6 py-3 rounded font-bold">{{ __('messages.request_quote') }}</a>
</div>
@endsection