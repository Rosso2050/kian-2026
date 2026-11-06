@extends('layouts.system.master')
@section('title',__('lang.user groups').' | '.__('lang.edit'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">

@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <a href="{{route('admin.user.groups.index')}}"><h4 class="text-themecolor">@lang('lang.user groups')</h4></a>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>@lang('lang.edit')</h3></div>
        <div class="card-body">
            @include('layouts.system.alert')

            <form action="{{route('admin.user.groups.update')}}" method="post">
                @csrf
                <input type="hidden" name="id" value="{{$user_group->id}}">
                <div class="row form-group">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label>title</label>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                        <input value="{{$user_group->title}}" name="title" class="form-control">
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label>@lang('lang.users')</label>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                        <select style="width: 100%" multiple id="user_ids" name="user_ids[]" class="form-control">
                            @foreach(\App\Entities\User::orderBy('updated_at','desc')->get(['id','ref_id','fullname']) as $item)
                                <option {{in_array($item->id,$selected)?'selected':''}} value="{{$item->id}}">{{$item->fullname.' [ '.$item->ref_id.' ] '}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark btn-block">@lang('lang.submit')</button>
            </form>
        </div>
    </div>



@endsection

@section('scripts')

    <script>
        $('#user_ids').select2();
    </script>




@endsection
