@extends('layouts.app')
@section('title', 'تعديل - ' . $hotel->name)
@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="bi bi-pencil"></i> تعديل بيانات الفندق</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('hotels.manage.update', $hotel) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-bold">اسم الفندق</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $hotel->name) }}" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">الوجهة</label>
                            <select name="destination_id" class="form-select" required>
                                @foreach($destinations as $d)
                                    <option value="{{ $d->id }}" {{ $hotel->destination_id == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">النجوم</label>
                            <select name="stars" class="form-select">
                                @for($i=0;$i<=5;$i++)
                                    <option value="{{ $i }}" {{ $hotel->stars == $i ? 'selected' : '' }}>
                                        {{ $i == 0 ? 'غير محدد' : $i . ' ★' }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">الوجبات</label>
                            <select name="meal_plan" class="form-select">
                                <option value="">—</option>
                                @foreach(['Soft All Inclusive','Hard All Inclusive','Bed & Breakfast','Room Only'] as $m)
                                    <option {{ $hotel->meal_plan === $m ? 'selected' : '' }}>{{ $m }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">ملاحظات</label>
                        <input type="text" name="notes" class="form-control" value="{{ old('notes', $hotel->notes) }}">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning flex-grow-1">حفظ التغييرات</button>
                        <a href="{{ route('hotels.manage.show', $hotel) }}" class="btn btn-outline-secondary">إلغاء</a>
                    </div>
                </form>

                <hr>
                <form method="POST" action="{{ route('hotels.manage.destroy', $hotel) }}"
                      onsubmit="return confirm('هل تريد حذف الفندق نهائياً؟')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-trash"></i> حذف الفندق نهائياً
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
