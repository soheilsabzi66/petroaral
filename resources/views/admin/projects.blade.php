@extends('layouts.admin')
@section('content')
<div class="flex justify-between items-center mb-6">
  <h1 class="text-2xl font-bold">پروژه‌ها</h1>
  <a href="{{ route('admin.projects.create', ['locale'=>app()->getLocale()]) }}" class="bg-yellow-600 text-white px-4 py-2 rounded">+ پروژه جدید</a>
</div>

@if(session('status'))
  <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('status') }}</div>
@endif

<table class="w-full bg-white rounded shadow text-sm">
  <thead class="bg-slate-100">
    <tr>
      <th class="p-2 text-right">عنوان</th>
      <th class="text-right">عملیات</th>
    </tr>
  </thead>
  <tbody>
    @forelse($items as $p)
      <tr class="border-t">
        <td class="p-2">{{ $p->title_fa }}</td>
        <td class="space-x-2">
          <a href="{{ route('admin.projects.edit', ['locale'=>app()->getLocale(),'project'=>$p->id]) }}" class="text-blue-600">ویرایش</a>
          <form method="POST" action="{{ route('admin.projects.destroy', ['locale'=>app()->getLocale(),'project'=>$p->id]) }}" class="inline">
            @csrf @method('DELETE')
            <button class="text-red-600" onclick="return confirm('حذف شود؟')">حذف</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="2" class="p-4 text-center text-slate-500">هیچ پروژه‌ای وجود ندارد. روی «+ پروژه جدید» کلیک کنید.</td></tr>
    @endforelse
  </tbody>
</table>

<div class="mt-4">{{ $items->links() }}</div>
@endsection