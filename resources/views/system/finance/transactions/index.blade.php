@extends('layouts.system.master')
@section('title', $title)



@section('content')

    <section class="content">
        @include('layouts.system.alert')

        <div class="box box-solid collapsed-box">
            <div class="box-header">
                <h3 class="box-title">Filters</h3>
                <div class="pull-right box-tools">
                    <button class="btn btn-primary btn-sm pull-right" data-widget="collapse" data-toggle="tooltip"
                            title="" style="margin-right: 5px;" data-original-title="Collapse"><i
                                class="fa fa-minus"></i></button>
                </div>
            </div>
            <div class="box-body">
                <form action="" class="">
                    <div class="form-group">
                        <div>
                            <label for="search">
                                IR <em class="text-muted">(FROM & TO)</em>
                            </label>
                            <input type="text"
                                   name="search"
                                   id="search"
                                   class="form-control"
                                   value="{{populateFromRequest('search')}}"
                                   placeholder="IR">
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Transactions ({{$transactions->total()}})</h3>
                <div class="pull-right box-tools">
                    <a class="btn btn-default btn-sm pull-right" href="{{route('Finance.transactions.add')}}">
                        <i class="fa fa-plus"></i> New Transaction
                    </a>
                </div>
            </div>
            <div class="box-body no-padding">
                @if($transactions->total() > 0)
                    <table class="table table-hover table-condensed table-striped">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Type</th>
                            <th class="text-center">Amount</th>
                            <th class="text-center">BV</th>
                            <th>Created At</th>
                            <th class="text-center">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($transactions as $transaction)
                            <tr>
                                <td>{{$transaction->id}}</td>

                                <td>
                                    @if(!$transaction->fromUser)
                                        System
                                    @elseif($transaction->fromUser->ref_id == populateFromRequest('search'))
                                        <strong>{{$transaction->fromUser->ref_id}}</strong>
                                    @else
                                        {{$transaction->fromUser->ref_id}}
                                    @endif
                                </td>
                                <td>
                                    @if(!$transaction->to)
                                        System
                                    @elseif($transaction->to->ref_id == populateFromRequest('search'))
                                        <strong>{{$transaction->to->ref_id}}</strong>
                                    @else
                                        {{$transaction->to->ref_id}}
                                    @endif
                                </td>

                                <td>{{$transaction->transType->name}}</td>
                                <td class="text-center">{{$transaction->cashAmount}}</td>
                                <td class="text-center">{{$transaction->BvAmount}}</td>
                                <td>@datetime(\Carbon\Carbon::parse($transaction->timestamp))</td>
                                <td class="text-center">
                                    <a href="{{route('super_admin.transactions.edit', ['id'=>$transaction->id])}}">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="callout callout-info">
                        Nothing found.
                    </div>
                @endif
            </div>
            <div class="box-footer clearfix">
                {{$transactions->render()}}
            </div>
        </div>
    </section>
@endsection