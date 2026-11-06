@if($attributes->count()> 0)

    <table class="table table-hover">
    <thead>
    <tr>
        <th width="20">#</th>
        <th width="30%">@lang('lang.name')</th>
        <th width="30%">@lang('lang.value')</th>
    </tr>
    </thead>
    <tbody>
        @foreach($attributes as $attribute)
            <tr>
                <td>
                    {{$attribute->id}}
                </td>
                <td>
                    {{ucfirst($attribute->name)}}
                </td>
                <td>
                    {{ucfirst($attribute->value)}}
                </td>

            </tr>
        @endforeach
    </tbody>
</table>
@else
    <div class="callout callout-info">
        Nothing to show here.
    </div>
@endif
