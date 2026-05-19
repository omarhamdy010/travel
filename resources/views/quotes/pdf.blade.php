<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: 'Arial', 'Tahoma', sans-serif;
    font-size: 12px;
    color: #1e293b;
    background: #fff;
    direction: rtl;
}

/* ══ HEADER BANNER ══════════════════════════════════════════ */
.header-banner {
    background: #0f172a;
    padding: 22px 28px 18px;
    position: relative;
    overflow: hidden;
}
.header-banner::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(135deg, rgba(59,130,246,.25) 0%, transparent 60%);
}
.header-brand {
    font-size: 22px;
    font-weight: bold;
    color: #fff;
    letter-spacing: -0.5px;
    position: relative;
    z-index: 1;
}
.header-brand span { color: #3b82f6; }
.header-tagline {
    font-size: 10px;
    color: rgba(255,255,255,.45);
    margin-top: 2px;
    position: relative;
    z-index: 1;
}
.header-title {
    font-size: 26px;
    font-weight: bold;
    color: #fff;
    text-align: center;
    position: relative;
    z-index: 1;
    margin-top: 14px;
}
.header-client {
    text-align: center;
    color: rgba(255,255,255,.6);
    font-size: 11px;
    margin-top: 4px;
    position: relative;
    z-index: 1;
}

/* ══ HOTEL SECTION ══════════════════════════════════════════ */
.hotel-section {
    display: table;
    width: 100%;
    background: #f8fafc;
    border-bottom: 3px solid #3b82f6;
}
.hotel-img-cell {
    display: table-cell;
    width: 200px;
    height: 130px;
    vertical-align: middle;
    overflow: hidden;
    padding: 0;
}
.hotel-img-cell img {
    width: 200px;
    height: 130px;
    object-fit: cover;
    display: block;
}
.hotel-img-placeholder {
    width: 200px;
    height: 130px;
    background: linear-gradient(135deg, #1e3a5f 0%, #0e4f4f 100%);
    display: table-cell;
    vertical-align: middle;
    text-align: center;
    color: rgba(255,255,255,.4);
    font-size: 11px;
    letter-spacing: 1px;
}
.hotel-info-cell {
    display: table-cell;
    padding: 18px 22px;
    vertical-align: middle;
}
.hotel-name-pdf {
    font-size: 18px;
    font-weight: bold;
    color: #0f172a;
    margin-bottom: 6px;
}
.hotel-stars { color: #f59e0b; font-size: 13px; }
.hotel-chain-badge {
    display: inline-block;
    background: #dbeafe;
    color: #1d4ed8;
    padding: 2px 10px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: bold;
    margin-bottom: 8px;
}
.meta-grid {
    display: table;
    width: 100%;
    margin-top: 10px;
}
.meta-item {
    display: table-cell;
    text-align: center;
    padding: 8px 6px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
}
.meta-label { font-size: 9px; color: #64748b; display: block; margin-bottom: 3px; }
.meta-value { font-size: 13px; font-weight: bold; color: #0f172a; }

/* ══ CONTENT AREA ═══════════════════════════════════════════ */
.content { padding: 20px 28px; }

.section-heading {
    font-size: 12px;
    font-weight: bold;
    color: #0f172a;
    padding: 6px 12px;
    background: #f1f5f9;
    border-right: 4px solid #3b82f6;
    margin-bottom: 10px;
}

/* ══ ROOMS TABLE ════════════════════════════════════════════ */
.rooms-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    font-size: 11.5px;
}
.rooms-table thead tr {
    background: #0f172a;
    color: #fff;
}
.rooms-table thead th {
    padding: 9px 10px;
    text-align: center;
    font-weight: bold;
    font-size: 11px;
}
.rooms-table tbody tr { border-bottom: 1px solid #e2e8f0; }
.rooms-table tbody tr:nth-child(even) { background: #f8fafc; }
.rooms-table tbody td {
    padding: 10px;
    text-align: center;
    vertical-align: middle;
}
.room-badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 10.5px;
    font-weight: bold;
}
.sgl-badge { background: #dbeafe; color: #1d4ed8; }
.dbl-badge { background: #d1fae5; color: #065f46; }
.tpl-badge { background: #fed7aa; color: #9a3412; }
.supp-badge {
    display: inline-block;
    background: #fef3c7;
    color: #92400e;
    padding: 2px 8px;
    border-radius: 8px;
    font-size: 10px;
}
.row-total { font-weight: bold; color: #0f172a; font-size: 12px; }

/* ══ TOTALS BOX ═════════════════════════════════════════════ */
.totals-outer {
    width: 50%;
    margin-right: auto;
    margin-left: 0;
}
.totals-box {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    overflow: hidden;
}
.totals-row {
    display: table;
    width: 100%;
    border-bottom: 1px solid #e2e8f0;
}
.totals-row:last-child { border-bottom: none; }
.totals-lbl, .totals-val {
    display: table-cell;
    padding: 9px 14px;
    vertical-align: middle;
}
.totals-lbl { color: #64748b; font-size: 11px; }
.totals-val { text-align: left; font-weight: bold; font-size: 12px; }
.final-row-wrap {
    background: #0f172a;
    border-radius: 0 0 8px 8px;
}
.final-row-wrap .totals-lbl {
    color: rgba(255,255,255,.8);
    font-size: 12px;
    font-weight: bold;
}
.final-row-wrap .totals-val {
    color: #34d399;
    font-size: 16px;
    font-weight: bold;
}

/* ══ NOTES ═══════════════════════════════════════════════════ */
.notes-box {
    background: #fefce8;
    border: 1px solid #fde68a;
    border-radius: 6px;
    padding: 10px 14px;
    font-size: 11px;
    color: #78350f;
    margin-top: 16px;
}

/* ══ FOOTER ══════════════════════════════════════════════════ */
.footer {
    text-align: center;
    color: #94a3b8;
    font-size: 9.5px;
    margin-top: 24px;
    padding-top: 10px;
    border-top: 1px solid #e2e8f0;
}
</style>
</head>
<body>

{{-- ══ HEADER ══ --}}
<div class="header-banner">
    <div style="display:table;width:100%">
        <div style="display:table-cell;vertical-align:middle">
            <div class="header-brand">Travel<span>Pro</span> ✈</div>
            <div class="header-tagline">نظام عروض الأسعار السياحية</div>
        </div>
        <div style="display:table-cell;vertical-align:middle;text-align:left;width:50%">
            <div class="header-title">عرض سعر</div>
            @if($quote->client_name)
            <div class="header-client">مقدم إلى: {{ $quote->client_name }}</div>
            @endif
        </div>
    </div>
</div>

{{-- ══ HOTEL INFO ══ --}}
<div class="hotel-section">
    {{-- Image --}}
    @if($quote->hotel->image_url)
    <div class="hotel-img-cell">
        <img src="{{ $quote->hotel->image_url }}" alt="{{ $quote->hotel->name }}">
    </div>
    @else
    <div class="hotel-img-placeholder">
        <div>
            <div style="font-size:28px;margin-bottom:6px">🏨</div>
            <div>{{ $quote->hotel->name }}</div>
        </div>
    </div>
    @endif

    {{-- Details --}}
    <div class="hotel-info-cell">
        @if($quote->hotel->chain)
        <div class="hotel-chain-badge">{{ $quote->hotel->chain->name }}</div>
        @endif
        <div class="hotel-name-pdf">{{ $quote->hotel->name }}</div>
        @if($quote->hotel->stars)
        <div class="hotel-stars">
            @for($i=0; $i<$quote->hotel->stars; $i++)★@endfor
        </div>
        @endif

        {{-- Meta grid --}}
        <div class="meta-grid" style="margin-top:10px">
            <div style="display:table;width:100%;border-spacing:4px">
                <div style="display:table-row">
                    <div style="display:table-cell;text-align:center;background:#fff;border:1px solid #e2e8f0;padding:7px 4px;border-radius:6px">
                        <div class="meta-label">📍 الوجهة</div>
                        <div class="meta-value">{{ $quote->hotel->destination->name }}</div>
                    </div>
                    <div style="display:table-cell;text-align:center;background:#fff;border:1px solid #e2e8f0;padding:7px 4px;border-radius:6px;width:4px"></div>
                    <div style="display:table-cell;text-align:center;background:#fff;border:1px solid #e2e8f0;padding:7px 4px;border-radius:6px">
                        <div class="meta-label">📅 تاريخ الوصول</div>
                        <div class="meta-value">{{ $quote->check_in->format('d/m/Y') }}</div>
                    </div>
                    <div style="display:table-cell;text-align:center;background:#fff;border:1px solid #e2e8f0;padding:7px 4px;border-radius:6px;width:4px"></div>
                    <div style="display:table-cell;text-align:center;background:#fff;border:1px solid #e2e8f0;padding:7px 4px;border-radius:6px">
                        <div class="meta-label">🌙 الليالي</div>
                        <div class="meta-value">{{ $quote->nights }}</div>
                    </div>
                    @if($quote->hotel->meal_plan)
                    <div style="display:table-cell;text-align:center;background:#fff;border:1px solid #e2e8f0;padding:7px 4px;border-radius:6px;width:4px"></div>
                    <div style="display:table-cell;text-align:center;background:#fff;border:1px solid #e2e8f0;padding:7px 4px;border-radius:6px">
                        <div class="meta-label">🍽 الوجبات</div>
                        <div class="meta-value">{{ $quote->hotel->meal_plan }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ══ ROOMS TABLE ══ --}}
<div class="content">
    <div class="section-heading">تفاصيل الغرف والأسعار</div>

    <table class="rooms-table">
        <thead>
            <tr>
                <th>نوع الغرفة</th>
                <th>العدد</th>
                <th>سعر الليلة</th>
                <th>الإضافات</th>
                <th>المجموع/ليلة</th>
                <th>× {{ $quote->nights }} ليالي</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            @foreach($embeddedRooms as $room)
            @php
                $roomLabel = match($room->room_type) {
                    'sgl' => ['text' => 'فردي  SGL', 'cls' => 'sgl-badge'],
                    'dbl' => ['text' => 'دبل  DBL',  'cls' => 'dbl-badge'],
                    'tpl' => ['text' => 'ثلاثي  TPL','cls' => 'tpl-badge'],
                    default => ['text' => strtoupper($room->room_type), 'cls' => 'sgl-badge'],
                };
                $nightTotal = ($room->displayed_price + $room->supplement_per_night) * $room->quantity;
            @endphp
            <tr>
                <td><span class="room-badge {{ $roomLabel['cls'] }}">{{ $roomLabel['text'] }}</span></td>
                <td>{{ $room->quantity }}</td>
                <td><strong>{{ number_format($room->displayed_price) }} ج</strong></td>
                <td>
                    @if($room->supplement && $room->supplement_per_night > 0)
                        <span class="supp-badge">{{ $room->supplement->name }}<br>+{{ number_format($room->supplement_per_night) }} ج</span>
                    @else
                        —
                    @endif
                </td>
                <td>{{ number_format($nightTotal) }} ج</td>
                <td>{{ $quote->nights }}</td>
                <td class="row-total">{{ number_format($room->row_total) }} ج</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ══ TOTALS ══ --}}
    <div class="totals-outer">
        <div class="totals-box">
            <div class="totals-row">
                <div class="totals-lbl">إجمالي الغرف ({{ $quote->nights }} ليالي)</div>
                <div class="totals-val">{{ number_format($embeddedRooms->sum('row_total')) }} ج</div>
            </div>
            @if($quote->children_count > 0)
            <div class="totals-row">
                <div class="totals-lbl">الأطفال ({{ $quote->children_count }})</div>
                <div class="totals-val">{{ number_format($quote->grand_total - $embeddedRooms->sum('row_total')) }} ج</div>
            </div>
            @endif
            <div class="final-row-wrap">
                <div class="totals-row">
                    <div class="totals-lbl">الإجمالي النهائي</div>
                    <div class="totals-val">{{ number_format($quote->grand_total) }} ج</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Notes --}}
    @if($quote->notes)
    <div class="notes-box">
        <strong>ملاحظات: </strong>{{ $quote->notes }}
    </div>
    @endif

    {{-- Footer --}}
    <div class="footer">
        صادر بتاريخ: {{ now()->format('d/m/Y H:i') }}
        &nbsp;|&nbsp;
        TravelPro — نظام عروض الأسعار السياحية
    </div>
</div>

</body>
</html>
