@extends('layouts.admin')
@section('content')
<h1 class="text-2xl font-bold mb-6">{{ $item->exists ? 'ویرایش کاتالوگ' : 'کاتالوگ جدید' }}</h1>
<form method="POST" action="{{ $item->exists ? route('admin.catalogs.update', ['locale'=>app()->getLocale(),'catalog'=>$item->id]) : route('admin.catalogs.store', ['locale'=>app()->getLocale()]) }}" enctype="multipart/form-data" class="bg-white p-6 rounded shadow space-y-4 max-w-2xl">
  @csrf
  @if($item->exists) @method('PUT') @endif
  <div class="grid md:grid-cols-2 gap-4">
    <div><label class="text-sm">عنوان فارسی</label><input name="title_fa" value="{{ old('title_fa', $item->title_fa) }}" required class="w-full border rounded px-3 py-2"></div>
    <div><label class="text-sm">Title English</label><input name="title_en" value="{{ old('title_en', $item->title_en) }}" required class="w-full border rounded px-3 py-2" dir="ltr"></div>
  </div>
  <div><label class="text-sm">توضیح فارسی</label><textarea name="desc_fa" rows="2" class="w-full border rounded px-3 py-2">{{ old('desc_fa', $item->desc_fa) }}</textarea></div>
  <div><label class="text-sm">Description English</label><textarea name="desc_en" rows="2" class="w-full border rounded px-3 py-2" dir="ltr">{{ old('desc_en', $item->desc_en) }}</textarea></div>
  <div><label class="text-sm">فایل PDF {{ $item->exists ? '(اختیاری)' : '' }}</label><input name="file" type="file" accept=".pdf" {{ $item->exists ? '' : 'required' }} class="w-full"></div>
  <button class="bg-yellow-600 text-white px-6 py-2 rounded font-bold">ذخیره</button>
</form>
@endsection