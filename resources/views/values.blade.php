@extends('layouts.app')
@section('title', __('messages.values_title'))
@section('content')
<div class="max-w-7xl mx-auto px-4 py-14">
  <h1 class="text-3xl font-bold brand-navy mb-8">{{ __('messages.values_title') }}</h1>
  <div class="grid md:grid-cols-3 gap-6">
    @foreach(['integrity','excellence','innovation','collaboration','sustainability','customer-focus'] as $v)
      <div class="bg-white rounded-xl p-6 shadow-sm text-center">
        <img src="{{ asset('assets/images/values/'.$v.'.png') }}" class="h-20 mx-auto">
        <h3 class="mt-4 font-bold brand-navy">{{ __('messages.value_'.$v) }}</h3>
      </div>
    @endforeach
  </div>
</div>
@endsection