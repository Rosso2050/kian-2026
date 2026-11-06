@extends('layouts.system.master')
@section('title',__('lang.reports').'|'.__('lang.users').'|'.__('lang.expired').'|'.__('lang.pc'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
@endsection
@section('content')
    @include('layouts.system.alert')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">{{__('lang.reports').'|'.__('lang.users').'|'.__('lang.expired').'|'.__('lang.pc')}} </h3>
        </div>
        <div class="col-md-7 align-self-center text-right">

        </div>
    </div>


    <div class="card">
        <div class="card-body">

            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table" id="example">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>@lang('lang.ir')</th>
                                    <th>@lang('lang.fullname')</th>
                                    <th>@lang('lang.mobile')</th>
                                    <th>@lang('lang.amount')</th>
                                    <th>@lang('lang.category')</th>
                                    <th>@lang('lang.date')</th>
                                    <th>@lang('lang.refund')</th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($data as  $index=>$item)
                                    <tr class="odd">
                                        <td>{{$index+1}}</td>
                                        <td>{{$item->fromUser->ref_id}}</td>
                                        <td>{{$item->fromUser->fullname}}</td>
                                        <td>{{$item->fromUser->mobile}}</td>
                                        <td>{{$item->cashAmount}}</td>
                                        <td>{{getDataOfLang($item->Category->name)}}</td>
                                        <td>{{$item->timestamp}}</td>
                                        <td><a class="btn btn-danger" href="{{route('admin.reports.pc.users.refund',$item->id)}}" onclick="return confirm('sure ? تأكيد');">@lang('lang.refund')</a> </td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>

                        </div>
                        <!-- /.table-responsive -->
                    </div>
                </div>
                <!-- /.col-lg-6 (nested) -->

                <!-- /.col-lg-12 -->
            </div>
        </div>
    </div>


@endsection
@section('scripts')
    @include('layouts.system.modals.partials.dt_script')
    <script>
        $(document).ready(function () {
            $('#example').dataTable({
                sort: true,
                dom: 'Bfrtip',
                paging: false,
                "bSort": false,
            });

        });
    </script>

@endsection
