@extends('layouts.site.master')
@section('styles')
    <link href="{{ asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>

@endsection

@section('content')
    <section id="content">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{route('home')}}">@lang('lang.Home')</a></li>
                    <li class="active">@lang('lang.checks')</li>
                </ul>
            </div>
        </div>
        <div class="container">
            @include('layouts.system.alert')
            <div class="row">

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="dashboard-box-content">
                        <div class="col-sm-12" style="margin: 0;padding: 0;">


                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th scope="col">Week ID</th>
                                        <th>Checks</th>
                                        <th>Direct</th>
                                        <th>Total</th>
                                        <th>Week Date</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php if (count($weeks) > 0): $i = 1; ?>
                                    <?php foreach ($weeks as $week): ?>
                                    <?php


//                                        $next_week = $weeks[$week['name'] + 1];
                                        $user_checks = \App\Entities\Transaction::where('toId',$user->id)->where('type',5)->whereBetween('timestamp',[\Carbon\Carbon::parse($week['start_date'])->addHours(2),$week['end_date']])->sum('cashAmount');
//                                        $user_checks = getUserBinaryBetweenDates($user->id, $next_week['start_date'],  \Carbon\Carbon::parse($next_week['end_date'])->addHours(2));

                                    $user_direct = getUserDirectBetweenDates($user->id, $week['start_date'], $week['end_date']);
                                    $user_checks_cash = (int)$user_checks;
                                    $user_direct_cash = isset($user_direct->total_cash) ? (int)$user_direct->total_cash : 0;
                                    $total = $user_checks_cash + $user_direct_cash;
                                    $date = new DateTime($week['end_date']);
//                                    $date->add(new DateInterval('P1D'));

                                    if ($total == 0)
                                        continue;
                                    ?>
                                    <tr>
                                        <td><?= $week['id'] ?></td>
                                        <td><?= (int)$user_checks_cash ?></td>
                                        <td><?= (int)$user_direct_cash ?></td>
                                        <td><b><?= $total ?></b></td>
                                        <td><?= $date->format("d-m-Y"); ?></td>
                                        <td><a class="downloadCheck btn btn-primary text-white"
                                               data-week="<?= $week['id'] ?>"
                                               data-amount="<?= $total ?>"
                                               data-date="<?= $date->format("d    m    Y"); ?>"
                                               href="javascript:">Prepare Check</a></td>
                                    </tr>
                                    <?php $i++; endforeach; ?>
                                    <?php else: ?>
                                    <tr>
                                        <td>
                                            <p>
                                                You have no transactions
                                            </p>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <img src="/site/images/check.jpg" class="hide">
    <canvas id="cnv" class="hide" width="1381" height="651" style="width:1381px; height: 651px"></canvas>
@endsection
@section('scripts')
    <script>
        var weeklyEarning = true;
        var userFullname = '{!! $user->fullname !!}';
    </script>

@endsection