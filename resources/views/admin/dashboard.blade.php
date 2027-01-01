@extends('layouts.admin')
@section('content')
<h1 class="text-2xl font-bold mb-6">داشبورد مدیریت</h1>
<div class="grid md:grid-cols-3 gap-4">
  <div class="bg-white p-6 rounded shadow"><p class="text-slate-500">کاربران</p><p class="text-3xl font-bold">{{ $usersCount }}</p></div>
  <div class="bg-white p-6 rounded shadow"><p class="text-slate-500">استعلام‌های جدید</p><p class="text-3xl font-bold">{{ $rfqsCount }}</p></div>
  <div class="bg-white p-6 rounded shadow"><p class="text-slate-500">پیام‌های خوانده‌نشده</p><p class="text-3xl font-bold">{{ $messagesCount }}</p></div>
</div>
<h2 class="text-xl font-bold mt-8 mb-4">آخرین استعلام‌ها</h2>
<table class="w-full bg-white rounded shadow text-sm">
  <thead class="bg-slate-100"><tr><th class="p-2">نام</th><th>ایمیل</th><th>وضعیت</th><th>تاریخ</th></tr></thead>
  <tbody>
    @foreach($latestRfqs as $r)
      <tr class="border-t"><td class="p-2">{{ $r->name }}</td><td dir="ltr">{{ $r->email }}</td><td>{{ $r->status }}</td><td>{{ $r->created_at->format('Y-m-d') }}</td></tr>
    @endforeach
  </tbody>
</table>
@endsection