@extends('layouts.admin')
@section('content')
<h1 class="text-2xl font-bold mb-6">استعلام‌ها</h1>
<table class="w-full bg-white rounded shadow text-sm">
  <thead class="bg-slate-100"><tr><th class="p-2">نام</th><th>ایمیل</th><th>تلفن</th><th>پیام</th><th>وضعیت</th></tr></thead>
  <tbody>
    @foreach($items as $r)
      <tr class="border-t">
        <td class="p-2">{{ $r->name }}</td>
        <td dir="ltr">{{ $r->email }}</td>
        <td dir="ltr">{{ $r->phone }}</td>
        <td class="max-w-xs truncate">{{ $r->message }}</td>
        <td>
          <form method="POST" action="{{ route('admin.rfqs.status', ['locale'=>app()->getLocale(),'rfq'=>$r->id]) }}">@csrf @method('PATCH')
            <select name="status" onchange="this.form.submit()" class="border rounded px-2 py-1">
              @foreach(['new','in_progress','done'] as $s)
                <option value="{{ $s }}" @selected($r->status===$s)>{{ $s }}</option>
              @endforeach
            </select>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
{{ $items->links() }}
@endsection