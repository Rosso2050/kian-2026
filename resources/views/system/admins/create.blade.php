@extends('layouts.system.master')
@section('title',__('lang.Employees').' | '.__('lang.New'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">

@endsection
@section('content')

    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.Employees') | @lang('lang.New') </h4>
        </div>
        <div class="card-body">
            <div class="row">

            </div>
            <!-- /.row -->

            <div class="panel panel-default">
                @include('layouts.system.alert')
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                            <form role="form" method="post" action="{{route('admin.employee.store')}}"
                                  enctype="multipart/form-data" id="myform">
                                {{csrf_field()}}


                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                        <label for="status"> {{__('lang.photo')}} </label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                        <input type="file" name="photo" id="photo" class="form-control">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                        <label for="nid_front"> {{__('lang.nid_front')}}  </label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                        <input type="file" name="nid_front" id="nid_front" class="form-control">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                        <label for="nid_back"> {{__('lang.nid_back')}} </label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                        <input type="file" name="nid_back" id="nid_back" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                        <label for="status"> {{__('lang.fullname')}} </label>
                                    </div>
                                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 ">
                                        <input type="text" value="{{old('fullname')}}" name="fullname" id="fullname"
                                               required="" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group row">

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                        <label for="mobile"> {{__('lang.mobile')}} </label>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                        <input type="tel" value="{{old('mobile')}}" name="mobile" id="mobile"
                                               required="" class="form-control">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                        <label for="email"> {{__('lang.email')}} </label>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                        <input type="email" value="{{old('email')}}" name="email" id="email" required=""
                                               class="form-control">
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                        <label for="national_id"> {{__('lang.national_id')}} </label>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                        <input type="number" value="{{old('national_id')}}" minlength="9" maxlength="14"
                                               name="national_id" id="national_id" required="" class="form-control">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                        <label for="email"> {{__('lang.gender')}} </label>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                        <select required="" name="gender" id="gender" class="form-control input-lg">
                                            @foreach(GENDERS as $i=>$team)
                                                <option value="{{$i}}">{{$team[app()->getLocale()]}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                        <label for="address"> {{__('lang.address')}} </label>
                                    </div>
                                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 ">
                                        <input type="text" value="{{old('address')}}" name="address" id="address"
                                               required="" class="form-control">
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                        <label for="country"> {{__('lang.country')}} </label>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                        <select required=""
                                                onchange="select_change('#country_id', '#city_id', '{{route('get_cities')}}')"
                                                name="country_id" id="country_id" required=""
                                                class="form-control input-lg">
                                            @foreach(\App\Entities\Country::all() as $item)
                                                <option value="{{$item->id}}" {{$item->id==59?'selected':''}}>{{$item['name_'.app()->getLocale()] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                        <label for="city"> {{__('lang.city')}} </label>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                        <select required="" class="form-control input-lg" name="city_id" id="city_id">
                                            <option value=""> - -</option>
                                            @foreach(\App\Entities\City::where('country_id',59)->get() as $item)
                                                <option value="{{$item->id}}">{{$item['name_'.app()->getLocale()] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">

                                        <label for="role_id">@lang('lang.Permissions') </label>
                                    </div>
                                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 ">
                                        <select autocomplete="off" style="width: 100%" class="form-control" name="permissions[]" id="permissions" multiple>
                                            @foreach(\Spatie\Permission\Models\Permission::all() as $perm)
                                                <option {{!is_null(old('permissions'))?(in_array($perm->name,old('permissions'))?'selected':''):''}}
                                                        value="{{$perm->name}}">{{$perm->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                        <label for="password"> {{__('lang.password')}} </label>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                        <input type="password" minlength="8" maxlength="20" name="password" id="password"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <button type="submit"
                                                class="btn btn-block btn-primary">@lang('lang.save')</button>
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


@endsection

@section('scripts')


    <script>
$('#permissions').select2();
        function select_change(country_input, city_input, url) {
            if ($(country_input).val() !== "") {
                $(city_input).empty();
                $.ajax({
                    url: url + '?id=' + $(country_input).val(),
                    type: 'get',
                    dataType: 'json',
                    success: function (response) {
                        console.log(response);
                        var out = '';
                        for (var i = 0; i < response.length; i++) {
                            out += '<option value="' + response[i]['id'] + '">' + response[i]['name_{{app()->getLocale()}}'] + ' </option>'
                        }
                        $(city_input).html(out);
                        $(city_input).change();
                    }
                });
            } else {
                $(city_input).empty();
            }
        }

        $("#search_tree").select2({
            ajax: {
                url: '/api/network/general/lookup',
                type: "get",
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        searchTerm: params.term
                    };
                },
                processResults: function (response) {
                    return {
                        results: response
                    };
                },
                cache: true
            }, search: true,
            minimumInputLength: 4,
            placeholder: 'select IR'
        });
    </script>



@endsection
