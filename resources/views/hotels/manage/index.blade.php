@extends('layouts.app')
@section('title', 'إدارة الفنادق')

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2><i class="bi bi-building-gear me-2"></i>إدارة الفنادق</h2>
                <div class="sub">إدارة بيانات الفنادق والأسعار</div>
            </div>
            <a href="{{ route('hotels.manage.settings') }}" class="btn btn-settings">
                <i class="bi bi-gear me-1"></i> إعدادات AI
            </a>
        </div>
    </div>
</div>

<div class="container py-4">

{{-- Flash Messages --}}
@if(session('success'))
    <div class="flash-msg flash-success mb-4">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="flash-msg flash-error mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
    </div>
@endif

{{-- Import Panel --}}
<div class="import-panel mb-5">
    <div class="import-panel-header">
        <i class="bi bi-cloud-arrow-down me-2"></i>استيراد من Google Sheets
    </div>
    <div class="import-panel-body">
        <form method="POST" action="{{ route('hotels.manage.import-link') }}">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label-modern">رابط Google Sheet Tab</label>
                    <input type="url" name="sheet_url" class="form-control-modern"
                           placeholder="https://docs.google.com/spreadsheets/d/..." required>
                </div>
                <div class="col-md-4">
                    <label class="form-label-modern">اسم الوجهة</label>
                    <input type="text" name="destination" class="form-control-modern"
                           placeholder="مثال: شرم الشيخ" list="destList" required>
                    <datalist id="destList">
                        @foreach($destinations as $d)
                            <option value="{{ $d->name }}">
                        @endforeach
                    </datalist>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-import w-100">
                        <i class="bi bi-download me-1"></i> استيراد
                    </button>
                </div>
            </div>
        </form>

        @if(session('import_details'))
        <div class="import-results mt-4">
            <div class="import-results-title">
                <i class="bi bi-robot me-2"></i>نتائج الاستيراد بالـ AI
            </div>
            @foreach(session('import_details') as $change)
            <div class="import-row">
                <span class="import-badge import-{{ $change['action'] }}">
                    {{ $change['action'] === 'update' ? 'تحديث' : 'إنشاء' }}
                </span>
                <strong>{{ $change['hotel'] }}</strong>
                @if(isset($change['matched_to']) && $change['matched_to'] !== $change['hotel'])
                    <span class="text-muted mx-1">→ مطابق لـ</span>
                    <em>{{ $change['matched_to'] }}</em>
                @endif
                <span class="conf-badge">{{ round($change['confidence'] * 100) }}% ثقة</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

{{-- Destinations & Hotels --}}
@forelse($destinations as $destination)
<div class="dest-section mb-4">
    <div class="dest-header">
        <div class="d-flex align-items-center gap-3">
            <span class="dest-icon"><i class="bi bi-geo-alt-fill"></i></span>
            <span class="dest-name">{{ $destination->name }}</span>
            <span class="hotel-count">{{ $destination->hotels->count() }} فندق</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="manage-table">
            <thead>
                <tr>
                    <th>الفندق</th>
                    <th>السلسلة</th>
                    <th>النجوم</th>
                    <th>الوجبات</th>
                    <th>فترات الأسعار</th>
                    <th>ملاحظات</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($destination->hotels as $hotel)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($hotel->image_url)
                                <img src="{{ $hotel->image_url }}" class="hotel-thumb" alt="">
                            @endif
                            <span class="fw-bold">{{ $hotel->name }}</span>
                        </div>
                    </td>
                    <td>
                        @if($hotel->chain)
                            <span class="chain-tag">{{ $hotel->chain->name }}</span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @if($hotel->stars)
                            <span class="stars-row">
                                @for($i=0;$i<$hotel->stars;$i++)<i class="bi bi-star-fill"></i>@endfor
                            </span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @if($hotel->meal_plan)
                            <span class="meal-badge">{{ $hotel->meal_plan }}</span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="periods-badge">{{ $hotel->pricing_periods_count }} فترة</span>
                    </td>
                    <td class="text-muted small">{{ Str::limit($hotel->notes, 40) }}</td>
                    <td>
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('hotels.manage.show', $hotel) }}" class="tbl-btn view" title="عرض">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('hotels.manage.edit', $hotel) }}" class="tbl-btn edit" title="تعديل">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@empty
    <div class="empty-state">
        <i class="bi bi-building-x"></i>
        <h5>لا توجد بيانات فنادق</h5>
        <p class="text-muted">استورد ملف Excel أو أضف فندقاً يدوياً للبدء</p>
    </div>
@endforelse

</div>

<style>
.btn-settings {
    background: rgba(255,255,255,.1);
    color: rgba(255,255,255,.85);
    border: 1px solid rgba(255,255,255,.2);
    padding: 8px 16px;
    border-radius: 8px;
    font-size: .85rem;
    font-weight: 600;
    text-decoration: none;
    transition: all .2s;
    display: inline-flex; align-items: center;
}
.btn-settings:hover { background: rgba(255,255,255,.2); color: #fff; }

.flash-msg {
    padding: 13px 18px;
    border-radius: 10px;
    font-weight: 600;
    font-size: .9rem;
}
.flash-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
.flash-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

/* Import Panel */
.import-panel {
    background: var(--card-bg);
    border-radius: 14px;
    border: 1px solid var(--border);
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,.04);
}
.import-panel-header {
    background: linear-gradient(90deg, #0369a1, #0891b2);
    color: #fff;
    padding: 13px 20px;
    font-weight: 700;
    font-size: .9rem;
}
.import-panel-body { padding: 20px 24px; }

.form-label-modern {
    display: block;
    font-weight: 700;
    font-size: .85rem;
    color: var(--text);
    margin-bottom: 6px;
}
.form-control-modern {
    width: 100%;
    padding: 10px 14px;
    border: 1.5px solid var(--border);
    border-radius: 8px;
    font-size: .9rem;
    font-family: 'Cairo', sans-serif;
    transition: border-color .2s;
    outline: none;
}
.form-control-modern:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(59,130,246,.1); }

.btn-import {
    background: #0369a1;
    color: #fff;
    border: none;
    padding: 10px 16px;
    border-radius: 8px;
    font-weight: 700;
    font-size: .88rem;
    transition: all .2s;
    display: inline-flex; align-items: center; justify-content: center;
    gap: 6px;
}
.btn-import:hover { background: #0284c7; color: #fff; }

.import-results { border-top: 1px solid var(--border); padding-top: 16px; }
.import-results-title {
    font-weight: 700;
    font-size: .85rem;
    color: var(--muted);
    margin-bottom: 10px;
}
.import-row {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 7px 0;
    border-bottom: 1px solid #f1f5f9;
    font-size: .88rem;
}
.import-badge {
    padding: 2px 10px;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 700;
    white-space: nowrap;
}
.import-update { background: #fef3c7; color: #92400e; }
.import-create { background: #d1fae5; color: #065f46; }
.conf-badge {
    margin-right: auto;
    background: #f1f5f9;
    color: var(--muted);
    padding: 2px 8px;
    border-radius: 10px;
    font-size: .75rem;
}

/* Destination Section */
.dest-section {
    background: var(--card-bg);
    border-radius: 14px;
    border: 1px solid var(--border);
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,.04);
}
.dest-header {
    background: var(--navy2);
    padding: 13px 20px;
    display: flex; align-items: center;
}
.dest-icon {
    width: 32px; height: 32px;
    background: rgba(59,130,246,.2);
    color: var(--accent);
    border-radius: 8px;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 1rem;
}
.dest-name {
    color: #fff;
    font-weight: 700;
    font-size: 1rem;
}
.hotel-count {
    background: rgba(255,255,255,.1);
    color: rgba(255,255,255,.6);
    padding: 2px 10px;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 600;
}

.manage-table {
    width: 100%;
    border-collapse: collapse;
    font-size: .88rem;
}
.manage-table thead th {
    background: #f8fafc;
    color: var(--muted);
    padding: 10px 16px;
    font-weight: 700;
    font-size: .78rem;
    letter-spacing: .3px;
    border-bottom: 2px solid var(--border);
    white-space: nowrap;
}
.manage-table tbody tr {
    border-bottom: 1px solid #f1f5f9;
    transition: background .15s;
}
.manage-table tbody tr:last-child { border-bottom: none; }
.manage-table tbody tr:hover { background: #f8fafc; }
.manage-table td { padding: 11px 16px; vertical-align: middle; }

.hotel-thumb {
    width: 36px; height: 28px;
    border-radius: 5px;
    object-fit: cover;
    flex-shrink: 0;
}
.chain-tag {
    background: #f0f9ff;
    color: #0369a1;
    border: 1px solid #bae6fd;
    padding: 2px 9px;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 700;
}
.stars-row { color: var(--gold); font-size: .8rem; letter-spacing: -1px; }
.meal-badge {
    background: #f0fdf4;
    color: var(--success);
    border: 1px solid #bbf7d0;
    padding: 2px 9px;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 700;
}
.periods-badge {
    background: #eff6ff;
    color: var(--accent);
    border: 1px solid #bfdbfe;
    padding: 2px 9px;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 700;
}

.tbl-btn {
    display: inline-flex; align-items: center; justify-content: center;
    width: 30px; height: 30px;
    border-radius: 7px;
    font-size: .82rem;
    text-decoration: none;
    transition: all .2s;
}
.tbl-btn.view { background: #eff6ff; color: var(--accent); border: 1px solid #bfdbfe; }
.tbl-btn.view:hover { background: var(--accent); color: #fff; }
.tbl-btn.edit { background: #fefce8; color: #b45309; border: 1px solid #fde68a; }
.tbl-btn.edit:hover { background: #d97706; color: #fff; }

.empty-state {
    text-align: center;
    padding: 80px 20px;
    color: var(--muted);
}
.empty-state i { font-size: 3.5rem; opacity: .3; display: block; margin-bottom: 12px; }
.empty-state h5 { color: var(--text); font-weight: 700; }
</style>
@endsection
