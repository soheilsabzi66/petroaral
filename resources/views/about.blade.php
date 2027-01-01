@extends('layouts.app')
@section('title', __('messages.nav_about'))
@section('content')
<div class="max-w-5xl mx-auto px-4 py-14">
  <h1 class="text-3xl font-bold brand-navy mb-6">{{ __('messages.nav_about') }}</h1>
  <div class="grid md:grid-cols-2 gap-8 items-center">
    <img src="{{ asset('assets/images/about.jpg') }}" class="rounded-xl shadow">
    <div class="text-slate-700 leading-8">
      <p>پترو آرال تجهیز، تأمین‌کننده و شریک مورد اعتماد در زمینه تجهیزات صنعتی است و متعهد به ارائه محصولات با کیفیت و راهکارهای مهندسی است.</p>
      <p class="mt-4">ما با تکیه بر تخصص فنی و رویکرد مشتری‌محور، از موفقیت مشتریان خود در صنایع نفت، گاز و پتروشیمی حمایت می‌کنیم.</p>
    </div>
  </div>
</div>
@endsection