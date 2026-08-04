@extends('admin.layouts.app')
@section('title', $item->exists ? 'تعديل '.$title : 'إضافة '.$title)
@section('content')
@php
  $metadata = is_array($item->metadata ?? null) ? $item->metadata : [];
  $tracks = old('tracks', implode("\n", $metadata['tracks'] ?? $metadata['points'] ?? []));
@endphp
<section class="panel">
  <form method="post" enctype="multipart/form-data" action="{{$item->exists ? route('admin.'.$resource.'.update', $item->id) : route('admin.'.$resource.'.store')}}">
    @csrf
    @if($item->exists) @method('PUT') @endif

    <label>العنوان</label>
    <input name="title" value="{{old('title', $item->title)}}" required>

    <label>الرابط المختصر</label>
    <input name="slug" value="{{old('slug', $item->slug)}}">

    @if($resource === 'news')
      <div class="grid">
        <div>
          <label>تصنيف الخبر</label>
          <select name="category_id">
            <option value="">بدون تصنيف</option>
            @foreach(($newsCategories ?? []) as $category)
              <option value="{{$category->id}}" @selected(old('category_id', $item->category_id) == $category->id)>{{$category->name}}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label>عدد القراءات</label>
          <input type="number" min="0" name="read_count" value="{{old('read_count', $item->read_count ?? 0)}}">
        </div>
      </div>
      <label>الكلمات المفتاحية للمواضيع ذات الصلة</label>
      <input name="keywords" value="{{old('keywords', implode('، ', $metadata['keywords'] ?? []))}}" placeholder="مثال: تعليم، مؤتمر، استثمار">
      <small>اكتب الكلمات مفصولة بفواصل. سيتم استخدامها لاختيار مواضيع ذات صلة لا تشمل الخبر الحالي.</small>
      <label><input type="checkbox" name="is_marked" value="1" @checked(old('is_marked', $item->is_marked ?? false))> إظهار علامة بجوار الخبر</label>
    @endif

    <label>ملخص</label>
    <textarea name="excerpt">{{old('excerpt', $item->excerpt)}}</textarea>

    <label>المحتوى</label>
    <textarea rows="9" name="body">{{old('body', $item->body)}}</textarea>

    <label>صورة</label>
    <input type="file" name="image">
    @if($item->image)<img class="preview" src="{{$item->image}}">@endif

    <label>رابط خارجي</label>
    <input name="link" value="{{old('link', $item->link)}}">

    <div class="grid">
      <div><label>تاريخ الفعالية</label><input type="date" name="event_date" value="{{old('event_date', optional($item->event_date)->format('Y-m-d'))}}"></div>
      <div><label>تاريخ النشر</label><input type="date" name="published_at" value="{{old('published_at', optional($item->published_at)->format('Y-m-d'))}}"></div>
    </div>

    @if($resource === 'events')
      <div class="grid">
        <div><label>وقت الفعالية</label><input name="event_time" value="{{old('event_time', $metadata['time'] ?? $metadata['event_time'] ?? '')}}" placeholder="9:00 AM"></div>
        <div><label>المكان / المدينة</label><input name="venue" value="{{old('venue', $metadata['venue'] ?? $metadata['location'] ?? '')}}" placeholder="دبي - الإمارات العربية المتحدة"></div>
      </div>
      <div class="grid">
        <div><label>عدد الحضور / المقاعد</label><input name="attendees" value="{{old('attendees', $metadata['attendees'] ?? $metadata['capacity'] ?? '')}}" placeholder="500+ مشارك"></div>
        <div><label>نص زر الحجز</label><input name="cta_label" value="{{old('cta_label', $metadata['cta_label'] ?? 'احجز مقعدك الآن')}}"></div>
      </div>
      <div class="grid">
        <div><label>هاتف التواصل</label><input name="contact_phone" value="{{old('contact_phone', $metadata['phone'] ?? $metadata['contact_phone'] ?? '')}}" placeholder="+971 50 123 4567"></div>
        <div><label>بريد التواصل</label><input type="email" name="contact_email" value="{{old('contact_email', $metadata['email'] ?? $metadata['contact_email'] ?? '')}}" placeholder="events@ecommunity.org"></div>
      </div>
      <label>محاور الفعالية كنقاط</label>
      <textarea rows="6" name="tracks" placeholder="كل محور في سطر منفصل">{{$tracks}}</textarea>
      <small>كل سطر سيظهر كنقطة مستقلة بجانب أيقونة في صفحة تفاصيل الفعالية.</small>

      <label>معلومات إضافية</label>
      <textarea rows="4" name="additional_info">{{old('additional_info', $metadata['additional_info'] ?? '')}}</textarea>
    @endif

    <label><input type="checkbox" name="is_published" value="1" {{$item->exists ? ($item->is_published ? 'checked' : '') : 'checked'}}> نشر المحتوى</label>
    <br>
    <button class="btn">حفظ</button>
  </form>
</section>
@endsection
