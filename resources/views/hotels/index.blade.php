@extends('layouts.app')
@section('title', 'الفنادق')
@section('content')
<h4 class="mb-4"><i class="bi bi-building"></i> الفنادق المتاحة</h4>

@forelse($destinations as $destination)
    <h5 class="text-primary mt-4 mb-3"><i class="bi bi-geo-alt"></i> {{ $destination->name }}</h5>
    <div class="row">
        @foreach($destination->hotels as $hotel)
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-title">{{ $hotel->name }}</h6>
                    <div class="text-warning mb-1">
                        @for($i=0;$i<$hotel->stars;$i++)⭐@endfor
                    </div>
                    @if($hotel->meal_plan)
                        <span class="badge bg-success">{{ $hotel->meal_plan }}</span>
                    @endif
                    <div class="mt-2 text-muted small">
                        {{ $hotel->pricingPeriods()->count() }} فترة أسعار
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@empty
    <div class="alert alert-info">لا توجد فنادق. <a href="{{ route('import.index') }}">استورد ملف Excel</a> أولاً.</div>
@endforelse
@endsection
