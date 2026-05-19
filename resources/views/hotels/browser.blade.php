@extends('layouts.app')
@section('title', 'تصفح الفنادق')
@section('content')
{{-- Mobile filter toggle --}}
<button class="d-lg-none btn btn-outline-secondary w-100 mb-3" onclick="document.getElementById('filterSidebar').classList.toggle('d-none')" style="font-size:.88rem;font-weight:600">
    <i class="bi bi-funnel me-1"></i> تصفية النتائج
</button>

<div class="row g-4">

    {{-- ── Filter Sidebar ── --}}
    <div class="col-lg-3">
        <div class="filter-card d-none d-lg-block" id="filterSidebar">
            {{-- Search --}}
            <div class="mb-4">
                <input type="text" id="searchInput" class="form-control" placeholder="ابحث عن فندق..." value="{{ request('q') }}">
            </div>

            {{-- Destinations --}}
            <h6>الوجهة</h6>
            <button class="filter-btn {{ !request('dest') ? 'active' : '' }}" onclick="setFilter('dest','')">
                <span class="count">{{ $totalHotels }}</span> الكل
            </button>
            @foreach($destinations as $d)
            <button class="filter-btn {{ request('dest') == $d->id ? 'active' : '' }}" onclick="setFilter('dest','{{ $d->id }}')">
                <span class="count">{{ $d->hotels_count }}</span>
                {{ $d->name }}
            </button>
            @endforeach

            <hr style="border-color:var(--border);margin:14px 0">

            {{-- Chains --}}
            <h6>مجموعات الفنادق</h6>
            <button class="filter-btn {{ !request('chain') ? 'active' : '' }}" onclick="setFilter('chain','')">
                <span class="count">{{ $totalHotels }}</span> الكل
            </button>
            @foreach($chains as $c)
            <button class="filter-btn {{ request('chain') == $c->id ? 'active' : '' }}" onclick="setFilter('chain','{{ $c->id }}')">
                <span class="count">{{ $c->hotels_count }}</span>
                {{ $c->name }}
            </button>
            @endforeach

            <hr style="border-color:var(--border);margin:14px 0">

            {{-- Stars --}}
            <h6>التصنيف</h6>
            @foreach([5,4,3] as $s)
            <button class="filter-btn {{ request('stars') == $s ? 'active' : '' }}" onclick="setFilter('stars','{{ $s }}')">
                @for($i=0;$i<$s;$i++)<i class="bi bi-star-fill" style="color:var(--gold);font-size:.7rem"></i>@endfor
            </button>
            @endforeach
        </div>
    </div>

    {{-- ── Hotel Grid ── --}}
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="section-title">
                <i class="bi bi-building text-primary"></i>
                الفنادق
                <span class="tag tag-blue ms-2">{{ $hotels->total() }} فندق</span>
            </div>
            <div class="d-flex gap-2">
                @if(request('dest') || request('chain') || request('stars'))
                <a href="{{ route('hotels.browser') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x"></i> مسح الفلاتر
                </a>
                @endif
                <a href="{{ route('quotes.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus"></i> عرض سعر جديد
                </a>
            </div>
        </div>

        @if($hotels->isEmpty())
        <div class="empty-state">
            <i class="bi bi-building"></i>
            <p>لا توجد فنادق تطابق الفلاتر المختارة</p>
        </div>
        @else
        <div class="row g-3" id="hotelsGrid">
            @foreach($hotels as $hotel)
            <div class="col-md-6 col-xl-4 hotel-item">
                <div class="hotel-card h-100">
                    <div style="position:relative">
                        <img src="{{ $hotel->image_url ?: 'https://placehold.co/400x170/'.(substr(md5($hotel->name),0,6)).'/white?text='.urlencode($hotel->name) }}"
                             class="hotel-card-img" alt="{{ $hotel->name }}"
                             onerror="this.src='https://placehold.co/400x170/1e3a5f/white?text=Hotel'">
                        @if($hotel->chain)
                        <span style="position:absolute;top:10px;right:10px"
                              class="tag {{ str_contains($hotel->chain->name,'Sunrise')?'tag-yellow':(str_contains($hotel->chain->name,'Pickalbatros')?'tag-blue':'tag-gray') }}">
                            {{ $hotel->chain->name }}
                        </span>
                        @endif
                        @if($hotel->meal_plan)
                        <span style="position:absolute;bottom:10px;left:10px" class="tag tag-green">
                            {{ Str::limit($hotel->meal_plan, 12) }}
                        </span>
                        @endif
                    </div>
                    <div class="hotel-card-body">
                        <div class="hotel-name">{{ $hotel->name }}</div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="stars">
                                @for($i=0;$i<$hotel->stars;$i++)<i class="bi bi-star-fill"></i>@endfor
                                @for($i=$hotel->stars;$i<5;$i++)<i class="bi bi-star text-muted" style="font-size:.75rem"></i>@endfor
                            </div>
                            <span class="tag tag-gray" style="font-size:.68rem">{{ $hotel->destination->name }}</span>
                        </div>
                        @php
                            $minPrice = $hotel->pricingPeriods->min('dbl_price');
                        @endphp
                        @if($minPrice > 0)
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="price-from">يبدأ من</div>
                                <div><span class="price-num">{{ number_format($minPrice) }}</span> <small class="text-muted">ج/ليلة DBL</small></div>
                            </div>
                            <a href="{{ route('quotes.create', ['hotel_id' => $hotel->id]) }}"
                               class="btn btn-primary btn-sm">
                                <i class="bi bi-calculator"></i> احسب
                            </a>
                        </div>
                        @else
                        <div class="text-muted small">أسعار قيد التحديث</div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-3">{{ $hotels->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function setFilter(key, val) {
    const url = new URL(window.location.href);
    if (val) url.searchParams.set(key, val);
    else url.searchParams.delete(key);
    window.location.href = url.toString();
}

let searchTimer;
document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        const url = new URL(window.location.href);
        if (this.value) url.searchParams.set('q', this.value);
        else url.searchParams.delete('q');
        window.location.href = url.toString();
    }, 400);
});
</script>
@endpush
@endsection
