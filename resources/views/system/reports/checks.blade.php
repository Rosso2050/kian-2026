@extends('layouts.system.master')
@section('title',__('lang.Checks Report') )
@section('styles')


@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.Checks Report')</h4>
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
                        <div class="form-group col-sm-2">
                            <label for="week">Week</label>
                        </div>
                        <div class="form-group col-sm-10">
                            <select name="week_id" id="week" class="form-control" onchange="form.submit()">
                                <option value=""> -- Select One --</option>
                                <?php foreach ($weeks as $week): ?>
                                <option <?= $week['id'] == $current_week['id'] ? 'selected' : '' ?>
                                        value="<?= $week['id'] ?>">Week <?= $week['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-bordered text-nowrap" id="example">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>@lang('lang.ir')</th>
                                <th>@lang('lang.fullname')</th>
                                <th>@lang('lang.join_date')</th>
                                <th>@lang('lang.checks this week')</th>
                                <th>@lang('lang.total_checks')</th>
                                <th>@lang('lang.week_sales')</th>
                                <th>@lang('lang.week_cv')</th>
                                <th>@lang('lang.team')</th>

                            </tr>
                            </thead>
                            <tbody>
                            @foreach($users_has_checks as  $key=>$item)
                                <tr class="odd">
                                    <td>{{$key+1}}</td>
                                    <td>{{$item->ref_id}}</td>
                                    <td>{{$item->fullname}}</td>
                                    <td>{{$item->timestamp}}</td>
                                    <td>{{$item->userChecksWeek}}</td>
                                    <td>{{$item->userAllChecks}}</td>
                                    <td>{{$item->user_sales[0]->total_cash}}</td>
                                    <td>{{$item->user_sales[0]->total_bv}}</td>
                                    <td>{{$item->team}}</td>

                                </tr>
                            @endforeach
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
