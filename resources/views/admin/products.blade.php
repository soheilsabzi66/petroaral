@extends('layouts.admin')
@section('content')
<div class="flex justify-between items-center mb-6">
  <h1 class="text-2xl font-bold">محصولات</h1>
  <a href="{{ route('admin.products.create', ['locale'=>app()->getLocale()]) }}" class="bg-yellow-600 text-white px-4 py-2 rounded">+ محصول جدید</a>
</div>
<table class="w-full bg-white rounded shadow text-sm">
  <thead class="bg-slate-100"><tr><th class="p-2">عنوان</th><th>اسلاگ</th><th>ترتیب</th><th>فعال</th><th>عملیات</th></tr></thead>
  <tbody>
    @foreach($items as $p)
      <tr class="border-t">
        <td class="p-2">{{ $p->title_fa }}</td>
        <td dir="ltr">{{ $p->slug }}</td>
        <td>{{ $p->order }}</td>
        <td>{{ $p->is_active ? '✓' : '✗' }}</td>
        <td class="space-x-2">
          <a href="{{ route('admin.products.edit', ['locale'=>app()->getLocale(),'product'=>$p->id]) }}" class="text-blue-600">ویرایش</a>
          <form method="POST" action="{{ route('admin.products.destroy', ['locale'=>app()->getLocale(),'product'=>$p->id]) }}" class="inline">@csrf @method('DELETE')
            <button class="text-red-600" onclick="return confirm('حذف شود؟')">حذف</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
{{ $items->links() }}
@endsection