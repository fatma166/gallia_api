@extends('admin.layouts.app') @section('title','الهوية والنصوص والصور') @section('content')<section class="panel"><p>من هنا تتحكم في اسم الموقع والشعار ونصوص الصفحة الرئيسية وصور الواجهة.</p><form method="post" enctype="multipart/form-data" action="{{route('admin.settings.update')}}">@csrf @method('PUT')<label>اسم الموقع</label><input name="site_name" value="{{$settings['site_name']??''}}"><label>وصف الموقع</label><textarea name="site_description">{{$settings['site_description']??''}}</textarea><div class="grid"><div><label>بريد التواصل</label><input name="contact_email" value="{{$settings['contact_email']??''}}"></div><div><label>الهاتف</label><input name="contact_phone" value="{{$settings['contact_phone']??''}}"></div></div><hr><label>نص ما قبل العنوان الرئيسي</label><input name="hero_eyebrow" value="{{$settings['hero_eyebrow']??''}}"><label>عنوان الواجهة</label><input name="hero_title" value="{{$settings['hero_title']??''}}"><label>العنوان الفرعي</label><input name="hero_subtitle" value="{{$settings['hero_subtitle']??''}}"><label>وصف الواجهة</label><textarea name="hero_description">{{$settings['hero_description']??''}}</textarea><div class="grid"><div><label>عنوان الخدمات</label><input name="services_title" value="{{$settings['services_title']??''}}"></div><div><label>عنوان الأخبار</label><input name="news_title" value="{{$settings['news_title']??''}}"></div><div><label>عنوان الفعاليات</label><input name="events_title" value="{{$settings['events_title']??''}}"></div></div><label>وصف الخدمات</label><textarea name="services_description">{{$settings['services_description']??''}}</textarea><label>عنوان من نحن</label><input name="about_title" value="{{$settings['about_title']??''}}"><label>نص من نحن</label><textarea name="about_body">{{$settings['about_body']??''}}</textarea><div class="grid"><div><label>الشعار</label><input type="file" name="logo">@if(!empty($settings['logo']))<img src="{{$settings['logo']}}" style="max-width:160px">@endif</div><div><label>صورة الواجهة</label><input type="file" name="hero_image">@if(!empty($settings['hero_image']))<img src="{{$settings['hero_image']}}" style="max-width:160px">@endif</div></div><hr>
<h2>إعدادات صفحة تواصل معنا</h2>
<div class="grid">
  <div><label>عنوان صفحة التواصل</label><input name="contact_title" value="{{$settings['contact_title']??''}}"></div>
  <div><label>العنوان الفرعي</label><input name="contact_subtitle" value="{{$settings['contact_subtitle']??''}}"></div>
</div>
<label>وصف صفحة التواصل</label><textarea name="contact_description">{{$settings['contact_description']??''}}</textarea>
<div class="grid">
  <div><label>بريد التواصل</label><input name="contact_email" value="{{$settings['contact_email']??''}}"></div>
  <div><label>الهاتف</label><input name="contact_phone" value="{{$settings['contact_phone']??''}}"></div>
  <div><label>واتساب</label><input name="contact_whatsapp" value="{{$settings['contact_whatsapp']??''}}"></div>
  <div><label>ساعات العمل</label><input name="contact_working_hours" value="{{$settings['contact_working_hours']??''}}"></div>
</div>
<label>العنوان</label><input name="contact_address" value="{{$settings['contact_address']??''}}">
<div class="grid">
  <div><label>رابط الخريطة</label><input name="contact_map_url" value="{{$settings['contact_map_url']??''}}"></div>
  <div><label>رابط تضمين الخريطة iframe</label><input name="contact_map_embed_url" value="{{$settings['contact_map_embed_url']??''}}"></div>
</div>
<div class="grid">
  <div><label>زمن الرد المتوقع</label><input name="contact_response_time" value="{{$settings['contact_response_time']??''}}"></div>
  <div><label>ملاحظة الدعم في صفحة التواصل</label><input name="contact_support_note" value="{{$settings['contact_support_note']??''}}"></div>
</div>
<div class="grid">
  <div><label>Facebook</label><input name="social_facebook" value="{{$settings['social_facebook']??''}}"></div>
  <div><label>X</label><input name="social_x" value="{{$settings['social_x']??''}}"></div>
  <div><label>YouTube</label><input name="social_youtube" value="{{$settings['social_youtube']??''}}"></div>
  <div><label>Instagram</label><input name="social_instagram" value="{{$settings['social_instagram']??''}}"></div>
  <div><label>LinkedIn</label><input name="social_linkedin" value="{{$settings['social_linkedin']??''}}"></div>
</div><button class="btn">حفظ التعديلات</button></form></section>@endsection
