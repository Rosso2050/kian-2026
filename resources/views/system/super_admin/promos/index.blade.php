@extends('layouts.system.master')
@section('title', $title)

@section('content')

    <section class="card">
        @include('layouts.system.alert')
        <div class="box box-solid">
            <div class="card-header">
                <h3 class="card-title">Promos</h3>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th width="50%">Description</th>
                        <th>Status</th>
                        <th>Last Updated</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($promos as $promo)
                        <tr>
                            <td>{{$promo->id}}</td>
                            <td>{{$promo->title}}</td>
                            <td>{{$promo->description}}
                            <br>
                                @foreach(json_decode($promo->attributes) as $key=>$item)
                                <br>{{$key}} : {{$item}}
                                @endforeach
                            </td>
                            <td>{{$promo->status?'ON':'OFF'}}</td>
                            <td>{{$promo->updated_at}}</td>
                            <td>
                                <a title="Edit" class="btn btn-dark btn-block" href="{{route('super_admin.promo.history.show',$promo->id)}}">@lang('lang.History')</a><br>
                                <a title="Edit" class="btn btn-warning btn-block" href="{{route('super_admin.promo.edit',$promo->id)}}">@lang('lang.edit')</a><br>
                                <form action="{{route('super_admin.promo.toggle')}}" method="post" class="confirm">
                                    @csrf
                                    <input type="hidden" name="promoId" value="{{$promo->id}}">
                                    @if($promo->status == 1)
                                        <button type="submit" class="btn btn-danger btn-block">TURN OFF</button>
                                    @else
                                        <button type="submit" class="btn btn-success btn-block">TURN ON</button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </section>
@endsection