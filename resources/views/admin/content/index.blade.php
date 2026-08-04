@extends('admin.layouts.app')
@section('title', $title)
@section('content')
  <a class="btn" href="{{route('admin.'.$resource.'.create')}}">+ إضافة {{$title}}</a>
  <section class="panel" style="margin-top:18px">
    <table>
      <tr>
        <th>الصورة</th>
        <th>العنوان</th>
        <th>الحالة</th>
        <th>إجراء</th>
      </tr>
      @foreach($items as $item)
        <tr>
          <td>
            @if($item->image)
              <img src="{{$item->image}}" style="width:74px;height:48px;object-fit:cover;border-radius:6px">
            @else
              -
            @endif
          </td>
          <td>{{$item->title}}</td>
          <td>{{$item->is_published ? 'منشور' : 'مسودة'}}</td>
          <td>
            <a href="{{route('admin.'.$resource.'.edit',$item->id)}}">تعديل</a>
            <form style="display:inline" method="post" action="{{route('admin.'.$resource.'.destroy',$item->id)}}">
              @csrf @method('DELETE')
              <button onclick="return confirm('هل تريد الحذف؟')">حذف</button>
            </form>
          </td>
        </tr>
      @endforeach
    </table>
    {{$items->links()}}
  </section>
@endsection
