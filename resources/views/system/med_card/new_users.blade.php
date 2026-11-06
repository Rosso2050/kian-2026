@extends('layouts.system.master')
@section('title',__('lang.medical_card'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">

@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.medical_card')</h4>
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
                    <form class="row" method="get">
                        <div class="col-lg-1 col-ms-1 col-sm-1 col-xs-2">
                            <label for="search">Search</label>
                        </div>
                        <div class="col-lg-9 col-ms-9 col-sm-9 col-xs-10">
                            <input name="search" id="search" class="form-control"
                                   placeholder="@lang('lang.search_by_name_ir_nid')"
                                   value="{{isset($_GET['search'])?$_GET['search']:''}}">
                        </div>
                        <div class="col-lg-1 col-ms-1 col-sm-1 col-xs-2">
                            <input class="btn btn-success" type="submit" value="Search">
                        </div>
                        @isset($_GET['search'])
                            <div class="col-lg-1 col-ms-1 col-sm-1 col-xs-2">
                                <a href="{{route('admin.med_card.new_users')}}"
                                   class="btn btn-danger">@lang('lang.cancel_search')</a>
                            </div>
                        @endisset

                    </form>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-ms-12 col-sm-12 col-xs-12">
                    @csrf


                    <div class="table-responsive">
                        <table class="table table-bordered table-bordered  ">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>@lang('lang.fullname')</th>
                                <th>@lang('lang.ir')</th>
                                <th>@lang('lang.order')</th>
                                <th>@lang('lang.datetime')</th>
                                <th>@lang('lang.actions')</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($data as $i=>$item)

                                <tr>
                                    <td>{{$i+1}}</td>
                                    <td><a target="_blank" href="{{route('users_admin.show',$item->user->ref_id)}}">{{$item->user->fullname}}</a></td>
                                    <td><a target="_blank" href="{{route('users_admin.show',$item->user->ref_id)}}">{{$item->user->ref_id}}</a></td>
                                    <?php $product = $item->order->products->where('has_medical_card',1)->first();?>
                                    <td>
                                        @if(!is_null($product))
                                            {{getDataOfLang($product->product_name)}}
                                        @endif
                                    </td>
                                    <td>{{$item->order->timestamp}}</td>
                                    <td>
                                        <a href="javascript:void(0);"
                                           onclick="medical_card_activate_inital({{$item->id}})"
                                           class="btn btn-dark">@lang('lang.activate')</a></td>

                                </tr>




                            @endforeach
                            </tbody>
                        </table>
                    </div>


                    <div class="box-footer">
                        {{$data->links()}}
                    </div>


                </div>

            </div>
        </div>
    </div>


@endsection

@section('scripts')






@endsection
