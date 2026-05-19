@extends('layouts.app')
@section('title', 'إعدادات AI')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-cpu"></i> إعدادات Claude AI</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    مفتاح Claude API يُستخدم لمطابقة أسماء الفنادق تلقائياً عند استيراد ملفات جديدة،
                    وتحليل التغييرات في الأسعار.
                </p>

                <div class="alert alert-{{ $hasKey ? 'success' : 'warning' }}">
                    <i class="bi bi-{{ $hasKey ? 'check-circle' : 'exclamation-triangle' }}"></i>
                    {{ $hasKey ? 'مفتاح AI محفوظ وجاهز للاستخدام' : 'لا يوجد مفتاح AI - سيتم استخدام المطابقة التقليدية' }}
                </div>

                <form method="POST" action="{{ route('hotels.manage.settings.save') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Anthropic API Key</label>
                        <input type="password" name="anthropic_key" class="form-control"
                               placeholder="{{ $hasKey ? '••••••••••••••••••••• (محفوظ)' : 'sk-ant-...' }}">
                        <div class="form-text">
                            احصل على مفتاحك من
                            <a href="https://console.anthropic.com/" target="_blank">console.anthropic.com</a>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-save"></i> حفظ المفتاح
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
