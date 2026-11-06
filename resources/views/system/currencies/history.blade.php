@extends('layouts.system.master')
@section('title', 'سجل أسعار الصرف: ' . $currency->name_ar)

@section('content')
<div class="container-fluid">
    @include('layouts.system.alert')

    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="font-weight-bold text-dark mb-1">
                    <i class="fa fa-history text-primary mr-2"></i> سجل تغير أسعار الصرف: {{ $currency->name_ar }} ({{ $currency->code }})
                </h3>
                <p class="text-muted mb-0">تاريخ التغيرات السابقة في سعر الصرف، والمستخدم الذي قام بالتعديل وسبب التحديث.</p>
            </div>
            <div>
                <a href="{{ route('admin.currencies.index') }}" class="btn btn-outline-secondary">
                    <i class="fa fa-arrow-right mr-1"></i> العودة للعملات
                </a>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-lg">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 text-center" style="width: 50px;">#</th>
                        <th class="py-3">سعر الصرف (لكل 1 {{ $currency->code }})</th>
                        <th class="py-3">تاريخ التطبيق</th>
                        <th class="py-3">المشرف المسؤول</th>
                        <th class="py-3">ملاحظات وسبب التغيير</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $record)
                    <tr>
                        <td class="text-center text-muted font-weight-bold">{{ $loop->iteration }}</td>
                        <td>
                            <span class="font-weight-bold text-success" style="font-size: 1.1rem;">
                                {{ number_format($record->rate_to_egp, 6) }} ج.م
                            </span>
                        </td>
                        <td>
                            <div>{{ $record->created_at->format('Y-m-d H:i:s') }}</div>
                            <small class="text-muted">{{ $record->created_at->diffForHumans() }}</small>
                        </td>
                        <td>
                            @if($record->recordedBy)
                                <span class="font-weight-bold">{{ $record->recordedBy->fullname ?: $record->recordedBy->email }}</span>
                            @else
                                <span class="text-muted">النظام (System Seed)</span>
                            @endif
                        </td>
                        <td>
                            {{ $record->notes ?: '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            لا يوجد سجل سابق لتغيرات سعر الصرف لهذه العملة.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($history->hasPages())
        <div class="card-footer bg-white py-3 border-0">
            {{ $history->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
