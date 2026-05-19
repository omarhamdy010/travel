@extends('layouts.app')
@section('title', 'معاينة عرض السعر')
@section('content')
<div class="row justify-content-center">
<div class="col-xl-9">

{{-- Hotel Header --}}
<div class="quote-card mb-4" style="overflow:visible">
    <div class="quote-card-header" style="position:relative;padding:24px">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:56px;height:56px;border-radius:12px;overflow:hidden;flex-shrink:0">
                        <img src="{{ $result['hotel']->image_url ?: 'https://placehold.co/56x56/1e3a5f/white?text=H' }}"
                             style="width:100%;height:100%;object-fit:cover">
                    </div>
                    <div>
                        <h4 class="mb-1 fw-bold text-white">{{ $result['hotel']->name }}</h4>
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="tag" style="background:rgba(255,255,255,.15);color:#fff;font-size:.72rem">
                                <i class="bi bi-geo-alt-fill me-1"></i>{{ $result['hotel']->destination->name }}
                            </span>
                            @if($result['hotel']->meal_plan)
                            <span class="tag" style="background:rgba(16,185,129,.2);color:#6ee7b7;font-size:.72rem">
                                {{ $result['hotel']->meal_plan }}
                            </span>
                            @endif
                            @if($result['hotel']->chain)
                            <span class="tag" style="background:rgba(245,158,11,.2);color:#fcd34d;font-size:.72rem">
                                {{ $result['hotel']->chain->name }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <div class="row g-3 text-center">
                    <div class="col-4">
                        <div style="color:rgba(255,255,255,.5);font-size:.72rem">الوصول</div>
                        <div class="fw-700 text-white" style="font-size:.9rem">{{ \Carbon\Carbon::parse($result['check_in'])->format('d/m/Y') }}</div>
                    </div>
                    <div class="col-4">
                        <div style="color:rgba(255,255,255,.5);font-size:.72rem">الليالي</div>
                        <div class="fw-700 text-white" style="font-size:.9rem">{{ $result['nights'] }}</div>
                    </div>
                    <div class="col-4">
                        <div style="color:rgba(255,255,255,.5);font-size:.72rem">الأطفال</div>
                        <div class="fw-700 text-white" style="font-size:.9rem">{{ $result['children'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4">
        {{-- Rooms table --}}
        <h6 class="section-title mb-3"><i class="bi bi-door-open text-primary"></i> تفاصيل الغرف</h6>
        <div class="table-responsive mb-4">
            <table class="table modern-table">
                <thead>
                    <tr>
                        <th>نوع الغرفة</th><th>العدد</th><th>سعر الليلة</th><th>إضافة</th>
                        <th>المجموع/ليلة</th><th>× الليالي</th><th>الإجمالي</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($result['line_items'] as $item)
                    @php
                        $roomLabel = match($item['room_type']) {
                            'sgl' => ['label' => 'فردي SGL', 'cls' => 'room-sgl'],
                            'dbl' => ['label' => 'دبل DBL',  'cls' => 'room-dbl'],
                            'tpl' => ['label' => 'ثلاثي TPL','cls' => 'room-tpl'],
                            default => ['label' => strtoupper($item['room_type']), 'cls' => 'room-sgl'],
                        };
                    @endphp
                    <tr>
                        <td class="fw-600">
                            <span class="room-type-badge {{ $roomLabel['cls'] }}">{{ $roomLabel['label'] }}</span>
                        </td>
                        <td><span class="fw-700">{{ $item['quantity'] }}</span></td>
                        @if(isset($item['error']))
                            <td colspan="5" class="text-danger small"><i class="bi bi-exclamation-triangle"></i> {{ $item['error'] }}</td>
                        @else
                            <td>{{ number_format($item['price_per_night']) }} <small class="text-muted">ج</small></td>
                            <td>
                                @if($item['supplement_name'])
                                    <span class="supp-chip">+{{ $item['supplement_name'] }} {{ number_format($item['supplement_price']) }}</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="fw-600">{{ number_format($item['total_per_night']) }} ج</td>
                            <td class="text-muted">{{ $result['nights'] }}</td>
                            <td class="fw-700 text-primary">{{ number_format($item['subtotal']) }} ج</td>
                        @endif
                    </tr>
                    @endforeach

                    @foreach($result['child_breakdown'] ?? [] as $child)
                    <tr style="background:#f0fdf4">
                        <td colspan="2">
                            <span class="tag tag-green">طفل {{ $child['child_number'] }}</span>
                            @if($child['age_limit'])<small class="text-muted"> (حتى {{ $child['age_limit'] }} سنة)</small>@endif
                        </td>
                        <td>
                            @if($child['price_per_night'] == 0)
                                <span class="text-success fw-700">مجاني</span>
                            @else
                                {{ number_format($child['price_per_night']) }} ج
                            @endif
                        </td>
                        <td>—</td><td>—</td>
                        <td class="text-muted">{{ $result['nights'] }}</td>
                        <td class="fw-700 text-success">{{ number_format($child['total']) }} ج</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Totals --}}
        <div class="row justify-content-end">
            <div class="col-md-5">
                <div class="total-box">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="total-label">الإجمالي الأساسي</span>
                        <span class="text-white fw-700">{{ number_format($result['base_total'] - $result['markup_amount']) }} ج</span>
                    </div>
                    @if($result['markup_pct'] > 0)
                    @php
                        $markupLabel = match($result['markup_type'] ?? 'percentage') {
                            'percentage'           => 'ربح الشركة (' . $result['markup_pct'] . '%)',
                            'fixed'                => 'ربح الشركة (مبلغ ثابت)',
                            'per_person_per_night' => 'ربح الشركة (' . number_format($result['markup_pct']) . ' ج/فرد/ليلة)',
                            'per_room_per_night'   => 'ربح الشركة (' . number_format($result['markup_pct']) . ' ج/غرفة/ليلة)',
                            default                => 'ربح الشركة',
                        };
                    @endphp
                    <div class="d-flex justify-content-between mb-3">
                        <span class="total-label">{{ $markupLabel }}</span>
                        <span style="color:#60a5fa;font-weight:700">+{{ number_format($result['markup_amount']) }} ج</span>
                    </div>
                    @endif
                    <div class="border-top border-white border-opacity-25 pt-3 d-flex justify-content-between align-items-center">
                        <span class="total-label fs-6">الإجمالي النهائي</span>
                        <div><span class="total-currency">ج</span><span class="total-amount">{{ number_format($result['grand_total']) }}</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Actions --}}
<form method="POST" action="{{ route('quotes.store') }}" class="d-flex gap-3">
    @csrf
    @foreach($data as $key => $value)
        @if(is_array($value))
            @foreach($value as $i => $room)
                @foreach($room as $rk => $rv)
                    <input type="hidden" name="{{ $key }}[{{ $i }}][{{ $rk }}]" value="{{ $rv }}">
                @endforeach
            @endforeach
        @else
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endif
    @endforeach
    <a href="{{ route('quotes.create') }}" class="btn btn-outline-secondary flex-grow-1">
        <i class="bi bi-arrow-right"></i> تعديل
    </a>
    <button type="submit" class="btn btn-success flex-grow-1" style="padding:13px">
        <i class="bi bi-save-fill me-2"></i>حفظ عرض السعر
    </button>
</form>

</div></div>

<style>
.room-type-badge {
    display: inline-block;
    padding: 3px 10px;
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
    padding: 2px 8px;
    border-radius: 6px;
    font-size: .8rem;
    font-weight: 600;
}
</style>
@endsection
