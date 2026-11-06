@if($images->count()> 0)

    <table class="table table-bordered table-hover">
        <thead>
        <tr>
            <th width="20">ID</th>
            <th width="100%">Image</th>
            <th width="auto">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($images as $image)
            <tr>
                <td>
                    {{$image->id}}
                </td>
                <td>
                    <img class="img-responsive"
                         src="{{ thumbnail($image->url, isset($size)? $size : 'md')}}">
                </td>
                <td>

                    <form method="post" action="" style="display: none">
                        <button class="btn btn-danger" type="submit" name="deleteImage"
                                value="{{$image->id}}">Delete Image
                        </button>
                    </form>

                    <a href="{{route('admin.images.show', ['id'=>$image->id])}}" class="btn btn-sm btn-info"
                    >View</a>&nbsp;
                    <a onclick="return confirm('{{__("lang.confirm")}}');" href="{{route('admin.images.variation.delete', [$variation->id,$image->id])}}" class="btn btn-sm btn-danger"
                    >Delete</a>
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
