@extends('layouts.app')
@section('title', 'عروض الأسعار')

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center">
            <div>
                <h2><i class="bi bi-collection me-2"></i>عروض الأسعار</h2>
                <div class="sub">جميع العروض المحفوظة</div>
            </div>
            <a href="{{ route('quotes.create') }}" class="btn btn-accent">
                <i class="bi bi-plus-lg me-1"></i> عرض جديد
            </a>
        </div>
    </div>
</div>

<div class="container py-4">

@if(session('success'))
    <div class="alert-modern alert-success-modern mb-4">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
@endif

@if($quotes->isEmpty())
    <div class="empty-state">
        <i class="bi bi-inbox"></i>
        <h5>لا توجد عروض أسعار بعد</h5>
        <p class="text-muted">ابدأ بإنشاء أول عرض سعر لعميلك</p>
        <a href="{{ route('quotes.create') }}" class="btn btn-accent mt-2">
            <i class="bi bi-plus-lg me-1"></i> إنشاء عرض
        </a>
    </div>
@else

<div class="modern-card">
    <div class="table-responsive">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>العميل</th>
                    <th>الفندق</th>
                    <th>الوجهة</th>
                    <th>تاريخ الوصول</th>
                    <th>الليالي</th>
                    <th>الإجمالي</th>
                    <th>تاريخ الإنشاء</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($quotes as $q)
                <tr>
                    <td class="text-muted small">#{{ $q->id }}</td>
                    <td>
                        <span class="fw-bold">{{ $q->client_name ?? '—' }}</span>
                    </td>
                    <td>{{ $q->hotel->name }}</td>
                    <td>
                        <span class="dest-tag">{{ $q->hotel->destination->name }}</span>
                    </td>
                    <td>{{ $q->check_in->format('d/m/Y') }}</td>
                    <td>
                        <span class="nights-badge">{{ $q->nights }} ليلة</span>
                    </td>
                    <td>
                        <span class="price-total">{{ number_format($q->grand_total) }} <small>ج.م</small></span>
                    </td>
                    <td class="text-muted small">{{ $q->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('quotes.show', $q) }}" class="action-btn view-btn" title="عرض">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('quotes.pdf', $q) }}" class="action-btn pdf-btn" title="تحميل PDF" target="_blank">
                                <i class="bi bi-file-pdf"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $quotes->links() }}
</div>

@endif
</div>

<style>
.btn-accent {
    background: var(--accent);
    color: #fff;
    border: none;
    padding: 9px 20px;
    border-radius: 8px;
    font-weight: 700;
    font-size: .9rem;
    transition: all .2s;
}
.btn-accent:hover { background: #2563eb; color: #fff; transform: translateY(-1px); }

.alert-modern {
    padding: 14px 18px;
    border-radius: 10px;
    font-weight: 600;
    font-size: .9rem;
}
.alert-success-modern {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #6ee7b7;
}

.empty-state {
    text-align: center;
    padding: 80px 20px;
    color: var(--muted);
}
.empty-state i {
    font-size: 4rem;
    opacity: .3;
    display: block;
    margin-bottom: 16px;
}
.empty-state h5 { color: var(--text); font-weight: 700; }

.modern-card {
    background: var(--card-bg);
    border-radius: 14px;
    border: 1px solid var(--border);
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,.05);
}

.modern-table {
    width: 100%;
    border-collapse: collapse;
    font-size: .9rem;
}
.modern-table thead th {
    background: var(--navy);
    color: rgba(255,255,255,.8);
    padding: 13px 16px;
    font-weight: 600;
    font-size: .82rem;
    letter-spacing: .3px;
    border: none;
    white-space: nowrap;
}
.modern-table tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .15s;
}
.modern-table tbody tr:last-child { border-bottom: none; }
.modern-table tbody tr:hover { background: #f8fafc; }
.modern-table td {
    padding: 13px 16px;
    vertical-align: middle;
}

.dest-tag {
    background: #eff6ff;
    color: var(--accent);
    border: 1px solid #bfdbfe;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: .78rem;
    font-weight: 700;
}

.nights-badge {
    background: #f0fdf4;
    color: var(--success);
    border: 1px solid #bbf7d0;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: .78rem;
    font-weight: 700;
}

.price-total {
    color: var(--success);
    font-weight: 900;
    font-size: 1rem;
}
.price-total small { font-size: .7rem; opacity: .7; }

.action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px; height: 32px;
    border-radius: 7px;
    font-size: .85rem;
    transition: all .2s;
    text-decoration: none;
}
.view-btn {
    background: #eff6ff;
    color: var(--accent);
    border: 1px solid #bfdbfe;
}
.view-btn:hover { background: var(--accent); color: #fff; }
.pdf-btn {
    background: #fff1f2;
    color: #e11d48;
    border: 1px solid #fecdd3;
}
.pdf-btn:hover { background: #e11d48; color: #fff; }
</style>
@endsection
