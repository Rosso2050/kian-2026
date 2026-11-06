@extends('layouts.system.master')

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">سحب العمولات</h4>
        </div>
        <div class="col-md-7 align-self-center text-right"></div>
    </div>

    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0"><i class="fa fa-filter"></i> فلاتر البحث المتقدمة</h5>
                        </div>
                        <div class="card-body">
                            <form method="get" class="" id="withdraw-filter-form">
                                <div class="row">
                                    <div class="col-md-3 col-sm-6">
                                        <label for="date_from">@lang('lang.From')</label>
                                        <input type="date" name="date_from" value="{{request('date_from')}}"
                                               class="form-control" id="date_from">
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <label for="date_to">@lang('lang.To')</label>
                                        <input type="date" name="date_to" value="{{request('date_to')}}"
                                               class="form-control" id="date_to">
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <label>@lang('lang.IR')</label>
                                        <input type="text" name="user_ref_id" value="{{request('user_ref_id')}}"
                                               class="form-control" placeholder="ref_id">
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <label>@lang('lang.user name')</label>
                                        <input type="text" name="user_fullname" value="{{request('user_fullname')}}"
                                               class="form-control" placeholder="fullname">
                                    </div>
                                </div>
                                <div class="row" style="margin-top:10px;">
                                    <div class="col-md-3 col-sm-6">
                                        <label>@lang('lang.status')</label>
                                        @php($selectedStatus = request()->has('status') ? request('status') : '0')
                                        <select name="status" class="form-control">
                                            <option value="" {{$selectedStatus===''?'selected':''}}>الكل</option>
                                            <option value="0" {{$selectedStatus==='0'?'selected':''}}>قيد المراجعة
                                            </option>
                                            <option value="1" {{$selectedStatus==='1'?'selected':''}}>تم الموافقة
                                            </option>
                                            <option value="2" {{$selectedStatus==='2'?'selected':''}}>مرفوض</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <label>@lang('lang.paymentway')</label>
                                        <select name="paymentway" class="form-control">
                                            <option value="">الكل</option>
                                            <option value="bank" {{request('paymentway')==='bank'?'selected':''}}>بنك
                                            </option>
                                            <option
                                                value="vodafone cash" {{request('paymentway')==='vodafone cash'?'selected':''}}>
                                                فودافون كاش
                                            </option>
                                            <option
                                                value="etisalat cash" {{request('paymentway')==='etisalat cash'?'selected':''}}>
                                                اتصالات كاش
                                            </option>
                                            <option
                                                value="orange cash" {{request('paymentway')==='orange cash'?'selected':''}}>
                                                اورنج كاش
                                            </option>
                                            <option value="we cash" {{request('paymentway')==='we cash'?'selected':''}}>
                                                WE كاش
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <label>@lang('lang.sort By')</label>
                                        <select name="sort_by" class="form-control">
                                            @php($sort_by = request('sort_by','created_at'))
                                            <option value="created_at" {{$sort_by==='created_at'?'selected':''}}>تاريخ
                                                الإنشاء
                                            </option>
                                            <option value="cashAmount" {{$sort_by==='cashAmount'?'selected':''}}>
                                                القيمة
                                            </option>
                                            <option value="status" {{$sort_by==='status'?'selected':''}}>الحالة</option>
                                            <option value="paymentway" {{$sort_by==='paymentway'?'selected':''}}>طريقة
                                                الدفع
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <label>@lang('lang.Sort Dir.')</label>
                                        @php($sort_dir = request('sort_dir','desc'))
                                        <select name="sort_dir" class="form-control">
                                            <option value="desc" {{$sort_dir==='desc'?'selected':''}}>تنازلي</option>
                                            <option value="asc" {{$sort_dir==='asc'?'selected':''}}>تصاعدي</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row" style="margin-top:10px;">
                                    <div class="col-md-3 col-sm-6">
                                        <label>@lang('lang.pagination')</label>
                                        <input type="number" min="10" max="300" step="10" name="per_page"
                                               value="{{request('per_page',100)}}" class="form-control">
                                    </div>
                                    <div class="col-md-9 col-sm-6" style="display:flex;align-items:flex-end;gap:8px;">
                                        <button type="submit" class="btn btn-primary"><i
                                                class="fa fa-search"></i> @lang('lang.search')</button>
                                        <a href="{{route('admin.withdraws')}}" class="btn btn-warning"><i
                                                class="fa fa-refresh"></i> @lang('lang.reset')</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
            <tr>
                <th>#</th>
                <th>@lang('lang.datetime')</th>
                <th>@lang('lang.user')</th>
                <th>@lang('lang.amount')</th>
                <th>@lang('lang.paymentway')</th>
                <th>@lang('lang.payment_no')</th>
                <th>@lang('lang.status')</th>
                <th>@lang('lang.photo')</th>
                <th>@lang('lang.actions')</th>
            </tr>
            </thead>
            <tbody>
            @foreach($data as $row)
                <tr>
                    <td>{{$row->id}}</td>
                    <td>{{$row->created_at}}</td>
                    <td>{{$row->user->fullname.' [ '.$row->user->ref_id.' ]' ?? $row->user_id}}</td>
                    <td>{{$row->cashAmount}}</td>
                    <td>{{$row->paymentway}}</td>
                    <td>{{$row->payment_number}}</td>
                    <td>
                        @if($row->status==0)
                            قيد المراجعة
                        @elseif($row->status==1)
                            تم الموافقة
                        @else
                            مرفوض
                        @endif
                    </td>
                    <td>
                        @if($row->attach)
                            <a href="{{asset('withdraws/'.$row->attach)}}" target="_blank">عرض</a>
                        @endif
                    </td>
                    <td>
                        @if($row->status==0)
                            <form method="post" action="{{route('admin.withdraws.approve',$row->id)}}"
                                  enctype="multipart/form-data" style="display:inline-block">
                                @csrf
                                <input type="file" name="attach" required>
                                <button type="submit" class="btn btn-success btn-sm">موافقة</button>
                            </form>
                            <form method="post" action="{{route('admin.withdraws.refuse',$row->id)}}"
                                  style="display:inline-block;margin-left:5px;">
                                @csrf
                                <input type="text" name="refuse_reason" placeholder="سبب الرفض" class="form-control"
                                       style="display:inline-block;width:auto;">
                                <button type="submit" class="btn btn-danger btn-sm">رفض</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center">{{$data->appends(request()->query())->links()}}</div>
    </div>
@endsection
