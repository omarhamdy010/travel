@extends('layouts.app')
@section('title', 'عرض السعر #' . $quote->id)

@section('content')

{{-- Hero Header --}}
<div class="quote-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <a href="{{ route('quotes.index') }}" class="back-link">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <span class="quote-num">عرض #{{ $quote->id }}</span>
                    @if($quote->client_name)
                        <span class="client-chip">
                            <i class="bi bi-person-fill me-1"></i>{{ $quote->client_name }}
                        </span>
                    @endif
                </div>
                <h2 class="hero-title">{{ $quote->hotel->name }}</h2>
                <div class="hero-meta">
                    <span><i class="bi bi-geo-alt-fill me-1"></i>{{ $quote->hotel->destination->name }}</span>
                    <span class="sep">•</span>
                    <span><i class="bi bi-calendar3 me-1"></i>{{ $quote->check_in->format('d/m/Y') }}</span>
                    <span class="sep">•</span>
                    <span><i class="bi bi-moon-stars me-1"></i>{{ $quote->nights }} ليلة</span>
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <div class="hero-total">
                    <div class="total-label">الإجمالي النهائي</div>
                    <div class="total-amount">{{ number_format($quote->grand_total) }} <span>ج.م</span></div>
                    @if($quote->markup_percentage > 0)
                        <div class="total-sub">شامل {{ $quote->markup_percentage }}% عمولة</div>
                    @endif
                </div>
                <a href="{{ route('quotes.pdf', $quote) }}" class="btn btn-pdf mt-3" target="_blank">
                    <i class="bi bi-file-earmark-pdf-fill me-2"></i> تحميل PDF
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
<div class="row justify-content-center">
<div class="col-lg-9">

    {{-- Rooms Table --}}
    <div class="section-card mb-4">
        <div class="section-card-header">
            <i class="bi bi-door-open me-2"></i>تفاصيل الغرف
        </div>
        <div class="table-responsive">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>نوع الغرفة</th>
                        <th>العدد</th>
                        <th>سعر الليلة</th>
                        <th>الإضافات</th>
                        <th>الليالي</th>
                        <th>الإجمالي</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($quote->rooms as $room)
                    @php
                        $roomLabel = ['sgl'=>'فردي','dbl'=>'دبل','tpl'=>'ثلاثي'][$room->room_type];
                        $rowTotal = ($room->price_per_night + $room->supplement_per_night) * $room->quantity * $quote->nights;
                    @endphp
                    <tr>
                        <td>
                            <span class="room-type-badge room-{{ $room->room_type }}">{{ $roomLabel }}</span>
                        </td>
                        <td class="fw-bold">× {{ $room->quantity }}</td>
                        <td>{{ number_format($room->price_per_night) }} <small class="text-muted">ج.م</small></td>
                        <td>
                            @if($room->supplement && $room->supplement_per_night > 0)
                                <span class="supp-chip">
                                    {{ $room->supplement->name }}
                                    <strong>+{{ number_format($room->supplement_per_night) }}</strong>
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $quote->nights }}</td>
                        <td><span class="row-total">{{ number_format($rowTotal) }} ج.م</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Summary --}}
    <div class="section-card mb-4">
        <div class="section-card-header">
            <i class="bi bi-calculator me-2"></i>ملخص السعر
        </div>
        <div class="p-4">
            <div class="price-breakdown">
                <div class="price-row">
                    <span>الإجمالي الأساسي</span>
                    <span>{{ number_format($quote->base_total) }} ج.م</span>
                </div>
                @if($quote->markup_percentage > 0)
                @php
                    $markupLabel = match($quote->markup_type ?? 'percentage') {
                        'percentage'           => 'ربح الشركة (' . $quote->markup_percentage . '%)',
                        'fixed'                => 'ربح الشركة (مبلغ ثابت)',
                        'per_person_per_night' => 'ربح الشركة (' . number_format($quote->markup_percentage) . ' ج/فرد/ليلة)',
                        'per_room_per_night'   => 'ربح الشركة (' . number_format($quote->markup_percentage) . ' ج/غرفة/ليلة)',
                        default                => 'ربح الشركة',
                    };
                @endphp
                <div class="price-row markup">
                    <span>{{ $markupLabel }}</span>
                    <span>+ {{ number_format($quote->grand_total - $quote->base_total) }} ج.م</span>
                </div>
                @endif
                <div class="price-row final">
                    <span>الإجمالي النهائي</span>
                    <span>{{ number_format($quote->grand_total) }} ج.م</span>
                </div>
            </div>
        </div>
    </div>

    @if($quote->notes)
    <div class="section-card mb-4">
        <div class="section-card-header">
            <i class="bi bi-chat-text me-2"></i>ملاحظات
        </div>
        <div class="p-4 text-muted">{{ $quote->notes }}</div>
    </div>
    @endif

    {{-- Actions --}}
    <div class="d-flex flex-wrap gap-2 justify-content-between">
        <a href="{{ route('quotes.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-right me-1"></i> العروض المحفوظة
        </a>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('quotes.create') }}" class="btn btn-light border">
                <i class="bi bi-plus-lg me-1"></i> عرض جديد
            </a>
            <a href="{{ route('quotes.pdf', $quote) }}" class="btn btn-danger" target="_blank">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> PDF
            </a>
        </div>
    </div>

</div>
</div>
</div>

<style>
/* ── Hero ─────────────────────────── */
.quote-hero {
    background: linear-gradient(135deg, var(--navy) 0%, #1e3a5f 60%, #0e4f4f 100%);
    color: white;
    padding: 36px 0 32px;
}
.back-link {
    width: 36px; height: 36px;
    border-radius: 50%;
    background: rgba(255,255,255,.12);
    color: #fff;
    display: inline-flex; align-items: center; justify-content: center;
    text-decoration: none;
    font-size: 1.1rem;
    transition: background .2s;
}
.back-link:hover { background: rgba(255,255,255,.25); color: #fff; }
.quote-num {
    font-size: .8rem;
    font-weight: 700;
    background: rgba(255,255,255,.12);
    padding: 4px 12px;
    border-radius: 20px;
    letter-spacing: .5px;
}
.client-chip {
    font-size: .8rem;
    background: rgba(59,130,246,.25);
    color: #93c5fd;
    padding: 4px 12px;
    border-radius: 20px;
    font-weight: 600;
}
.hero-title {
    font-size: 1.9rem;
    font-weight: 900;
    margin: 4px 0 8px;
}
.hero-meta {
    color: rgba(255,255,255,.65);
    font-size: .88rem;
}
.hero-meta .sep { margin: 0 8px; opacity: .4; }

.hero-total {
    text-align: center;
    background: rgba(255,255,255,.08);
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 14px;
    padding: 16px 24px;
    display: inline-block;
    min-width: 200px;
    width: 100%;
}
@media (min-width: 768px) {
    .hero-total { width: auto; }
}
.total-label { font-size: .78rem; color: rgba(255,255,255,.6); margin-bottom: 4px; }
.total-amount { font-size: 2rem; font-weight: 900; color: #34d399; line-height: 1; }
.total-amount span { font-size: .9rem; font-weight: 600; opacity: .8; }
.total-sub { font-size: .75rem; color: rgba(255,255,255,.5); margin-top: 4px; }

.btn-pdf {
    background: #e11d48;
    color: #fff;
    border: none;
    padding: 9px 20px;
    border-radius: 8px;
    font-weight: 700;
    font-size: .88rem;
    display: inline-flex; align-items: center;
    text-decoration: none;
    transition: all .2s;
}
.btn-pdf:hover { background: #be123c; color: #fff; }

/* ── Section Cards ──────────────── */
.section-card {
    background: var(--card-bg);
    border-radius: 14px;
    border: 1px solid var(--border);
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,.04);
}
.section-card-header {
    background: var(--navy);
    color: rgba(255,255,255,.85);
    padding: 13px 20px;
    font-weight: 700;
    font-size: .88rem;
    letter-spacing: .2px;
}

/* ── Table ──────────────────────── */
.modern-table {
    width: 100%;
    border-collapse: collapse;
    font-size: .9rem;
}
.modern-table thead th {
    background: #f8fafc;
    color: var(--muted);
    padding: 11px 16px;
    font-weight: 700;
    font-size: .78rem;
    letter-spacing: .3px;
    border-bottom: 2px solid var(--border);
    white-space: nowrap;
}
.modern-table tbody tr { border-bottom: 1px solid var(--border); }
.modern-table tbody tr:last-child { border-bottom: none; }
.modern-table tbody tr:hover { background: #f8fafc; }
.modern-table td { padding: 12px 16px; vertical-align: middle; }

.room-type-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: .8rem;
    font-weight: 700;
}
.room-sgl { background: #eff6ff; color: #1d4ed8; }
.room-dbl { background: #f0fdf4; color: #15803d; }
.room-tpl { background: #fff7ed; color: #c2410c; }

.supp-chip {
    background: #fefce8;
    color: #92400e;
    border: 1px solid #fde68a;
    padding: 3px 10px;
    border-radius: 6px;
    font-size: .8rem;
}
.row-total { font-weight: 800; color: var(--text); }

/* ── Price Breakdown ────────────── */
.price-breakdown { max-width: 400px; margin: 0 auto; }
.price-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid var(--border);
    font-size: .95rem;
}
.price-row:last-child { border-bottom: none; }
.price-row.markup { color: var(--muted); }
.price-row.final {
    font-size: 1.1rem;
    font-weight: 900;
    color: var(--success);
    border-top: 2px solid var(--border);
    margin-top: 4px;
    padding-top: 14px;
}
</style>
@endsection
