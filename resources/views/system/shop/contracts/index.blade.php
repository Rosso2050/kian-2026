@extends('layouts.system.master')
@section('title',__('lang.contract'))
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.contract')</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">

        </div>
    </div>


    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.contract')</h4>
        </div>
        <div class="card-body">
            @include('layouts.system.alert')
            <div class="row">
                &nbsp;
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="table-responsive">
                        <table class="table table-bordered" id="example">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>@lang('lang.user')</th>
                                <th>@lang('lang.date')</th>
                                <th>@lang('lang.print')</th>
                                <th>@lang('lang.send')</th>
                                <th>@lang('lang.receive')[@lang('lang.photo')]</th>
                                <th>@lang('lang.actions')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($data as  $index=>$item)
                                <tr class="odd">
                                    <td>{{$index+1}}</td>
                                    <td>{{$item->User->fullname.' ['.$item->User->ref_id.']'}}</td>
                                    <td>{{$item->created_at}}</td>
                                    <td>

                                        <form action="{{route('admin.contracts.print')}}"
                                              method="post">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$item->id}}">
                                            <input {{!is_null($item->print)?'checked':''}} type="checkbox"
                                                   value="{{date('Y-m-d')}}" name="print"
                                                   id="print{{$item->id}}"
                                                   class="form-control-sm">
                                            <small style="vertical-align: middle"
                                                   for="print{{$item->id}}"> @lang('lang.print') {{!is_null($item->print)?__('lang.on').$item->print:''}}</small>
                                            <br>
                                            <input class="btn-sm btn-primary" type="submit">
                                        </form>
                                    </td>
                                    <td>

                                        <form action="{{route('admin.contracts.send')}}"
                                              method="post">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$item->id}}">
                                            <input {{!is_null($item->send)?'checked':''}} type="checkbox"
                                                   value="{{date('Y-m-d')}}" name="send"
                                                   id="send{{$item->id}}"
                                                   class="form-control-sm">
                                            <small style="vertical-align: middle"
                                                   for="send{{$item->id}}"> @lang('lang.send') {{!is_null($item->send)?__('lang.on').$item->send:''}}</small>
                                            <br>
                                            <input class="btn-sm btn-primary" type="submit">
                                        </form>
                                    </td>
                                    <td>
                                        @if($item->file)
                                            <img src="{{url('contracts/'.$item->file)}}"
                                                 style="width: 50px"
                                                 onclick="enlarge_img('{{url('contracts/'.$item->file)}}')">
                                        @else
                                            <form action="{{route('admin.contracts.file')}}"
                                                  method="post" enctype="multipart/form-data">
                                                @csrf
                                                <input type="hidden" name="id"
                                                       value="{{$item->id}}">
                                                <small for="file{{$item->id}}">@lang('lang.photo')</small>
                                                <input type="file" name="file" style="width: 10vw;">

                                                <input class="btn-sm btn-primary" type="submit">
                                            </form>
                                        @endif
                                    </td>
                                    <td><a target="_blank" class="btn btn-warning"
                                           href="{{route('shop.orders.show',$item->id)}}">@lang('lang.show') @lang('lang.order')</a>
                                    </td>


                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                    </div>

                    <div class="box-footer">
                        {{$data->links()}}
                    </div>

                </div>
                <!-- /.panel-body -->

                <!-- /.col-lg-12 -->
            </div>
        </div>
    </div>


@endsection
@section('scripts')
    @include('layouts.system.modals.partials.dt_script')
    <script>
        $(document).ready(function () {
            hide_menu();
            $('#example').dataTable({
                sort: true,
                dom: 'Bfrtip',
                "pageLength": 25,
                "bSort": false,
            });
            $("#permissions").select2({placeholder: 'Select One Or More'});
            $("#clinic_ids").select2({placeholder: 'Select One Or More'});
            $("#nationality_id").select2({placeholder: 'Select One'});
            $("#position_id").select2({placeholder: 'Select One'});
            $("#class_id").select2({placeholder: 'Select One'});
            $("#nationality_id").select2({placeholder: 'Select One'});
        });
    </script>

@endsection
