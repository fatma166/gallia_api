@extends('admin.layouts.app')
@section('title','باقات العضوية')
@section('content')
<a class="btn" href="{{route('admin.membership-plans.create')}}">+ إضافة باقة</a>
<section class="panel" style="margin-top:18px">
  <table>
    <tr><th>الاسم</th><th>السعر</th><th>الشكل</th><th>مميزة</th><th>الترتيب</th><th>الحالة</th><th>إجراء</th></tr>
    @foreach($items as $item)
      <tr>
        <td>{{$item->name}}</td>
        <td>{{$item->price}} {{$item->period}}</td>
        <td>{{$item->tone}}</td>
        <td>{{$item->is_featured ? 'نعم' : 'لا'}}</td>
        <td>{{$item->sort_order}}</td>
        <td>{{$item->is_active ? 'مفعلة' : 'مخفية'}}</td>
        <td>
          <a href="{{route('admin.membership-plans.edit', $item->id)}}">تعديل</a>
          <form method="post" action="{{route('admin.membership-plans.destroy', $item->id)}}" style="display:inline" onsubmit="return confirm('هل تريد حذف الباقة؟')">
            @csrf @method('DELETE') <button>حذف</button>
          </form>
        </td>
      </tr>
    @endforeach
  </table>
  {{$items->links()}}
</section>
@endsection
