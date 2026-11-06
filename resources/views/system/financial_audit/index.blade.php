@extends('layouts.system.master')
@section('title', 'سجل التدقيق المالي Audit Trail')

@section('content')
<div class="container-fluid">
    @include('layouts.system.alert')

    {{-- Page Header --}}
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h3 class="text-themecolor mb-0 font-weight-bold">
                <i class="fa fa-history text-primary mr-1"></i> سجل التدقيق المالي (Financial Audit Trail)
            </h3>
            <p class="text-muted small mb-0">سجل محاسبي وتدقيقي موحد لجميع الحركات المالية والعمولات والتوازن والاستردادات متعددة العملات والدول</p>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <span class="badge badge-light border p-2">
                <i class="fa fa-shield text-success mr-1"></i> سجل تدقيقي غير قابل للتعديل (Immutable)
            </span>
        </div>
    </div>

    {{-- Summary KPIs --}}
    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-lg mb-3">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-light-primary text-primary p-3 mr-3">
                            <i class="fa fa-calculator fa-2x"></i>
                        </div>
                        <div>
                            <div class="text-muted small">إجمالي المعادل المحاسبي المركزي</div>
                            <h4 class="font-weight-bold mb-0 text-primary">{{ number_format($totalEgpEquivalent, 2) }} ج.م</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-lg mb-3">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-light-success text-success p-3 mr-3">
                            <i class="fa fa-sitemap fa-2x"></i>
                        </div>
                        <div>
                            <div class="text-muted small">إجمالي نقاط BV الموحدة عالمياً</div>
                            <h4 class="font-weight-bold mb-0 text-success">{{ number_format($totalBv, 2) }} BV</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-lg mb-3">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-light-info text-info p-3 mr-3">
                            <i class="fa fa-list-ol fa-2x"></i>
                        </div>
                        <div>
                            <div class="text-muted small">إجمالي السجلات المفحوصة</div>
                            <h4 class="font-weight-bold mb-0 text-dark">{{ number_format($records->total()) }} حركة</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters Card --}}
    <div class="card border-0 shadow-sm rounded-lg mb-4">
        <div class="card-header bg-white py-3 border-0">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fa fa-filter text-muted mr-1"></i> تصفية وبحث في السجل المالي
            </h5>
        </div>
        <div class="card-body p-3 bg-light rounded-bottom">
            <form action="{{ route('admin.financial_audit.index') }}" method="GET" class="form-row align-items-end">
                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold">بحث عام (كود الحركة، العضو، الإحالة):</label>
                    <input type="text" name="search" class="form-control" placeholder="FAT-..., اسم أو كود العضو" value="{{ request('search') }}">
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">نوع الحركة:</label>
                    <select name="type" class="form-control">
                        <option value="">-- كل الأنواع --</option>
                        <option value="direct_commission" {{ request('type') == 'direct_commission' ? 'selected' : '' }}>عمولة مباشرة (Direct Commission)</option>
                        <option value="binary_check" {{ request('type') == 'binary_check' ? 'selected' : '' }}>شيك توازن ثنائي (Binary Check)</option>
                        <option value="package_purchase" {{ request('type') == 'package_purchase' ? 'selected' : '' }}>شراء باقة (Package Purchase)</option>
                        <option value="bv_credit" {{ request('type') == 'bv_credit' ? 'selected' : '' }}>إضافة نقاط BV موحدة</option>
                        <option value="refund_reversal" {{ request('type') == 'refund_reversal' ? 'selected' : '' }}>عكس استرداد (Refund Reversal)</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">مجموعة الدول:</label>
                    <select name="group_id" class="form-control">
                        <option value="">-- كل الأسواق --</option>
                        @foreach($groups as $g)
                            <option value="{{ $g->id }}" {{ request('group_id') == $g->id ? 'selected' : '' }}>{{ $g->name_ar }} ({{ $g->effective_currency_code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1 mb-2">
                    <label class="small font-weight-bold">الحالة:</label>
                    <select name="status" class="form-control">
                        <option value="">الكل</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>مكتملة</option>
                        <option value="reversed" {{ request('status') == 'reversed' ? 'selected' : '' }}>معكوسة</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">من تاريخ:</label>
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-search mr-1"></i> تصفية</button>
                    <a href="{{ route('admin.financial_audit.index') }}" class="btn btn-outline-secondary btn-block mt-1">إلغاء التصفية</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Audit Records Table --}}
    <div class="card border-0 shadow-sm rounded-lg">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="thead-light">
                        <tr>
                            <th>مرجع الحركة</th>
                            <th>التاريخ والمصدر</th>
                            <th>العضو المستفيد</th>
                            <th>السوق / الدولة</th>
                            <th>نوع الحركة</th>
                            <th class="text-right">المبلغ الأصلي</th>
                            <th class="text-center">سعر الصرف المسجل</th>
                            <th class="text-right bg-light">المعادل (EGP)</th>
                            <th class="text-center">نقاط BV</th>
                            <th class="text-center">الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $row)
                            <tr>
                                <td>
                                    <code class="font-weight-bold text-dark">{{ $row->transaction_ref }}</code>
                                    @if($row->related_audit_id)
                                        <div class="small text-danger">
                                            <i class="fa fa-link mr-1"></i> مرتبط بـ #{{ $row->related_audit_id }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $row->created_at->format('Y-m-d H:i') }}</div>
                                    <span class="badge badge-light border small text-muted">
                                        <i class="fa fa-cog mr-1"></i> {{ $row->execution_source }}
                                    </span>
                                </td>
                                <td>
                                    @if($row->beneficiary)
                                        <div class="font-weight-bold text-dark">{{ $row->beneficiary->fullname }}</div>
                                        <small class="text-muted">كود: <code>{{ $row->beneficiary->ref_id }}</code></small>
                                    @else
                                        <span class="text-muted">النظام المركزي</span>
                                    @endif
                                </td>
                                <td>
                                    @if($row->countryGroup)
                                        <span class="badge badge-info p-1">{{ $row->countryGroup->name_ar }}</span>
                                    @else
                                        <span class="badge badge-light border">مصر (الافتراضي)</span>
                                    @endif
                                </td>
                                <td>
                                    @if($row->transaction_type == 'direct_commission')
                                        <span class="badge badge-success px-2 py-1"><i class="fa fa-handshake-o mr-1"></i> عمولة مباشرة</span>
                                    @elseif($row->transaction_type == 'binary_check')
                                        <span class="badge badge-primary px-2 py-1"><i class="fa fa-check-circle mr-1"></i> شيك توازن</span>
                                    @elseif($row->transaction_type == 'package_purchase')
                                        <span class="badge badge-dark px-2 py-1"><i class="fa fa-shopping-bag mr-1"></i> شراء باقة</span>
                                    @elseif(strpos($row->transaction_type, 'reversal') !== false)
                                        <span class="badge badge-danger px-2 py-1"><i class="fa fa-undo mr-1"></i> عكس / استرداد</span>
                                    @else
                                        <span class="badge badge-secondary px-2 py-1">{{ $row->transaction_type }}</span>
                                    @endif
                                </td>
                                <td class="text-right font-weight-bold">
                                    @if($row->original_amount != 0)
                                        <span class="{{ $row->original_amount < 0 ? 'text-danger' : 'text-dark' }}">
                                            {{ number_format($row->original_amount, 2) }} {{ $row->original_currency }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center font-weight-bold">
                                    @if($row->exchange_rate !== null)
                                        <code class="text-dark">{{ number_format($row->exchange_rate, 4) }}</code>
                                    @else
                                        <span class="text-muted small" title="حركة غير نقدية">-</span>
                                    @endif
                                </td>
                                <td class="text-right font-weight-bold bg-light">
                                    @if($row->egp_amount !== null)
                                        <span class="{{ $row->egp_amount < 0 ? 'text-danger' : 'text-primary' }}" style="font-size: 1.05rem;">
                                            {{ number_format($row->egp_amount, 2) }} ج.م
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($row->bv_points != 0)
                                        <span class="badge badge-success px-2 py-1 font-weight-bold">{{ number_format($row->bv_points, 2) }} BV</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($row->status == 'completed')
                                        <span class="badge badge-success px-2 py-1"><i class="fa fa-check mr-1"></i> مؤكدة</span>
                                    @elseif($row->status == 'reversed')
                                        <span class="badge badge-warning px-2 py-1 text-dark"><i class="fa fa-undo mr-1"></i> معكوسة</span>
                                    @else
                                        <span class="badge badge-secondary px-2 py-1">{{ $row->status }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="fa fa-info-circle fa-2x mb-2 text-info"></i>
                                    <p class="mb-0">لا توجد حركات تدقيق مالي مسجلة وفق شروط البحث الحالية.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($records->hasPages())
                <div class="p-3 border-top d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        عرض {{ $records->firstItem() }} إلى {{ $records->lastItem() }} من إجمالي {{ $records->total() }} حركة
                    </div>
                    {{ $records->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
