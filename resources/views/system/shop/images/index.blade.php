@extends('layouts.system.master')
@section('title',__('lang.images') .' | '. __('lang.'.GalleryTypes[$gallery_id]) .' | '. __('lang.Add_New'))
@section('styles')
    <link type="text/css" rel="stylesheet" href="{{url('system')}}/uploader/dist/image-uploader.min.css">
@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.images')</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">

        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.images') | @lang('lang.'.GalleryTypes[$gallery_id]) | @lang('lang.Add_New') </h4>
        </div>
        <div class="card-body">
            <div class="row">
                &nbsp;
            </div>
            <!-- /.row -->

            <div class="panel panel-default">
                @include('layouts.system.alert')
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                            <form role="form" method="post" action="{{route('admin.images.upload',$gallery_id)}}"
                                  enctype="multipart/form-data" id="myform">
                                {{csrf_field()}}


                                <div class="form-group row">

                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
                                        <h3>{{__('lang.'.GalleryTypes[$gallery_id])}} </h3>@lang('lang.Select One Or More Photo must be [ "jpg" Or"jpeg" Or "png" Or "bmp" Or "gif" ] AND Size smaller than 5 MB')

                                        <div class="input-images"></div>
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                        <button type="submit"
                                                class="btn btn-block btn-success"><i
                                                    class="fa fa-upload"></i> @lang('lang.upload') <i
                                                    class="fa fa-upload"></i></button>
                                    </div>
                                </div>

                            </form>
                        </div>
                        <!-- /.col-lg-6 (nested) -->

                    </div>
                    <!-- /.row (nested) -->
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->

        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.categories')</h4>
        </div>
        <div class="card-body">
            <div class="row">
                &nbsp;
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                    <div class="panel-body">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                <tr>

                                                    <th>@lang('lang.title')</th>
                                                    <th>@lang('lang.datetime')</th>
                                                    <th>@lang('lang.actions')</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($items as  $item)
                                                    <tr class="odd">

                                                        <td><img src="{{url('uploads/thumbs/xs_thumb_'.$item->url)}}"></td>
                                                        <td>{{$item->created_at}}</td>
                                                        <td>
                                                            @if(!is_used_img($item->id))
                                                            <a href="{{route('admin.images.delete',$item->id)}}" class="btn btn-danger"><i class="fa fa-minus-square"></i> @lang('lang.delete')</a>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                            <nav aria-label="Page navigation example">
                                                {{ $items->links() }}
                                            </nav>
                                        </div>
                                        <!-- /.table-responsive -->
                                    </div>
                                </div>
                                <!-- /.col-lg-6 (nested) -->

                            </div>
                            <!-- /.row (nested) -->
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>
        </div>
    </div>


@endsection
@section('scripts')
    <script type="text/javascript" src="{{url('system')}}/uploader/dist/image-uploader.min.js"></script>

    <script>
        $(document).ready(function () {

            $('.input-images').imageUploader();

            $("#permissions").select2({placeholder: 'Select One Or More'});
            $("#clinic_ids").select2({placeholder: 'Select One Or More'});
            $("#nationality_id").select2({placeholder: 'Select One'});
            $("#position_id").select2({placeholder: 'Select One'});
            $("#class_id").select2({placeholder: 'Select One'});
            $("#nationality_id").select2({placeholder: 'Select One'});
        });
    </script>

@endsection
