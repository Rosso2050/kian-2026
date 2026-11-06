@if($images->count()> 0)
    <div class="clearfix">
        @foreach($images as $image)
            <div class="col-sm-6 col-md-4">
                <div class="thumbnail">
                    <img class="img-responsive" src="{{ thumbnail($image->url, isset($size)? $size : 'md')}}" alt="">
                    <div class="caption">
                        <h4>Image #{{$image->id}}</h4>
                        <p>&nbsp;</p>
                        <a href="{{route('image.show', ['id'=>$image->id])}}" class="btn btn-info"
                           role="button">View</a>

                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="callout callout-info">
        Nothing to show here.
    </div>
@endif
