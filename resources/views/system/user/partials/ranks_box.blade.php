<div id="user-rank" class="auth-box col-sm-12 col-md-12 col-sm-12 col-xs-12">
    <header class="auth-header">
        <h4>
            <i class="fa fa-user"></i>
            User Ranks
            <hr>
        </h4>
    </header>

    <div>
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Item</th>
                <th>Value</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach($rankItems as $rankItem)
                <tr>
                    <td>{{$rankItem['title']}}</td>
                    <td>{{$rankItem['value']}}</td>
                    <td>
                        @isset($rankItem['actions'])
                            @foreach($rankItem['actions'] as $action)
                                @component('system.components.formButton', ['data'=>$action+['class'=>'btn-simple']])
                                    {{$action['name']}}
                                @endcomponent
                            @endforeach
                        @endisset
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="auth-box-footer">

    </div>
</div>

@push("extra_css")
    <style>
        .btn-simple{
            display: inline;
            padding: 0;
            background: transparent;
            font-size: 12px;
        }
        .btn-simple:hover{
            text-decoration: underline;
        }
    </style>
@endpush