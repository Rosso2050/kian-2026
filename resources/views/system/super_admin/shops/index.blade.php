@extends('layouts.system.master')
@section('title', $title)


@section("content")
    <section class="content">
        @include('layouts.system.alert')
        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Shops</h3>
                <div class="box-tools pull-right">
                    <a class="btn btn-box-tool" href="{{route('super_admin.shops.add')}}"><i class="fa fa-plus"></i>
                        &nbsp; Add Shop</a>
                </div>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Shop</th>
                            <th>Shop (AR)</th>
                            <th width="200">Slug</th>
                            <th>Shop Admin(s)</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($shops as $shop)
                            <tr>
                                <td>{{$shop->id}}</td>
                                <td>{{$shop->name}}</td>
                                <td>{{$shop->translate('ar')->name}}</td>
                                <td>{{$shop->slug}}</td>
                                <td>
                                    @if($shop->users && $shop->users->count() > 0)
                                        {{$shop->users->implode('ref_id', ', ')}}
                                    @else
                                        <a href="{{route('super_admin.shops.admin.add', ['shop_id'=>$shop->id])}}">Create
                                            Admin</a>
                                    @endif
                                </td>
                                <td>{{$shop->status==1?'OPEN':'CLOSED'}}</td>
                                <td>
                                    <a href="{{route('super_admin.shops.edit', ['shop_id'=>$shop->id])}}">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection