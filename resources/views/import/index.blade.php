@extends('layouts.app')
@section('title', 'استيراد بيانات الفنادق')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-upload"></i> استيراد ملف Excel / CSV</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('import.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">اسم الوجهة <span class="text-danger">*</span></label>
                        <input type="text" name="destination" class="form-control @error('destination') is-invalid @enderror"
                               value="{{ old('destination') }}" placeholder="مثال: شرم الشيخ، الغردقة" required>
                        @error('destination')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">الملف <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control @error('file') is-invalid @enderror"
                               accept=".xlsx,.xls,.csv" required>
                        @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">يقبل ملفات Excel (.xlsx, .xls) أو CSV</div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-cloud-upload"></i> استيراد البيانات
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header"><i class="bi bi-info-circle"></i> تنسيق الملف المطلوب</div>
            <div class="card-body">
                <p class="mb-2">يجب أن يكون الملف بالشكل التالي:</p>
                <table class="table table-sm table-bordered text-center">
                    <thead class="table-light">
                        <tr><th>A - اسم الفندق / من تاريخ</th><th>B - إلى تاريخ</th><th>C - SGL</th><th>D - DBL</th><th>E - TPL</th></tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="5" class="table-warning fw-bold">اسم الفندق ⭐⭐⭐⭐⭐</td></tr>
                        <tr><td>1/6/2025</td><td>30/6/2025</td><td>5000</td><td>7000</td><td>9500</td></tr>
                        <tr><td>1/7/2025</td><td>31/8/2025</td><td>6500</td><td>8500</td><td>12000</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
