@extends('admin.layouts.app')
@section('title', 'اشتراكات النشرة البريدية')
@section('content')
<section class="panel">
  <table>
    <tr><th>البريد الإلكتروني</th><th>الحالة</th><th>تاريخ الاشتراك</th><th>إجراء</th></tr>
    @forelse($items as $item)
      <tr>
        <td>{{$item->email}}</td>
        <td>{{$item->status ?? ($item->is_published ? 'subscribed' : 'inactive')}}</td>
        <td>{{$item->subscribed_at ?? $item->created_at ?? '-'}}</td>
        <td>
          <form method="post" action="{{route('admin.subscriptions.destroy', $item->id)}}" style="display:inline">
            @csrf @method('DELETE')
            <button>حذف</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="4">لا توجد اشتراكات حتى الآن</td></tr>
    @endforelse
  </table>
  {{$items->links()}}
</section>
@endsection