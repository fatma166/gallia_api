@extends('admin.layouts.app')
@section('title','رسائل التواصل')
@section('content')
<section class="grid" style="margin-bottom:16px">
  <div class="metric">كل الرسائل <b>{{ $counts['all'] ?? $items->total() }}</b></div>
  <div class="metric">رسائل جديدة <b>{{ $counts['new'] ?? 0 }}</b></div>
  <div class="metric">تمت قراءتها <b>{{ $counts['read'] ?? 0 }}</b></div>
  <div class="metric">تم الرد <b>{{ $counts['replied'] ?? 0 }}</b></div>
</section>
<section class="panel">
  <h2 style="margin-top:0">صندوق رسائل تواصل معنا</h2>
  <p>أي رسالة يتم إرسالها من صفحة تواصل معنا في الموقع تظهر هنا مباشرة ويمكن متابعة حالتها.</p>
  <table>
    <thead>
      <tr>
        <th>المرسل</th>
        <th>بيانات التواصل</th>
        <th>الموضوع والرسالة</th>
        <th>الحالة</th>
        <th>التاريخ</th>
        <th>إجراء</th>
      </tr>
    </thead>
    <tbody>
      @forelse($items as $item)
        <tr>
          <td><strong>{{ $item->name }}</strong></td>
          <td>
            <a href="mailto:{{ $item->email }}">{{ $item->email }}</a><br>
            @if($item->phone)<a href="tel:{{ $item->phone }}">{{ $item->phone }}</a>@endif
          </td>
          <td style="max-width:420px">
            <strong>{{ $item->subject }}</strong>
            <p style="white-space:pre-wrap;margin:8px 0 0;color:#475467">{{ $item->message }}</p>
            @if(isset($item->admin_notes) && $item->admin_notes)
              <small><b>ملاحظة الإدارة:</b> {{ $item->admin_notes }}</small>
            @endif
          </td>
          <td><span class="badge status-{{ $item->status }}">{{ ['new'=>'جديدة','read'=>'مقروءة','replied'=>'تم الرد','closed'=>'مغلقة'][$item->status] ?? $item->status }}</span></td>
          <td>{{ \Illuminate\Support\Carbon::parse($item->created_at)->format('Y-m-d H:i') }}</td>
          <td style="min-width:220px">
            <form method="post" action="{{ route('admin.messages.update', $item->id) }}">
              @csrf @method('PUT')
              <select name="status">
                <option value="new" @selected($item->status === 'new')>جديدة</option>
                <option value="read" @selected($item->status === 'read')>مقروءة</option>
                <option value="replied" @selected($item->status === 'replied')>تم الرد</option>
                <option value="closed" @selected($item->status === 'closed')>مغلقة</option>
              </select>
              <textarea name="admin_notes" rows="2" placeholder="ملاحظة داخلية">{{ $item->admin_notes ?? '' }}</textarea>
              <button class="btn">حفظ</button>
            </form>
            <form method="post" action="{{ route('admin.messages.destroy', $item->id) }}" onsubmit="return confirm('هل تريد حذف هذه الرسالة؟')" style="margin-top:6px">
              @csrf @method('DELETE')
              <button class="btn danger" type="submit">حذف</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center">لا توجد رسائل حتى الآن</td></tr>
      @endforelse
    </tbody>
  </table>
  {{ $items->links() }}
</section>
@endsection
