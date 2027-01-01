@extends('layouts.admin')
@section('content')
<h1 class="text-2xl font-bold mb-6">کاربران</h1>
<table class="w-full bg-white rounded shadow text-sm">
  <thead class="bg-slate-100"><tr><th class="p-2">نام</th><th>ایمیل</th><th>نقش</th><th>وضعیت</th></tr></thead>
  <tbody>
    @foreach($users as $u)
      <tr class="border-t">
        <td class="p-2">{{ $u->name }}</td>
        <td dir="ltr">{{ $u->email }}</td>
        <td>
          <form method="POST" action="{{ route('admin.users.role', ['locale'=>app()->getLocale(),'user'=>$u->id]) }}">@csrf @method('PATCH')
            <select name="role" onchange="this.form.submit()" class="border rounded px-2 py-1">
              @foreach(['customer','sales','admin'] as $r)
                <option value="{{ $r }}" @selected($u->role===$r)>{{ $r }}</option>
              @endforeach
            </select>
          </form>
        </td>
        <td>
          <form method="POST" action="{{ route('admin.users.status', ['locale'=>app()->getLocale(),'user'=>$u->id]) }}">@csrf @method('PATCH')
            <button class="text-xs px-2 py-1 rounded {{ $u->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $u->is_active ? 'فعال' : 'غیرفعال' }}</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
{{ $users->links() }}
@endsection