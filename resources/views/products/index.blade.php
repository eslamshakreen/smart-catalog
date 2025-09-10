<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>المنتجات</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; padding: 24px; background:#fafafa; }
    .card { background:#fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 1px 2px rgba(0,0,0,0.04); }
    .row { margin-bottom: 8px; }
    button { padding: 10px 14px; border-radius: 8px; cursor: pointer; border: 0; background:#0ea5e9; color:#fff; }
    .ok { color: #0a7a3d; margin-bottom: 8px; }
    .err { color: #b00020; margin-bottom: 8px; }
  </style>
</head>
<body>

  <h1>قائمة المنتجات</h1>

  @if(session('ok'))   <div class="ok">{{ session('ok') }}</div> @endif
  @if(session('error'))<div class="err">{{ session('error') }}</div> @endif

  <div class="row"><a href="/">الصفحة الرئيسية</a></div>

  @foreach($products as $p)
    <div class="card">
      <div class="row"><strong>الاسم:</strong> {{ $p->name }}</div>
      <div class="row"><strong>الوصف:</strong> {{ $p->description ?? 'لم يتم التوليد بعد' }}</div>

      <form method="post" action="{{ route('products.generate', $p->id) }}">
        @csrf
        <button type="submit">توليد وصف تلقائي</button>
      </form>
    </div>
  @endforeach

</body>
</html>
