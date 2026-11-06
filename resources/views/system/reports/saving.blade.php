@extends('layouts.system.master')
@section('title',__('lang.Saving Report') )
@section('styles')


@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.Saving Report')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">

            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <form action="" class="clearfix">
                        <div class="form-group col-sm-1">
                            <label for="week">@lang('lang.Year')</label>
                        </div>

                        <div class="form-group col-sm-2">
                            <select name="year" id="year" class="form-control" onchange="form.submit()">
                                <option value=""> -- Select One --</option>
                                @for($x=2023; $x<=intval(date('Y'));$x++)
                                    <option <?= $year == $x ? 'selected' : '' ?>
                                            value="{{$x}}">{{$x}}</option>
                                @endfor
                            </select>

                        </div>

                    </form>
                    <div class="table-responsive">
                        <table class="table table-bordered  text-nowrap" id="example">
                            <thead>
                            <tr>
                                <th>@lang('lang.month')</th>
                                <th class="text-success">@lang('lang.sales')</th>
                                <th class="text-success">@lang('lang.Annual Renew')</th>
                                <th class="text-success">@lang('lang.expired pc')</th>
                                <th class="text-success">@lang('lang.Blocked Deducts')</th>
                                <th class="text-success">@lang('lang.Expired Deducts')</th>

                                <th class="text-danger">@lang('lang.commissions')</th>
                                <th class="text-danger">@lang('lang.pc')</th>
                                <th class="text-danger">@lang('lang.Expenses')</th>

                                <th>@lang('lang.profit')</th>
                            </tr>

                            </thead>
                            <tbody>

                            @foreach($months as  $data)
                                <tr class="odd">
                                    <td style="color: blue;">{{$data['month']}}</td>
                                    <td class="text-success">{{number_format($data['sales'])}}</td>
                                    <td class="text-success">{{number_format($data['annual_renew_fees'])}}</td>
                                    <td class="text-success">{{number_format($data['expired_pc'])}}</td>
                                    <td class="text-success">{{number_format($data['blocked_deducts'])}}</td>
                                    <td class="text-success">{{number_format($data['expired_accounts_deducts'])}}</td>
                                    <td class="text-danger">{{number_format($data['commissions'])}}</td>
                                    <td class="text-danger">{{number_format($data['released_pc'])}}</td>
                                    <td class="text-danger">{{number_format($data['expenses'])}}</td>
                                    <td><strong>{{number_format($data['profit'])}}</strong></td>

                                </tr>
                            @endforeach
                            <tr class="odd">
                                <td>@lang('lang.total')</td>
                                @foreach($total_arr as  $total)
<td style="font-size: 18px;font-weight: 700;">{{number_format($total)}}</td>
                                @endforeach
                            </tr>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>



@endsection

@section('scripts')

    <script src="{{url('/')}}/assets/node_modules/select2/dist/js/select2.full.min.js"></script>
    @include('layouts.system.modals.partials.dt_script')
    <script>

        $(document).ready(function () {
            $("#visit_from").datepicker({
                format: 'yyyy-mm-dd'
            });
            $("#visit_to").datepicker({
                format: 'yyyy-mm-dd'
            });

        });
    </script>



@endsection
