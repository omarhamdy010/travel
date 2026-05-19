@extends('layouts.app')
@section('title', 'عرض سعر جديد')
@section('content')
<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="quote-card">
            <div class="quote-card-header">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-calculator-fill fs-5"></i>
                    <h5 class="mb-0 fw-800">إنشاء عرض سعر جديد</h5>
                </div>
                <div style="color:rgba(255,255,255,.5);font-size:.82rem">أدخل تفاصيل الرحلة لحساب التكلفة الإجمالية</div>
            </div>

            <div class="p-4">
                <form method="POST" action="{{ route('quotes.preview') }}" id="quoteForm">
                @csrf

                {{-- Step 1: Client & Company --}}
                <div class="mb-4">
                    <div class="section-title mb-3"><span class="step-badge" style="background:var(--accent);color:white">١</span> بيانات العميل والشركة</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">اسم العميل</label>
                            <input type="text" name="client_name" class="form-control" placeholder="اختياري" value="{{ old('client_name') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">الشركة المورّدة</label>
                            <select name="supplier_id" id="supplierSelect" class="form-select">
                                <option value="">— بدون تحديد —</option>
                                @foreach($suppliers as $s)
                                <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Step 2: Destination & Hotel --}}
                <div class="mb-4">
                    <div class="section-title mb-3"><span class="step-badge" style="background:var(--accent);color:white">٢</span> الوجهة والفندق</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">الوجهة <span class="text-danger">*</span></label>
                            <select class="form-select" id="destSelect">
                                <option value="">اختر الوجهة</option>
                                @foreach($destinations as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">مجموعة الفنادق</label>
                            <select class="form-select" id="chainSelect">
                                <option value="">— الكل —</option>
                                @foreach($chains as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">الفندق <span class="text-danger">*</span></label>
                            <select name="hotel_id" id="hotelSelect" class="form-select @error('hotel_id') is-invalid @enderror" required>
                                <option value="">اختر الوجهة أولاً</option>
                                @foreach($destinations as $d)
                                    @foreach($d->hotels as $h)
                                    <option value="{{ $h->id }}"
                                        data-dest="{{ $d->id }}"
                                        data-chain="{{ $h->chain_id }}"
                                        data-stars="{{ $h->stars }}"
                                        {{ old('hotel_id', request('hotel_id')) == $h->id ? 'selected' : '' }}>
                                        {{ $h->name }}{{ $h->stars ? ' ('.str_repeat('★',$h->stars).')' : '' }}
                                    </option>
                                    @endforeach
                                @endforeach
                            </select>
                            @error('hotel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    {{-- Hotel preview card --}}
                    <div id="hotelPreview" class="mt-3 p-3 rounded-3 d-none" style="background:var(--bg);border:1.5px solid var(--border)">
                        <div class="d-flex gap-3 align-items-center">
                            <img id="previewImg" src="" style="width:70px;height:50px;object-fit:cover;border-radius:8px">
                            <div>
                                <div id="previewName" class="fw-700 fs-6"></div>
                                <div id="previewInfo" class="text-muted" style="font-size:.8rem"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Step 3: Dates --}}
                <div class="mb-4">
                    <div class="section-title mb-3"><span class="step-badge" style="background:var(--accent);color:white">٣</span> التواريخ</div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">تاريخ الوصول <span class="text-danger">*</span></label>
                            <input type="date" name="check_in" class="form-control @error('check_in') is-invalid @enderror"
                                   value="{{ old('check_in') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">عدد الليالي <span class="text-danger">*</span></label>
                            <input type="number" name="nights" class="form-control @error('nights') is-invalid @enderror"
                                   value="{{ old('nights',3) }}" min="1" max="365" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">عدد الأطفال</label>
                            <input type="number" name="children_count" class="form-control"
                                   value="{{ old('children_count',0) }}" min="0" max="10">
                        </div>
                    </div>
                </div>

                {{-- Step 4: Rooms --}}
                <div class="mb-4">
                    <div class="section-title mb-3"><span class="step-badge" style="background:var(--accent);color:white">٤</span> الغرف</div>
                    <div id="roomsContainer">
                        <div class="room-row" data-index="0">
                            <div class="row g-2 align-items-center">
                                <div class="col-5 col-md-3">
                                    <label class="form-label">النوع</label>
                                    <select name="rooms[0][type]" class="form-select form-select-sm" required>
                                        <option value="dbl">دبل (DBL)</option>
                                        <option value="sgl">فردي (SGL)</option>
                                        <option value="tpl">ثلاثي (TPL)</option>
                                    </select>
                                </div>
                                <div class="col-3 col-md-2">
                                    <label class="form-label">العدد</label>
                                    <input type="number" name="rooms[0][qty]" class="form-control form-control-sm" value="1" min="1" max="20" required>
                                </div>
                                <div class="col-4 col-md-2 d-flex align-items-end justify-content-end d-md-none">
                                    <button type="button" class="btn btn-sm btn-outline-danger w-100 remove-room" style="display:none;padding:7px">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                <div class="col-12 col-md-5">
                                    <label class="form-label">إضافة</label>
                                    <select name="rooms[0][supplement_id]" class="form-select form-select-sm supplement-select">
                                        <option value="">بدون إضافة</option>
                                    </select>
                                </div>
                                <div class="col-md-2 d-none d-md-flex align-items-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger w-100 remove-room" style="display:none;padding:7px">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="addRoom" class="btn btn-outline-secondary btn-sm mt-1">
                        <i class="bi bi-plus-circle"></i> إضافة غرفة أخرى
                    </button>
                </div>

                {{-- Step 5: Markup --}}
                <div class="mb-4">
                    <div class="section-title mb-3"><span class="step-badge" style="background:var(--accent);color:white">٥</span> ربح الشركة والملاحظات</div>

                    {{-- Markup type tabs --}}
                    <div class="markup-type-tabs mb-3">
                        @foreach(\App\Models\Quote::$markupTypes as $typeKey => $typeLabel)
                        <label class="markup-type-tab">
                            <input type="radio" name="markup_type" value="{{ $typeKey }}"
                                   {{ old('markup_type','percentage') === $typeKey ? 'checked' : '' }}
                                   onchange="updateMarkupUnit(this.value)">
                            <span>{{ $typeLabel }}</span>
                        </label>
                        @endforeach
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" id="markupLabel">القيمة</label>
                            <div class="input-group">
                                <input type="number" name="markup_percentage" id="markupValue" class="form-control"
                                       value="{{ old('markup_percentage',0) }}" min="0" step="0.5">
                                <span class="input-group-text" id="markupUnit">%</span>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">ملاحظات</label>
                            <input type="text" name="notes" class="form-control" value="{{ old('notes') }}" placeholder="اختياري">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100" style="padding:13px;font-size:1rem">
                    <i class="bi bi-eye-fill me-2"></i>معاينة عرض السعر
                </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Sidebar tips --}}
    <div class="col-lg-4 d-none d-lg-block">
        <div class="filter-card mb-3">
            <h6>نصائح سريعة</h6>
            <div class="small text-muted" style="line-height:1.8">
                <p><i class="bi bi-1-circle text-primary"></i> اختر الشركة المورّدة للحصول على أسعارها</p>
                <p><i class="bi bi-2-circle text-primary"></i> فلتر مجموعة الفنادق لتضييق الاختيار</p>
                <p><i class="bi bi-3-circle text-primary"></i> نسبة الشركة تُضاف على الإجمالي</p>
                <p class="mb-0"><i class="bi bi-4-circle text-primary"></i> يمكن إضافة غرف متعددة بأنواع مختلفة</p>
            </div>
        </div>
        <div class="filter-card">
            <h6>الوجهات المتاحة</h6>
            @foreach($destinations as $d)
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span style="font-size:.85rem;font-weight:600">{{ $d->name }}</span>
                <span class="tag tag-blue">{{ $d->hotels_count }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
const allHotelOptions = [...document.querySelectorAll('#hotelSelect option[data-dest]')];
const hotelImages = @json($hotelImages ?? []);
const hotelMeta   = @json($hotelMeta ?? []);
let supplementsCache = {};

// Filter by destination + chain
function filterHotels() {
    const destId  = document.getElementById('destSelect').value;
    const chainId = document.getElementById('chainSelect').value;
    const sel = document.getElementById('hotelSelect');
    sel.innerHTML = '<option value="">اختر الفندق...</option>';
    allHotelOptions.filter(o =>
        (!destId  || o.dataset.dest  === destId) &&
        (!chainId || o.dataset.chain === chainId)
    ).forEach(o => sel.appendChild(o.cloneNode(true)));
    updateHotelPreview();
}

document.getElementById('destSelect').addEventListener('change', filterHotels);
document.getElementById('chainSelect').addEventListener('change', filterHotels);

// Hotel preview
document.getElementById('hotelSelect').addEventListener('change', async function() {
    const id = this.value;
    updateHotelPreview();
    if (!id) return;
    if (supplementsCache[id]) { updateSupplements(supplementsCache[id]); return; }
    const res = await fetch(`/hotels/${id}/supplements`);
    supplementsCache[id] = await res.json();
    updateSupplements(supplementsCache[id]);
});

function updateHotelPreview() {
    const id = document.getElementById('hotelSelect').value;
    const preview = document.getElementById('hotelPreview');
    if (!id) { preview.classList.add('d-none'); return; }
    const meta = hotelMeta[id];
    if (meta) {
        document.getElementById('previewImg').src = meta.image || '';
        document.getElementById('previewName').textContent = meta.name;
        document.getElementById('previewInfo').textContent = `${meta.dest} • ${meta.meal || ''}`;
        preview.classList.remove('d-none');
    }
}

function updateSupplements(supplements) {
    document.querySelectorAll('.supplement-select').forEach(sel => {
        const v = sel.value;
        sel.innerHTML = '<option value="">بدون إضافة</option>';
        supplements.forEach(s => sel.appendChild(new Option(`${s.name} (+${Number(s.price_per_night).toLocaleString('ar')} ج)`, s.id)));
        sel.value = v;
    });
}

// Add/remove rooms
let roomIdx = 1;
document.getElementById('addRoom').addEventListener('click', () => {
    const i = roomIdx++;
    const id = document.getElementById('hotelSelect').value;
    let suppOpts = '<option value="">بدون إضافة</option>';
    (supplementsCache[id] || []).forEach(s => {
        suppOpts += `<option value="${s.id}">${s.name} (+${Number(s.price_per_night).toLocaleString('ar')} ج)</option>`;
    });
    const div = document.createElement('div');
    div.className = 'room-row'; div.dataset.index = i;
    div.innerHTML = `<div class="row g-2 align-items-center">
        <div class="col-5 col-md-3"><label class="form-label">النوع</label>
            <select name="rooms[${i}][type]" class="form-select form-select-sm" required>
                <option value="dbl">دبل (DBL)</option><option value="sgl">فردي (SGL)</option><option value="tpl">ثلاثي (TPL)</option>
            </select></div>
        <div class="col-3 col-md-2"><label class="form-label">العدد</label>
            <input type="number" name="rooms[${i}][qty]" class="form-control form-control-sm" value="1" min="1" max="20" required></div>
        <div class="col-4 col-md-2 d-flex align-items-end justify-content-end d-md-none">
            <button type="button" class="btn btn-sm btn-outline-danger w-100 remove-room" style="padding:7px"><i class="bi bi-trash"></i></button></div>
        <div class="col-12 col-md-5"><label class="form-label">إضافة</label>
            <select name="rooms[${i}][supplement_id]" class="form-select form-select-sm supplement-select">${suppOpts}</select></div>
        <div class="col-md-2 d-none d-md-flex align-items-end">
            <button type="button" class="btn btn-sm btn-outline-danger w-100 remove-room" style="padding:7px"><i class="bi bi-trash"></i></button></div>
    </div>`;
    document.getElementById('roomsContainer').appendChild(div);
    document.querySelectorAll('.remove-room').forEach(b => b.style.display = '');
});
document.getElementById('roomsContainer').addEventListener('click', e => {
    if (e.target.closest('.remove-room')) {
        e.target.closest('.room-row').remove();
        if (document.querySelectorAll('.room-row').length === 1)
            document.querySelector('.remove-room')?.style && (document.querySelector('.remove-room').style.display = 'none');
    }
});

// Pre-select if hotel_id passed
const preHotel = '{{ request("hotel_id") }}';
if (preHotel) {
    document.getElementById('hotelSelect').value = preHotel;
    updateHotelPreview();
    fetch(`/hotels/${preHotel}/supplements`).then(r=>r.json()).then(d=>{supplementsCache[preHotel]=d;updateSupplements(d);});
}

// Markup type switcher
const markupLabels = {
    percentage:          { label: 'النسبة', unit: '%',    max: 100 },
    fixed:               { label: 'المبلغ الثابت', unit: 'ج.م',  max: 999999 },
    per_person_per_night:{ label: 'مبلغ / فرد / ليلة', unit: 'ج.م', max: 999999 },
    per_room_per_night:  { label: 'مبلغ / غرفة / ليلة', unit: 'ج.م', max: 999999 },
};
function updateMarkupUnit(type) {
    const cfg = markupLabels[type] || markupLabels.percentage;
    document.getElementById('markupLabel').textContent = cfg.label;
    document.getElementById('markupUnit').textContent  = cfg.unit;
    document.getElementById('markupValue').max         = cfg.max;
    document.getElementById('markupValue').step        = type === 'percentage' ? '0.5' : '1';
}
// Init on load
updateMarkupUnit(document.querySelector('input[name=markup_type]:checked')?.value || 'percentage');
</script>
@endpush

@push('styles')
<style>
.markup-type-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.markup-type-tab input[type=radio] { display: none; }
.markup-type-tab span {
    display: inline-block;
    padding: 7px 14px;
    border-radius: 8px;
    border: 1.5px solid var(--border);
    font-size: .82rem;
    font-weight: 600;
    color: var(--muted);
    cursor: pointer;
    transition: all .2s;
    background: #fff;
}
.markup-type-tab input:checked + span {
    background: var(--accent);
    color: #fff;
    border-color: var(--accent);
}
.markup-type-tab span:hover {
    border-color: var(--accent);
    color: var(--accent);
}
</style>
@endpush
@endsection
