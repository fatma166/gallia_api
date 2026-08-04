@extends('admin.layouts.app')
@section('title','تسجيلات الفعاليات')
@section('content')
<section class="panel">
  <form method="get" class="grid" style="align-items:end">
    <div>
      <label>الفعالية</label>
      <select name="event_id">
        <option value="">كل الفعاليات</option>
        @foreach($events as $event)
          <option value="{{$event->id}}" @selected(request('event_id') == $event->id)>{{$event->title}}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label>الحالة</label>
      <select name="status">
        <option value="">كل الحالات</option>
        @foreach($statuses as $key => $label)
          <option value="{{$key}}" @selected(request('status') === $key)>{{$label}}</option>
        @endforeach
      </select>
    </div>
    <div><button class="btn">تصفية</button></div>
  </form>
</section>

<section class="panel" style="margin-top:18px">
  <table>
    <tr>
      <th>الفعالية</th>
      <th>الاسم</th>
      <th>البريد</th>
      <th>الهاتف</th>
      <th>الدولة / المدينة</th>
      <th>الحالة</th>
      <th>ملاحظات وإجراء</th>
    </tr>
    @forelse($items as $item)
      <tr>
        <td>{{$item->event?->title ?: $item->event_title}}</td>
        <td>{{$item->name}}</td>
        <td>{{$item->email}}</td>
        <td>{{$item->phone ?: '-'}}</td>
        <td>{{trim(($item->country ?: '').' / '.($item->city ?: ''), ' /') ?: '-'}}</td>
        <td>{{$statuses[$item->status] ?? $item->status}}</td>
        <td style="min-width:260px">
          <form method="post" action="{{route('admin.event-registrations.update', $item->id)}}">
            @csrf @method('PUT')
            <select name="status">
              @foreach($statuses as $key => $label)
                <option value="{{$key}}" @selected($item->status === $key)>{{$label}}</option>
              @endforeach
            </select>
            <textarea name="notes" rows="2" placeholder="ملاحظات داخلية">{{old('notes', $item->notes)}}</textarea>
            <button class="btn">حفظ</button>
          </form>
          <form method="post" action="{{route('admin.event-registrations.destroy', $item->id)}}" style="margin-top:6px" onsubmit="return confirm('هل تريد حذف التسجيل؟')">
            @csrf @method('DELETE')
            <button>حذف</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="7">لا توجد تسجيلات حتى الآن</td></tr>
    @endforelse
  </table>
  {{$items->links()}}
</section>
@endsection
