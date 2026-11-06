@if($attributes->count()> 0)

    <table class="table table-hover">
    <thead>
    <tr>
        <th width="20">ID</th>
        <th width="30%">Name</th>
        <th width="30%">Value</th>
        <th width="30%">Actions</th>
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
                <td>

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
