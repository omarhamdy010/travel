@extends('layouts.app')
@section('title', $hotel->name)

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('hotels.manage.index') }}" class="back-btn">
                    <i class="bi bi-arrow-right"></i>
                </a>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        @if($hotel->chain)
                            <span class="chain-badge-hero">{{ $hotel->chain->name }}</span>
                        @endif
                        @if($hotel->stars)
                            <span class="stars-hero">
                                @for($i=0;$i<$hotel->stars;$i++)<i class="bi bi-star-fill"></i>@endfor
                            </span>
                        @endif
                    </div>
                    <h2 style="font-size:1.7rem;font-weight:900;margin:0;">{{ $hotel->name }}</h2>
                    <div class="sub"><i class="bi bi-geo-alt-fill me-1"></i>{{ $hotel->destination->name }}</div>
                </div>
            </div>
            <a href="{{ route('hotels.manage.edit', $hotel) }}" class="btn-edit-hero">
                <i class="bi bi-pencil me-1"></i> تعديل
            </a>
        </div>
    </div>
</div>

<div class="container py-4">

@if(session('success'))
    <div class="flash-success mb-4">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
@endif

<div class="row g-4">

    {{-- Left Column: Info, Supplements, Children --}}
    <div class="col-md-4">

        {{-- Hotel Info --}}
        <div class="info-card mb-4">
            <div class="info-card-header"><i class="bi bi-info-circle me-2"></i>معلومات الفندق</div>
            <div class="info-card-body">
                <div class="info-row">
                    <span class="info-label">الوجهة</span>
                    <span class="info-value">{{ $hotel->destination->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">المنطقة</span>
                    <span class="info-value">{{ $hotel->area ?? '—' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">الوجبات</span>
                    <span class="info-value">
                        @if($hotel->meal_plan)
                            <span class="meal-tag">{{ $hotel->meal_plan }}</span>
                        @else —
                        @endif
                    </span>
                </div>
                @if($hotel->notes)
                <div class="info-row" style="border:none">
                    <span class="info-label">ملاحظات</span>
                    <span class="info-value text-muted small">{{ $hotel->notes }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Children Policies --}}
        @if($hotel->childrenPolicies->isNotEmpty())
        <div class="info-card mb-4">
            <div class="info-card-header"><i class="bi bi-people me-2"></i>سياسة الأطفال</div>
            <div class="info-card-body p-3">
                @foreach($hotel->childrenPolicies as $p)
                <div class="child-row">
                    <i class="bi bi-person-fill text-info me-2"></i>
                    <strong>الطفل {{ $p->child_number }}</strong>
                    @if($p->age_limit)<span class="text-muted small"> (حتى {{ $p->age_limit }} سنة)</span>@endif:
                    @if($p->policy_type === 'free')
                        <span class="badge-green">مجاني</span>
                    @elseif($p->policy_type === 'percentage')
                        <span class="text-muted small">{{ $p->value }}% من سعر البالغ</span>
                    @else
                        <span class="text-muted small">{{ number_format($p->value) }} ج/ليلة</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Supplements --}}
        <div class="info-card">
            <div class="info-card-header"><i class="bi bi-plus-circle me-2"></i>الإضافات</div>
            <div class="info-card-body p-3">
                @foreach($hotel->roomSupplements as $s)
                <div class="supp-row">
                    <span class="supp-name">{{ $s->name }}</span>
                    <div class="d-flex align-items-center gap-2">
                        <span class="supp-price">+{{ number_format($s->price_per_night) }} ج</span>
                        <form method="POST" action="{{ route('hotels.manage.supplements.destroy', $s) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="del-btn" title="حذف"><i class="bi bi-x"></i></button>
                        </form>
                    </div>
                </div>
                @endforeach

                <form method="POST" action="{{ route('hotels.manage.supplements.store', $hotel) }}" class="mt-3">
                    @csrf
                    <div class="d-flex gap-2">
                        <input type="text" name="name" class="mini-input flex-fill" placeholder="اسم الإضافة" required>
                        <input type="number" name="price_per_night" class="mini-input" style="width:90px" placeholder="السعر" min="0" required>
                        <button class="add-btn"><i class="bi bi-plus"></i></button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    {{-- Right Column: Pricing Periods --}}
    <div class="col-md-8">
        <div class="info-card">
            <div class="info-card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-range me-2"></i>فترات الأسعار</span>
                <span class="periods-count">{{ $hotel->pricingPeriods->count() }} فترة</span>
            </div>
            <div class="table-responsive">
                <table class="periods-table">
                    <thead>
                        <tr>
                            <th>الفترة</th>
                            <th>من</th>
                            <th>إلى</th>
                            <th>SGL</th>
                            <th>DBL</th>
                            <th>TPL</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hotel->pricingPeriods->sortBy('from_date') as $p)
                        <tr>
                            <td class="period-name">{{ $p->period_name }}</td>
                            <td>{{ $p->from_date->format('d/m/Y') }}</td>
                            <td>{{ $p->to_date->format('d/m/Y') }}</td>
                            <td>{{ number_format($p->sgl_price) }}</td>
                            <td><strong>{{ number_format($p->dbl_price) }}</strong></td>
                            <td>{{ number_format($p->tpl_price) }}</td>
                            <td>
                                <div class="d-flex gap-1 justify-content-end">
                                    <button class="tbl-btn edit"
                                        onclick="editPeriod({{ $p->id }}, '{{ $p->from_date->format('Y-m-d') }}', '{{ $p->to_date->format('Y-m-d') }}', {{ $p->sgl_price }}, {{ $p->dbl_price }}, {{ $p->tpl_price }})">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" action="{{ route('hotels.manage.periods.destroy', $p) }}" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="tbl-btn del" onclick="return confirm('حذف الفترة؟')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Add Period --}}
            <div class="add-period-footer">
                <div class="add-period-label"><i class="bi bi-plus-circle me-1"></i> إضافة فترة جديدة</div>
                <form method="POST" action="{{ route('hotels.manage.periods.store', $hotel) }}" class="row g-2 mt-1" id="addPeriodForm">
                    @csrf
                    <div class="col-md-2">
                        <input type="text" name="period_name" class="form-control form-control-sm" placeholder="اسم الفترة">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="from_date" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="to_date" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-1">
                        <input type="number" name="sgl_price" class="form-control form-control-sm" placeholder="SGL" min="0" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="dbl_price" class="form-control form-control-sm" placeholder="DBL" min="0" required>
                    </div>
                    <div class="col-md-1">
                        <input type="number" name="tpl_price" class="form-control form-control-sm" placeholder="TPL" min="0" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success btn-sm w-100">
                            <i class="bi bi-plus"></i> إضافة
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
</div>

{{-- Edit Period Modal --}}
<div class="modal fade" id="editPeriodModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:14px;overflow:hidden;">
            <div class="modal-header" style="background:var(--navy);color:#fff;border:none;">
                <h5 class="modal-title">تعديل الفترة</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editPeriodForm">
                @csrf @method('PUT')
                <div class="modal-body row g-3 p-4">
                    <div class="col-6">
                        <label class="form-label fw-bold small">من</label>
                        <input type="date" name="from_date" class="form-control" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">إلى</label>
                        <input type="date" name="to_date" class="form-control" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label fw-bold small">SGL</label>
                        <input type="number" name="sgl_price" class="form-control" min="0" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label fw-bold small">DBL</label>
                        <input type="number" name="dbl_price" class="form-control" min="0" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label fw-bold small">TPL</label>
                        <input type="number" name="tpl_price" class="form-control" min="0" required>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border);">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-warning fw-bold">حفظ التعديلات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.back-btn {
    width: 38px; height: 38px;
    border-radius: 50%;
    background: rgba(255,255,255,.12);
    color: #fff;
    display: inline-flex; align-items: center; justify-content: center;
    text-decoration: none;
    font-size: 1.1rem;
    transition: background .2s;
}
.back-btn:hover { background: rgba(255,255,255,.25); color: #fff; }

.chain-badge-hero {
    background: rgba(59,130,246,.25);
    color: #93c5fd;
    padding: 3px 12px;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 700;
}
.stars-hero { color: var(--gold); font-size: .85rem; letter-spacing: -1px; }
.btn-edit-hero {
    background: var(--gold);
    color: #000;
    border: none;
    padding: 9px 20px;
    border-radius: 8px;
    font-weight: 700;
    font-size: .88rem;
    text-decoration: none;
    transition: all .2s;
    display: inline-flex; align-items: center;
}
.btn-edit-hero:hover { background: #d97706; color: #fff; }

.flash-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #6ee7b7;
    padding: 13px 18px;
    border-radius: 10px;
    font-weight: 600;
}

/* Info Card */
.info-card {
    background: var(--card-bg);
    border-radius: 14px;
    border: 1px solid var(--border);
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,.04);
}
.info-card-header {
    background: var(--navy);
    color: rgba(255,255,255,.85);
    padding: 12px 18px;
    font-weight: 700;
    font-size: .85rem;
    display: flex; align-items: center; justify-content: space-between;
}
.info-card-body {}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 11px 18px;
    border-bottom: 1px solid #f1f5f9;
}
.info-label { color: var(--muted); font-size: .82rem; }
.info-value { font-weight: 600; font-size: .9rem; }

.meal-tag {
    background: #f0fdf4;
    color: var(--success);
    border: 1px solid #bbf7d0;
    padding: 2px 9px;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 700;
}

.child-row {
    padding: 7px 0;
    border-bottom: 1px solid #f1f5f9;
    font-size: .88rem;
}
.child-row:last-child { border-bottom: none; }
.badge-green {
    background: #d1fae5;
    color: #065f46;
    padding: 1px 8px;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 700;
}

/* Supplements */
.supp-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #f1f5f9;
    font-size: .88rem;
}
.supp-row:last-of-type { border-bottom: none; }
.supp-name { font-weight: 600; }
.supp-price {
    background: #f8fafc;
    color: var(--muted);
    padding: 2px 8px;
    border-radius: 6px;
    font-size: .8rem;
    font-weight: 700;
}
.del-btn {
    width: 26px; height: 26px;
    border-radius: 6px;
    background: #fff1f2;
    color: #e11d48;
    border: 1px solid #fecdd3;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: .8rem;
    cursor: pointer;
    transition: all .2s;
}
.del-btn:hover { background: #e11d48; color: #fff; }
.mini-input {
    padding: 7px 10px;
    border: 1.5px solid var(--border);
    border-radius: 7px;
    font-size: .85rem;
    font-family: 'Cairo', sans-serif;
    outline: none;
}
.mini-input:focus { border-color: var(--accent); }
.add-btn {
    width: 36px; height: 36px;
    background: var(--success);
    color: #fff;
    border: none;
    border-radius: 7px;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 1rem;
    cursor: pointer;
    transition: background .2s;
    flex-shrink: 0;
}
.add-btn:hover { background: #059669; }

/* Periods Table */
.periods-count {
    background: rgba(255,255,255,.1);
    color: rgba(255,255,255,.6);
    padding: 2px 10px;
    border-radius: 20px;
    font-size: .75rem;
}
.periods-table {
    width: 100%;
    border-collapse: collapse;
    font-size: .88rem;
}
.periods-table thead th {
    background: #f8fafc;
    color: var(--muted);
    padding: 10px 14px;
    font-weight: 700;
    font-size: .78rem;
    border-bottom: 2px solid var(--border);
    white-space: nowrap;
}
.periods-table tbody tr {
    border-bottom: 1px solid #f1f5f9;
    transition: background .15s;
}
.periods-table tbody tr:last-child { border-bottom: none; }
.periods-table tbody tr:hover { background: #f8fafc; }
.periods-table td { padding: 10px 14px; vertical-align: middle; }
.period-name { color: var(--muted); font-size: .8rem; }

.tbl-btn {
    display: inline-flex; align-items: center; justify-content: center;
    width: 28px; height: 28px;
    border-radius: 6px;
    font-size: .8rem;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all .2s;
}
.tbl-btn.edit { background: #fefce8; color: #b45309; border: 1px solid #fde68a; }
.tbl-btn.edit:hover { background: #d97706; color: #fff; }
.tbl-btn.del { background: #fff1f2; color: #e11d48; border: 1px solid #fecdd3; }
.tbl-btn.del:hover { background: #e11d48; color: #fff; }

.add-period-footer {
    padding: 16px 16px 20px;
    border-top: 2px solid var(--border);
    background: #f8fafc;
}
.add-period-label {
    font-weight: 700;
    font-size: .82rem;
    color: var(--muted);
    margin-bottom: 8px;
}
</style>

@push('scripts')
<script>
function editPeriod(id, from, to, sgl, dbl, tpl) {
    const form = document.getElementById('editPeriodForm');
    form.action = `/hotels/manage/periods/${id}`;
    form.querySelector('[name=from_date]').value = from;
    form.querySelector('[name=to_date]').value = to;
    form.querySelector('[name=sgl_price]').value = sgl;
    form.querySelector('[name=dbl_price]').value = dbl;
    form.querySelector('[name=tpl_price]').value = tpl;
    new bootstrap.Modal(document.getElementById('editPeriodModal')).show();
}
</script>
@endpush
@endsection
