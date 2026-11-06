@extends('layouts.system.master')
@section('title', __('lang.show'))

@section('content')

    @include('layouts.system.alert')
    <div class="card">
        <div class="card-body">
            <div class="box box-solid">
                <div class="box-body text-center">
                    <img src="{{thumbnail($image->url, 'md')}}" alt="">
                </div>
            </div>

            <div class="box box-solid">
                <div class="box-header">
                    <h3 class="box-title">Products</h3>
                </div>
                <div class="box-body">
                    @if($variations->count()> 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>#</th>

                                    <th>Product</th>
                                    <th>Variation</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($variations as $variation)
                                    <tr>
                                        <td>{{$variation->id}}</td>

                                        <td>
                                            <a href="{{route('admin.products.edit',$variation->product->id)}}">
                                                {{getDataOfLang($variation->product->product_name)}}
                                            </a>
                                        </td>
                                        <td>{{stringifyVariations($variation->items)}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="callout callout-info">
                            <p>Nothing to show here.</p>
                        </div>
                    @endif
                </div>

            </div>


            <div class="box box-warning">
                <div class="box-header">
                    <h3 class="box-title">Replace Image</h3>
                </div>
                <div class="box-body">
                    <form method="post"
                          action="{{ route('admin.images.replace', $image->id)}}"
                          enctype="multipart/form-data">
                        @csrf
                        <input  required type="file" name="file">
                        <hr>
                        <button type="submit" class="btn btn-warning">
                            @lang('lang.replace')
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('extra_css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.2.0/min/basic.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.2.0/min/dropzone.min.css"/>
@endpush
@push('extra_js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.2.0/min/dropzone.min.js"></script>
@endpush