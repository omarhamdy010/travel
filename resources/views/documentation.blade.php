@extends('layouts.app')
@section('title', 'دليل النظام')
@section('content')

<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2><i class="bi bi-book me-2"></i>دليل نظام TravelPro</h2>
                <div class="sub">توثيق كامل للنظام — يمكن طباعته أو إرساله للعملاء</div>
            </div>
            <button onclick="window.print()" class="btn-print">
                <i class="bi bi-printer me-2"></i> طباعة / حفظ PDF
            </button>
        </div>
    </div>
</div>

<div class="container py-4" id="doc-content">

{{-- ═══════════════════════════════════════════ --}}
{{-- COVER --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="doc-cover mb-5">
    <div class="cover-inner">
        <div class="cover-logo">Travel<span>Pro</span> ✈</div>
        <h1 class="cover-title">نظام عروض أسعار الفنادق</h1>
        <p class="cover-sub">دليل الاستخدام الكامل</p>
        <div class="cover-meta">
            <span><i class="bi bi-calendar3 me-1"></i>{{ now()->format('d/m/Y') }}</span>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- OVERVIEW --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="doc-section mb-5">
    <div class="doc-section-header">
        <span class="doc-num">١</span>
        نظرة عامة على النظام
    </div>
    <div class="doc-section-body">
        <p class="doc-lead">
            <strong>TravelPro</strong> هو نظام متكامل لإدارة أسعار الفنادق وإنشاء عروض أسعار احترافية لشركات السياحة والسفر.
            يتيح النظام تخزين أسعار الفنادق من عدة موردين، وإنشاء عروض أسعار مخصصة لكل عميل، وتصديرها كـ PDF جاهز للإرسال.
        </p>

        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon" style="background:#dbeafe;color:#1d4ed8">
                    <i class="bi bi-building"></i>
                </div>
                <div class="feature-title">قاعدة بيانات الفنادق</div>
                <div class="feature-desc">{{ \App\Models\Hotel::count() }} فندق في {{ \App\Models\Destination::count() }} وجهة سياحية</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:#d1fae5;color:#065f46">
                    <i class="bi bi-people"></i>
                </div>
                <div class="feature-title">شركات الموردين</div>
                <div class="feature-desc">{{ \App\Models\Supplier::count() }} شركات توريد: {{ \App\Models\Supplier::pluck('name')->join('، ') }}</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:#fef3c7;color:#92400e">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="feature-title">عروض الأسعار</div>
                <div class="feature-desc">{{ \App\Models\Quote::count() }} عرض سعر محفوظ حتى الآن</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:#ede9fe;color:#6d28d9">
                    <i class="bi bi-collection"></i>
                </div>
                <div class="feature-title">سلاسل الفنادق</div>
                <div class="feature-desc">{{ \App\Models\HotelChain::count() }} سلاسل: {{ \App\Models\HotelChain::pluck('name')->join('، ') }}</div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- DESTINATIONS --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="doc-section mb-5">
    <div class="doc-section-header">
        <span class="doc-num">٢</span>
        الوجهات السياحية والفنادق
    </div>
    <div class="doc-section-body">
        <p class="mb-3">يغطي النظام الوجهات التالية:</p>
        <div class="dest-grid">
            @foreach(\App\Models\Destination::withCount('hotels')->get() as $dest)
            <div class="dest-item">
                <span class="dest-name">{{ $dest->name }}</span>
                <span class="dest-count">{{ $dest->hotels_count }} فندق</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- HOW IT WORKS --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="doc-section mb-5">
    <div class="doc-section-header">
        <span class="doc-num">٣</span>
        خطوات إنشاء عرض سعر
    </div>
    <div class="doc-section-body">
        <div class="steps-list">
            <div class="step-item">
                <div class="step-num">١</div>
                <div class="step-content">
                    <div class="step-title">اختيار الفندق</div>
                    <div class="step-desc">
                        من صفحة <strong>الفنادق</strong>، يمكن تصفية الفنادق حسب: الوجهة، سلسلة الفنادق، عدد النجوم، أو البحث بالاسم.
                        كل فندق يعرض الوجهة، السلسلة، الوجبات، وأدنى سعر متاح.
                        اضغط <strong>"احسب عرض السعر"</strong> على أي فندق للبدء.
                    </div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num">٢</div>
                <div class="step-content">
                    <div class="step-title">بيانات العميل والمورد</div>
                    <div class="step-desc">
                        أدخل اسم العميل (اختياري) واختر شركة المورد (Alpha Star Travel / Brema Travel / Sun &amp; Fun).
                        الأسعار تتغير تلقائياً حسب المورد المختار.
                    </div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num">٣</div>
                <div class="step-content">
                    <div class="step-title">تاريخ الوصول والليالي</div>
                    <div class="step-desc">
                        أدخل تاريخ الوصول وعدد الليالي وعدد الأطفال.
                        النظام يحسب السعر تلقائياً من جدول الفترات المناسب لهذا التاريخ.
                    </div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num">٤</div>
                <div class="step-content">
                    <div class="step-title">الغرف والإضافات</div>
                    <div class="step-desc">
                        أضف الغرف المطلوبة: فردي (SGL) / دبل (DBL) / ثلاثي (TPL).
                        يمكن إضافة إضافات مثل إطلالة بحر أو بنغلو بسعر إضافي/ليلة.
                        يمكن إضافة أكثر من غرفة أو أكثر من نوع في نفس العرض.
                    </div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num">٥</div>
                <div class="step-content">
                    <div class="step-title">ربح الشركة</div>
                    <div class="step-desc">
                        حدد طريقة الربح من 4 خيارات:
                        <ul class="mt-2">
                            <li><strong>نسبة مئوية %</strong> — مثلاً 10% تُضاف على الإجمالي</li>
                            <li><strong>مبلغ ثابت</strong> — مثلاً 500 ج تُضاف مرة واحدة</li>
                            <li><strong>مبلغ/فرد/ليلة</strong> — مثلاً 100 ج × عدد الأفراد × عدد الليالي</li>
                            <li><strong>مبلغ/غرفة/ليلة</strong> — مثلاً 200 ج × عدد الغرف × عدد الليالي</li>
                        </ul>
                        <div class="doc-note mt-2">
                            <i class="bi bi-info-circle me-1"></i>
                            الربح يظهر في الموقع للمتابعة، لكن في PDF يُدمج في سعر الغرفة مباشرة ولا يظهر كسطر منفصل.
                        </div>
                    </div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num">٦</div>
                <div class="step-content">
                    <div class="step-title">معاينة وحفظ</div>
                    <div class="step-desc">
                        اضغط "معاينة عرض السعر" لمراجعة التفاصيل والأسعار.
                        اضغط "حفظ عرض السعر" لحفظه في قاعدة البيانات.
                        من صفحة العرض يمكن تحميل PDF جاهز للإرسال للعميل.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- PDF --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="doc-section mb-5">
    <div class="doc-section-header">
        <span class="doc-num">٤</span>
        ملف PDF العرض
    </div>
    <div class="doc-section-body">
        <p class="mb-3">ملف PDF يُنتج تلقائياً ويحتوي على:</p>
        <ul class="doc-list">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i>اسم الفندق وبياناته (الوجهة، النجوم، السلسلة، الوجبات)</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i>صورة الفندق (أو صورة تعبيرية إذا لم تتوفر صورة)</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i>تاريخ الوصول وعدد الليالي</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i>جدول الغرف مع السعر الشامل (الكوستا + ربح الشركة مدمج في السعر)</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i>الإجمالي النهائي بشكل واضح</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i>الملاحظات إن وُجدت</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i>تاريخ إصدار العرض</li>
        </ul>
        <div class="doc-note mt-3">
            <i class="bi bi-shield-check me-1"></i>
            <strong>ملاحظة مهمة:</strong> ربح الشركة لا يظهر كسطر منفصل في PDF — يُضاف مباشرة على سعر الغرفة/الليلة.
            مثال: غرفة دبل بسعر كوستا 5,000 ج/ليلة + ربح 500 ج/فرد/ليلة → يظهر في PDF: 6,000 ج/ليلة.
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- IMPORT --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="doc-section mb-5">
    <div class="doc-section-header">
        <span class="doc-num">٥</span>
        استيراد البيانات من Google Sheets
    </div>
    <div class="doc-section-body">
        <p class="mb-3">يدعم النظام استيراد أسعار الفنادق مباشرة من Google Sheets:</p>
        <div class="steps-list">
            <div class="step-item">
                <div class="step-num" style="background:#0369a1">١</div>
                <div class="step-content">
                    <div class="step-title">افتح الشيت في المتصفح</div>
                    <div class="step-desc">افتح ملف Google Sheets وانتقل للتاب المطلوب (مثلاً: الغردقة).</div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num" style="background:#0369a1">٢</div>
                <div class="step-content">
                    <div class="step-title">انسخ رابط التاب</div>
                    <div class="step-desc">انسخ الرابط من شريط العنوان (يحتوي على <code>gid=</code>).</div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num" style="background:#0369a1">٣</div>
                <div class="step-content">
                    <div class="step-title">استيراد في النظام</div>
                    <div class="step-desc">
                        في <strong>إدارة → استيراد من Google Sheets</strong>: الصق الرابط، اختر الوجهة، اضغط استيراد.
                        يقوم الذكاء الاصطناعي بمطابقة أسماء الفنادق تلقائياً.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- REPORTS --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="doc-section mb-5">
    <div class="doc-section-header">
        <span class="doc-num">٦</span>
        متابعة الأرباح والإحصائيات
    </div>
    <div class="doc-section-body">
        <p class="mb-3">من صفحة <strong>العروض</strong>، يمكن متابعة:</p>
        <ul class="doc-list">
            <li><i class="bi bi-graph-up text-success me-2"></i>جميع عروض الأسعار المحفوظة مع التواريخ والإجماليات</li>
            <li><i class="bi bi-currency-dollar text-warning me-2"></i>الإجمالي الأساسي (سعر الكوستا) وربح الشركة في كل عرض</li>
            <li><i class="bi bi-building text-primary me-2"></i>تصفية العروض حسب الفندق أو الوجهة</li>
            <li><i class="bi bi-file-pdf text-danger me-2"></i>تحميل PDF لأي عرض في أي وقت</li>
        </ul>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- CURRENT DATA SUMMARY --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="doc-section mb-5">
    <div class="doc-section-header">
        <span class="doc-num">٧</span>
        ملخص البيانات الحالية
    </div>
    <div class="doc-section-body">
        <table class="doc-table">
            <thead>
                <tr>
                    <th>الوجهة</th>
                    <th>عدد الفنادق</th>
                    <th>نطاق الأسعار (دبل/ليلة)</th>
                </tr>
            </thead>
            <tbody>
                @foreach(\App\Models\Destination::with(['hotels.pricingPeriods'])->get() as $dest)
                @php
                    $prices = $dest->hotels->flatMap(fn($h) => $h->pricingPeriods)->pluck('dbl_price')->filter();
                @endphp
                <tr>
                    <td>{{ $dest->name }}</td>
                    <td>{{ $dest->hotels->count() }} فندق</td>
                    <td>
                        @if($prices->isNotEmpty())
                            {{ number_format($prices->min()) }} — {{ number_format($prices->max()) }} ج
                        @else
                            —
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</div>{{-- end #doc-content --}}

@push('styles')
<style>
/* Print styles */
@media print {
    .main-navbar, .supplier-bar, .page-header, .btn-print { display: none !important; }
    .container { max-width: 100% !important; padding: 0 !important; }
    body { background: #fff !important; }
    .doc-section { break-inside: avoid; }
    .doc-cover { page-break-after: always; }
}

/* Cover */
.doc-cover {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 60%, #0e4f4f 100%);
    border-radius: 16px;
    padding: 60px 40px;
    text-align: center;
    color: #fff;
}
.cover-logo { font-size: 2.5rem; font-weight: 900; color: #fff; }
.cover-logo span { color: #3b82f6; }
.cover-title { font-size: 1.8rem; font-weight: 900; margin: 16px 0 8px; }
.cover-sub { color: rgba(255,255,255,.6); font-size: 1rem; }
.cover-meta { margin-top: 20px; color: rgba(255,255,255,.4); font-size: .85rem; }

/* Doc Section */
.doc-section { background: #fff; border-radius: 14px; border: 1px solid var(--border); overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.04); }
.doc-section-header {
    background: var(--navy);
    color: #fff;
    padding: 14px 20px;
    font-weight: 700;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 12px;
}
.doc-num {
    width: 30px; height: 30px;
    background: var(--accent);
    border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: .85rem;
    font-weight: 900;
    flex-shrink: 0;
}
.doc-section-body { padding: 24px; }
.doc-lead { font-size: 1rem; line-height: 1.8; color: var(--text); margin-bottom: 16px; }

/* Feature grid */
.feature-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
.feature-card { background: #f8fafc; border: 1px solid var(--border); border-radius: 10px; padding: 16px; text-align: center; }
.feature-icon { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; margin: 0 auto 10px; }
.feature-title { font-weight: 700; font-size: .9rem; margin-bottom: 4px; }
.feature-desc { font-size: .78rem; color: var(--muted); }

/* Destinations */
.dest-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
.dest-item {
    background: #f8fafc;
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 10px 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.dest-name { font-weight: 700; font-size: .9rem; }
.dest-count { background: #eff6ff; color: var(--accent); padding: 2px 8px; border-radius: 12px; font-size: .75rem; font-weight: 700; }

/* Steps */
.steps-list { display: flex; flex-direction: column; gap: 14px; }
.step-item { display: flex; gap: 14px; align-items: flex-start; }
.step-num {
    width: 32px; height: 32px;
    background: var(--accent);
    color: #fff;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 900;
    font-size: .9rem;
    flex-shrink: 0;
    margin-top: 2px;
}
.step-title { font-weight: 700; font-size: .95rem; margin-bottom: 4px; }
.step-desc { font-size: .88rem; color: var(--muted); line-height: 1.7; }
.step-desc ul { padding-right: 20px; margin-top: 4px; }
.step-desc li { margin-bottom: 3px; }

/* Lists */
.doc-list { list-style: none; padding: 0; }
.doc-list li { padding: 6px 0; border-bottom: 1px solid #f1f5f9; font-size: .9rem; }
.doc-list li:last-child { border-bottom: none; }

/* Note */
.doc-note {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: .85rem;
    color: #1d4ed8;
}

/* Table */
.doc-table { width: 100%; border-collapse: collapse; font-size: .9rem; }
.doc-table thead th { background: var(--navy); color: #fff; padding: 10px 16px; text-align: right; }
.doc-table tbody tr { border-bottom: 1px solid #f1f5f9; }
.doc-table tbody td { padding: 10px 16px; }
.doc-table tbody tr:hover { background: #f8fafc; }

/* Print button */
.btn-print {
    background: var(--accent);
    color: #fff;
    border: none;
    padding: 9px 20px;
    border-radius: 8px;
    font-weight: 700;
    font-size: .88rem;
    cursor: pointer;
    display: inline-flex; align-items: center;
    transition: background .2s;
}
.btn-print:hover { background: #2563eb; }

code {
    background: #f1f5f9;
    color: #0f172a;
    padding: 1px 6px;
    border-radius: 4px;
    font-size: .85em;
}
</style>
@endpush
@endsection
