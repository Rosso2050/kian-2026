@extends('layouts.system.master')
@section('title',__('lang.activated_medical_card'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">

@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.activated_medical_card')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')
        @include('system.questions.modals')
        <div class="card-body">
            <h3 class="text-info">اذا اردت تغيير بيانات او صورة الكارت يجب ارجاع الكارت الى حالة جديد ثم ادخال الاسم
                والصورة مرة اخرى من قسم الكروت الجديدة</h3>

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
                                <a href="{{route('admin.med_card.activated_users')}}"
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
                                <th>@lang('lang.card_details')</th>
                                <th>@lang('lang.status')</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($data as $i=>$item)

                                <tr>
                                    <td>{{$i+1}}</td>
                                    <td>{{$item->user->fullname}}</td>
                                    <td>{{$item->user->ref_id}}</td>
                                    <?php $product = $item->order->products->where('has_medical_card',1)->first();?>
                                    <td>
                                        @if(!is_null($product))
                                            {{getDataOfLang($product->product_name)}}
                                        @endif
                                    </td>
                                    <td>{{$item->order->timestamp}}</td>
                                    <td>
                                        <b>{{$item->fullname}}</b>
                                        <a class="btn btn-primary text-white"
                                           onclick="show_img_modal('{{url('medical_cards/'.$item->photo)}}')"
                                           data-target="#show_question_file_modal">
                                            عرض الصورة </a>

                                    </td>
                                    <td>
                                        <form action="{{route('admin.med_card.change_status')}}" method="post"
                                              enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$item->id}}">
                                            <select style="font-weight: 700" class="form-control" name="status">
                                                @foreach(MedCardsStatus as $i=>$medCardsStatus)
                                                    <option value="{{$i}}" {{$item->status==$i?'selected':''}}>{{$medCardsStatus}}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit"
                                                    onclick="return confirm('تأكيـــد')">@lang('lang.submit')</button>
                                        </form>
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

            </div>
        </div>
    </div>


@endsection

@section('scripts')






@endsection
