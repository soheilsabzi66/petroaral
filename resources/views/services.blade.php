@extends('layouts.app')
@section('title', __('messages.nav_services'))
@section('content')
<div class="max-w-7xl mx-auto px-4 py-14">
  <h1 class="text-3xl font-bold brand-navy mb-8">{{ __('messages.nav_services') }}</h1>
  <div class="grid md:grid-cols-2 gap-8">
    @foreach([['design','messages.service_design'],['procurement','messages.service_procurement'],['construction','messages.service_construction'],['commissioning','messages.service_commissioning']] as [$img,$key])
      <div class="bg-white rounded-xl overflow-hidden shadow-sm">
        <img src="{{ asset('assets/images/services/'.$img.'.jpg') }}" class="h-56 w-full object-cover">
        <div class="p-6"><h3 class="font-bold brand-navy text-lg">{{ __($key) }}</h3></div>
      </div>
    @endforeach
  </div>
</div>
@endsection