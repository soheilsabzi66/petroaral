@extends('layouts.admin')
@section('content')
<h1 class="text-2xl font-bold mb-6">پیام‌ها</h1>
<table class="w-full bg-white rounded shadow text-sm">
  <thead class="bg-slate-100"><tr><th class="p-2">نام</th><th>ایمیل</th><th>موضوع</th><th>متن</th><th>وضعیت</th></tr></thead>
  <tbody>
    @foreach($items as $m)
      <tr class="border-t">
        <td class="p-2">{{ $m->name }}</td>
        <td dir="ltr">{{ $m->email }}</td>
        <td>{{ $m->subject }}</td>
        <td class="max-w-xs truncate">{{ $m->body }}</td>
        <td>
          @if(!$m->is_read)
            <form method="POST" action="{{ route('admin.messages.read', ['locale'=>app()->getLocale(),'message'=>$m->id]) }}">@csrf @method('PATCH')
              <button class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">خوانده شد</button>
            </form>
          @else
            <span class="text-xs text-slate-500">خوانده‌شده</span>
          @endif
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
{{ $items->links() }}
@endsection