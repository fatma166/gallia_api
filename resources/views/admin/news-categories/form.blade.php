@extends('admin.layouts.app')
@section('title', $item->exists ? 'تعديل تصنيف' : 'إضافة تصنيف')
@section('content')
<section class="panel">
  <form method="post" action="{{$item->exists ? route('admin.news-categories.update', $item->id) : route('admin.news-categories.store')}}">
    @csrf
    @if($item->exists) @method('PUT') @endif
    <label>اسم التصنيف</label>
    <input name="name" value="{{old('name', $item->name)}}" required>
    <label>الرابط المختصر</label>
    <input name="slug" value="{{old('slug', $item->slug)}}" placeholder="community-news">
    <label>الأيقونة / العلامة</label>
    <input name="icon" value="{{old('icon', $item->icon)}}" placeholder="◇ أو اسم أيقونة">
    <label>الترتيب</label>
    <input type="number" min="0" name="sort_order" value="{{old('sort_order', $item->sort_order ?? 0)}}">
    <label><input type="checkbox" name="is_active" value="1" {{$item->exists ? ($item->is_active ? 'checked' : '') : 'checked'}}> مفعل</label>
    <br><button class="btn">حفظ</button>
  </form>
</section>
@endsection
