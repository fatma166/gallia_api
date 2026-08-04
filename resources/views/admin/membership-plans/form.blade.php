@extends('admin.layouts.app')
@section('title', $item->exists ? 'تعديل باقة' : 'إضافة باقة')
@section('content')
@php $features = old('features', implode("\n", $item->features ?? [])); @endphp
<section class="panel">
  <form method="post" action="{{$item->exists ? route('admin.membership-plans.update', $item->id) : route('admin.membership-plans.store')}}">
    @csrf
    @if($item->exists) @method('PUT') @endif
    <label>اسم الباقة</label>
    <input name="name" value="{{old('name', $item->name)}}" required>
    <label>الرابط المختصر</label>
    <input name="slug" value="{{old('slug', $item->slug)}}">
    <div class="grid">
      <div><label>السعر</label><input name="price" value="{{old('price', $item->price)}}" placeholder="250 ريال"></div>
      <div><label>الفترة</label><input name="period" value="{{old('period', $item->period)}}" placeholder="سنويًا"></div>
    </div>
    <div class="grid">
      <div><label>الشكل</label><select name="tone"><option value="light" @selected(old('tone', $item->tone) === 'light')>فاتح</option><option value="blue" @selected(old('tone', $item->tone) === 'blue')>أزرق</option><option value="gold" @selected(old('tone', $item->tone) === 'gold')>ذهبي</option></select></div>
      <div><label>نص الشارة</label><input name="badge" value="{{old('badge', $item->badge)}}" placeholder="الأكثر اختيارًا"></div>
    </div>
    <label>مميزات الباقة</label>
    <textarea rows="7" name="features" placeholder="كل ميزة في سطر مستقل">{{$features}}</textarea>
    <div class="grid">
      <div><label>نص الزر</label><input name="button_text" value="{{old('button_text', $item->button_text ?? 'اختر هذه الباقة')}}"></div>
      <div><label>رابط الزر</label><input name="button_url" value="{{old('button_url', $item->button_url ?? '/register')}}"></div>
    </div>
    <label>الترتيب</label>
    <input type="number" min="0" name="sort_order" value="{{old('sort_order', $item->sort_order ?? 0)}}">
    <label><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $item->is_featured ?? false))> باقة مميزة</label>
    <label><input type="checkbox" name="is_active" value="1" {{$item->exists ? ($item->is_active ? 'checked' : '') : 'checked'}}> مفعلة</label>
    <br><button class="btn">حفظ</button>
  </form>
</section>
@endsection
