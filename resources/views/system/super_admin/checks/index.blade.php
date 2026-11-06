@extends('layouts.system.master')
@section('title', __('lang.checks'))


@section('content')


    <section class="content">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor">@lang('lang.Release Checks')</h3>
            </div>
            <div class="col-md-7 align-self-center text-right">

            </div>
        </div>
        @include('layouts.system.alert')
        <div class="card">
            <div class="card-header">
                <h4>@lang('lang.Release Checks')</h4>
                <div class="bg-danger text-white  btn-block text-center" role="alert">
                    <i class="fa fa-exclamation-triangle"></i> @lang('lang.This action is irreversible!')
                </div>
            </div>
            <div class="card-body">
                <div class="callout callout-warning">
                    <ul>
                        <li><strong>@lang('lang.Date on server'):</strong> {{\Carbon\Carbon::now()}}  </li>
                        @if($week)
                            <li><strong>@lang('lang.Week ID'):</strong> {{$week->name}}</li>
                            <li><strong>@lang('lang.Start Date'):</strong> {{date($week->start_date)}}</li>
                            <li><strong>@lang('lang.Expected End Date'):</strong> {{date($week->end_date)}}</li>
                        @else
                            <li><strong>@lang('lang.Week ID'):</strong> -</li>
                            <li class="text-danger"><strong>@lang('lang.Warning'):</strong> لا يوجد أي أسابيع مسجلة حتى الآن.</li>
                        @endif
                    </ul>
                    @if($week)
                        <form method="post" action="{{route('super_admin.checks.release')}}" class="confirm">
                            @csrf
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-warning">@lang('lang.Release Checks and End Week!')</button>
                            </div>
                        </form>
                    @endif
                </div>

                <div class="mt-4">
                    <h4>Expected Commissions</h4>
                    @if(isset($expectedRows) && $expectedRows->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Node</th>
                                    <th>Plan</th>
                                    <th>BV L</th>
                                    <th>BV R</th>
                                    <th>BV Balance</th>
                                    <th>Checks</th>
                                    <th>@lang('lang.binary_check_amount')</th>
                                    <th>E-Money</th>
                                    <th>Cash</th>
                                    <th>Cycle</th>
                                    <th>Flash</th>
                                    <th>MaxOut</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($expectedRows as $row)
                                    <tr>
                                        <td>
                                            {{$row['ref_id']}} - {{$row['fullname']}}<br>
                                            <small>{{$row['mobile']}}</small>
                                        </td>
                                        <td>#{{$row['node_id']}} ({{sprintf('%03d', $row['node_name'])}})</td>
                                        <td>{{$row['plan']}}</td>
                                        <td>{{$row['bv_left']}}</td>
                                        <td>{{$row['bv_right']}}</td>
                                        <td>{{$row['bv_balance']}}</td>
                                        <td>{{$row['checks_to_send']}}</td>
                                        <td>{{ format_binary_check_amount($row['check_amount'] ?? 0) }}</td>
                                        <td>{{$row['em_checks']}}</td>
                                        <td>{{$row['em_cash']}}</td>
                                        <td>{{$row['cycle_checks']}}</td>
                                        <td>{{$row['flash_checks']}}</td>
                                        <td>{{$row['hit_maxout'] ? 'YES' : '-'}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <th colspan="6">Totals</th>
                                    <th>{{ $expectedTotals['checks'] ?? 0 }}</th>
                                    <th></th>
                                    <th>{{ $expectedTotals['em_checks'] ?? 0 }}</th>
                                    <th>{{ $expectedTotals['cash'] ?? 0 }}</th>
                                    <th>{{ $expectedTotals['cycle'] ?? 0 }}</th>
                                    <th>{{ $expectedTotals['flash'] ?? 0 }}</th>
                                    <th></th>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">No expected commissions right now.</div>
                    @endif
                </div>
            </div>
        </div>

    </section>

@endsection
@section('scripts')
    <script>
        $('.confirm').on("submit", function () {
            return confirm('do you want to do this?');
        });

    </script>
@endsection
