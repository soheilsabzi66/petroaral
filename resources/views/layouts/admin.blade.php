<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale()==='fa' ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="utf-8"><title>پنل مدیریت</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Vazirmatn', 'Tahoma', 'Arial', 'sans-serif'] },
          colors: { 'brand-navy': '#1e3a8a', 'brand-gold': '#ca8a04' }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Vazirmatn', Tahoma, Arial, sans-serif; }
    .bg-brand-gold { background:#ca8a04; }
    .text-brand-gold { color:#ca8a04; }
  </style>
</head>
<body class="bg-slate-100 text-slate-800 flex">
  <aside class="w-56 bg-slate-900 text-white min-h-screen p-4">
    <a href="{{ route('admin.dashboard', ['locale'=>app()->getLocale()]) }}" class="font-bold text-lg block mb-6 text-brand-gold">پنل مدیریت</a>
    <nav class="space-y-1 text-sm">
      <a href="{{ route('admin.dashboard', ['locale'=>app()->getLocale()]) }}" class="block p-2 hover:bg-slate-700 rounded transition">داشبورد</a>
      <a href="{{ route('admin.users', ['locale'=>app()->getLocale()]) }}" class="block p-2 hover:bg-slate-700 rounded transition">کاربران</a>
      <a href="{{ route('admin.products.index', ['locale'=>app()->getLocale()]) }}" class="block p-2 hover:bg-slate-700 rounded transition">محصولات</a>
      <a href="{{ route('admin.catalogs.index', ['locale'=>app()->getLocale()]) }}" class="block p-2 hover:bg-slate-700 rounded transition">کاتالوگ‌ها</a>
      <a href="{{ route('admin.projects.index', ['locale'=>app()->getLocale()]) }}" class="block p-2 hover:bg-slate-700 rounded transition">پروژه‌ها</a>
      <a href="{{ route('admin.rfqs', ['locale'=>app()->getLocale()]) }}" class="block p-2 hover:bg-slate-700 rounded transition">استعلام‌ها</a>
      <a href="{{ route('admin.messages', ['locale'=>app()->getLocale()]) }}" class="block p-2 hover:bg-slate-700 rounded transition">پیام‌ها</a>
      <a href="{{ route('home', ['locale'=>app()->getLocale()]) }}" class="block p-2 hover:bg-slate-700 rounded transition">مشاهده سایت</a>
    </nav>
  </aside>
  <main class="flex-1 p-8">
    @if(session('status'))<div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('status') }}</div>@endif
    @yield('content')
  </main>
</body>
</html>