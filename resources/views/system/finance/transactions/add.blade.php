@extends('layouts.system.master')
@section('title', $title)



@section('content')

    <section class="content">
        @include('layouts.system.alert')

        <div class="box box-solid">
            <div class="box-header">
            </div>
            <div class="box-body">
                <form method="post" action="" class="confirm">
                    {{csrf_field()}}
                    <div class="form-group">

                        <label for="from">From IR</label>
                        <input name="from_id" id="from"
                               type="text"
                               class="form-control"
                               value="">
                    </div>
                    <div class="form-group">
                        <label for="to">To IR</label>
                        <input name="to_id" id="to"
                               type="text"
                               class="form-control"
                               value="">
                    </div>
                    <div class="form-group">
                        <label for="type">Type</label>
                        <select name="transaction_type" id="type" class="form-control">
                            @foreach($transactionTypes as $type)
                                <option value="{{$type->id}}">{{$type->id}}: {{$type->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="cashAmount">E-Money</label>
                        <input name="emoney" id="cashAmount"
                               type="number"
                               class="form-control"
                               value="">
                    </div>

                    <div>
                        <button type="submit" class="btn btn-primary">Add</button>
                    </div>

                </form>
            </div>
        </div>

    </section>
@endsection