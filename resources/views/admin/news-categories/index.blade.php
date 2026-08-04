@extends('admin.layouts.app')
@section('title','تصنيفات الأخبار')
@section('content')
<a class="btn" href="{{route('admin.news-categories.create')}}">+ إضافة تصنيف</a>
<section class="panel" style="margin-top:18px">
  <table>
    <tr><th>الاسم</th><th>الرابط</th><th>الأيقونة</th><th>الترتيب</th><th>الحالة</th><th>إجراء</th></tr>
    @foreach($items as $item)
      <tr>
        <td>{{$item->name}}</td>
        <td>{{$item->slug}}</td>
        <td>{{$item->icon ?: '◇'}}</td>
        <td>{{$item->sort_order}}</td>
        <td>{{$item->is_active ? 'مفعل' : 'مخفي'}}</td>
        <td>
          <a href="{{route('admin.news-categories.edit', $item->id)}}">تعديل</a>
          <form method="post" action="{{route('admin.news-categories.destroy', $item->id)}}" style="display:inline" onsubmit="return confirm('هل تريد حذف التصنيف؟')">
            @csrf @method('DELETE') <button>حذف</button>
          </form>
        </td>
      </tr>
    @endforeach
  </table>
  {{$items->links()}}
</section>
@endsection
