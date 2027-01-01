<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale()==='fa' ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', config('app.name'))</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">

  <!-- فونت Vazirmatn -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Vazirmatn', 'Tahoma', 'Arial', 'sans-serif'],
          },
          colors: {
            'brand-navy': '#1e3a8a',
            'brand-gold': '#ca8a04',
          }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Vazirmatn', Tahoma, Arial, sans-serif; }
    .brand-navy { color:#1e3a8a; }
    .bg-brand-navy { background:#1e3a8a; }
    .bg-brand-gold { background:#ca8a04; }
    .text-brand-gold { color:#ca8a04; }
    .hover\:text-brand-gold:hover { color:#ca8a04; }
    .card-hover { transition: all 0.3s ease; }
    .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }
  </style>
</head>
<body class="bg-slate-50 text-slate-800">
<header class="bg-white shadow-sm relative">
  <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
    <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="flex items-center gap-2">
      <img src="{{ asset('assets/images/logo.png') }}" alt="logo" class="h-12">
      <span class="font-bold brand-navy leading-tight">PETRO ARAL <span class="text-brand-gold">TAJHIZ</span></span>
    </a>
    <nav class="hidden md:flex gap-6 text-sm font-medium">
      <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="hover:text-brand-gold transition">{{ __('messages.nav_home') }}</a>
      <a href="{{ route('about', ['locale' => app()->getLocale()]) }}" class="hover:text-brand-gold transition">{{ __('messages.nav_about') }}</a>
      <a href="{{ route('services', ['locale' => app()->getLocale()]) }}" class="hover:text-brand-gold transition">{{ __('messages.nav_services') }}</a>
      <a href="{{ route('products', ['locale' => app()->getLocale()]) }}" class="hover:text-brand-gold transition">{{ __('messages.nav_products') }}</a>
      <a href="{{ route('catalogs', ['locale' => app()->getLocale()]) }}" class="hover:text-brand-gold transition">{{ __('messages.nav_catalogs') }}</a>
      <a href="{{ route('projects', ['locale' => app()->getLocale()]) }}" class="hover:text-brand-gold transition">{{ __('messages.nav_projects') }}</a>
      <a href="{{ route('contact', ['locale' => app()->getLocale()]) }}" class="hover:text-brand-gold transition">{{ __('messages.nav_contact') }}</a>
    </nav>
    <div class="flex items-center gap-3 text-sm">
      <a href="{{ route('home', ['locale' => app()->getLocale()==='fa' ? 'en' : 'fa']) }}" class="border rounded px-2 py-1 hover:bg-slate-100 transition">{{ app()->getLocale()==='fa' ? 'EN' : 'FA' }}</a>
      @auth
        <a href="{{ route('admin.dashboard', ['locale'=>app()->getLocale()]) }}" class="text-brand-navy font-medium">{{ auth()->user()->name }}</a>
        <form method="POST" action="{{ route('logout', ['locale'=>app()->getLocale()]) }}">@csrf<button class="text-red-600">{{ __('messages.logout') }}</button></form>
      @else
        <a href="{{ route('login', ['locale'=>app()->getLocale()]) }}" class="text-brand-navy font-medium">{{ __('messages.login') }}</a>
        <a href="{{ route('register', ['locale'=>app()->getLocale()]) }}" class="bg-brand-gold text-white px-3 py-1 rounded hover:opacity-90 transition">{{ __('messages.register') }}</a>
      @endauth
    </div>
  </div>
</header>

@if(session('status'))
  <div class="max-w-7xl mx-auto px-4 mt-4">
    <div class="bg-green-50 border border-green-200 text-green-800 p-3 rounded">{{ session('status') }}</div>
  </div>
@endif
@if($errors->any())
  <div class="max-w-7xl mx-auto px-4 mt-4">
    <div class="bg-red-50 border border-red-200 text-red-800 p-3 rounded">
      <ul class="list-disc pr-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  </div>
@endif

<main>@yield('content')</main>

<footer class="bg-brand-navy text-white mt-16">
  <div class="max-w-7xl mx-auto px-4 py-10 grid md:grid-cols-3 gap-8">
    <div>
      <img src="{{ asset('assets/images/logo.png') }}" class="h-14 bg-white rounded p-1">
      <p class="mt-3 text-sm text-slate-200 leading-7">{{ __('messages.footer_about') }}</p>
    </div>
    <div>
      <h4 class="font-bold mb-3 text-brand-gold">{{ __('messages.quick_links') }}</h4>
      <ul class="space-y-2 text-sm text-slate-200">
        <li><a href="{{ route('about', ['locale'=>app()->getLocale()]) }}" class="hover:text-white transition">{{ __('messages.nav_about') }}</a></li>
        <li><a href="{{ route('products', ['locale'=>app()->getLocale()]) }}" class="hover:text-white transition">{{ __('messages.nav_products') }}</a></li>
        <li><a href="{{ route('catalogs', ['locale'=>app()->getLocale()]) }}" class="hover:text-white transition">{{ __('messages.nav_catalogs') }}</a></li>
        <li><a href="{{ route('contact', ['locale'=>app()->getLocale()]) }}" class="hover:text-white transition">{{ __('messages.nav_contact') }}</a></li>
      </ul>
    </div>
    <div>
      <h4 class="font-bold mb-3 text-brand-gold">{{ __('messages.contact_us') }}</h4>
      <p class="text-sm text-slate-200 mb-1">{{ __('messages.address') }}</p>
      <p class="text-sm text-slate-200" dir="ltr">info@petroaral.ir</p>
    </div>
  </div>
  <div class="border-t border-white/10 py-4 text-center text-xs text-slate-300">
    © {{ date('Y') }} PETRO ARAL TAJHIZ Co. — {{ __('messages.all_rights') }}
  </div>
</footer>
</body>
</html>