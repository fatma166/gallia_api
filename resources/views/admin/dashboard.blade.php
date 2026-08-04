@extends('admin.layouts.app')

@section('title','نظرة عامة')

@section('content')
  <div class="grid">
    @foreach($metrics as $metric)
      <a class="metric" href="{{!empty($metric['route']) ? route($metric['route']) : '#'}}" style="text-decoration:none">
        <small>{{$metric['label']}}</small>
        <b>{{number_format($metric['value'])}}</b>
        <em>{{$metric['accent']}}</em>
      </a>
    @endforeach
  </div>

  <section class="panel" style="margin-top:22px">
    <h2 style="margin-top:0">إجراءات سريعة</h2>
    <div class="quick-actions">
      <a class="btn" href="{{route('admin.services.create')}}">+ إضافة خدمة</a>
      <a class="btn" href="{{route('admin.news.create')}}">+ إضافة خبر</a>
      <a class="btn" href="{{route('admin.events.create')}}">+ إضافة فعالية</a>
      <a class="btn" href="{{route('admin.initiatives.create')}}">+ إضافة مبادرة</a>
      <a class="btn secondary" href="{{route('admin.settings.edit')}}">تعديل الهوية والصور</a>
      <a class="btn secondary" href="{{route('admin.statistics.index')}}">إدارة أرقام الموقع</a>
    </div>
  </section>

  <div class="grid" style="margin-top:22px;grid-template-columns:repeat(auto-fit,minmax(310px,1fr))">
    <section class="panel">
      <h2 style="margin-top:0">أحدث رسائل التواصل</h2>
      <table>
        <tr><th>الاسم</th><th>العنوان</th><th>التاريخ</th></tr>
        @forelse($recentMessages as $message)
          <tr>
            <td>{{$message->name ?? 'زائر'}}</td>
            <td>{{$message->subject ?? ($message->message ?? 'رسالة تواصل')}}</td>
            <td>{{isset($message->created_at) ? \Illuminate\Support\Carbon::parse($message->created_at)->format('Y-m-d') : '-'}}</td>
          </tr>
        @empty
          <tr><td colspan="3">لا توجد رسائل جديدة</td></tr>
        @endforelse
      </table>
    </section>

    <section class="panel">
      <h2 style="margin-top:0">أحدث الأخبار</h2>
      <table>
        <tr><th>العنوان</th><th>الحالة</th><th>التاريخ</th></tr>
        @forelse($recentNews as $item)
          <tr>
            <td>{{$item->title ?? '-'}}</td>
            <td>{{isset($item->is_published) && $item->is_published ? 'منشور' : 'مسودة'}}</td>
            <td>{{isset($item->created_at) ? \Illuminate\Support\Carbon::parse($item->created_at)->format('Y-m-d') : '-'}}</td>
          </tr>
        @empty
          <tr><td colspan="3">لا توجد أخبار بعد</td></tr>
        @endforelse
      </table>
    </section>

    <section class="panel">
      <h2 style="margin-top:0">أقرب الفعاليات</h2>
      <table>
        <tr><th>العنوان</th><th>الموقع</th><th>التاريخ</th></tr>
        @forelse($recentEvents as $item)
          <tr>
            <td>{{$item->title ?? '-'}}</td>
            <td>{{$item->location ?? '-'}}</td>
            <td>{{$item->event_date ?? ($item->created_at ?? '-')}}</td>
          </tr>
        @empty
          <tr><td colspan="3">لا توجد فعاليات بعد</td></tr>
        @endforelse
      </table>
    </section>
  </div>
@endsection
