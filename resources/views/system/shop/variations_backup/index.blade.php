@extends('layouts.system.master')
@section('title', $title)

@section('content')

    <section class="content">
        @include('layouts.system.alert')

        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Filter</h3>
            </div>
            <div class="box-body">
                <form action="">
                    <div class="form-group">
                        <label for="product_code">
                            Product Code OR Name
                        </label>
                        <input type="text" name="search"
                               id="product_code"
                               class="form-control"
                               value="{{populateFromRequest('search')}}"
                        >
                    </div>

                    <div class="form-group">
                        <label for="minimum">
                            Remaining Stock
                        </label>
                        <input type="text" name="minimum"
                               id="minimum"
                               class="form-control"
                               value="{{populateFromRequest('minimum')}}"
                               >
                    </div>

                    @include('backend.shop.categories.partials.categoriesPicker')

                    <div class="checkbox">
                        <label>
                            <input type="checkbox" value="1"
                                   id="featured_only"
                                   name="featured_only"
                                    {{populateFromRequest('featured_only')?'checked':''}}
                            >
                            Featured Only
                        </label>
                    </div>

                    <div>
                        <hr>
                        <button class="btn btn-primary" type="submit">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Variations ({{$variations->total()}})</h3>
            </div>
            <div class="box-body">
                <table class="table table-bordered table-hover">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Code</th>
                        <th>Product Name</th>
                        <th>Variation</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Sold</th>
                        <th>Remaining</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($variations as $variation)
                        <tr>
                            <td>{{$variation->id}}</td>
                            <td>{{$variation->product_code}}</td>
                            <td>
                                <a href="/admin/editproduct.php?product_id={{$variation->product_id}}&shop_id={{$variation->shop_id}}"
                                   target="_blank">
                                    {{$variation->product_name}}
                                </a>
                            </td>
                            <td>
                                @if($variation->items)
                                    {{stringifyVariations($variation->items)}}
                                @else
                                    <span class="text-danger">deleted variation</span>
                                @endif
                            </td>
                            <td>{{$variation->product->category->name}}</td>
                            <td>{{$variation->stock}}</td>
                            <td>{{$variation->sold}}</td>
                            <td><span class="{{$variation->remaining<=0?'text-danger':''}}">{{$variation->remaining}}</span></td>
                            <td><span class="{{$variation->featured?'text-success':'text-muted'}}">{{$variation->featured?'YES':'NO'}}</span></td>
                            <td>
                                <a href="{{route('shop_admin.product.variation.edit', ['shop_id'=>$variation->shop_id, 'id'=>$variation->id])}}"
                                   class="btn btn-info" target="_blank">Details</a>
                                <a href="{{'/product.php?product_id='.$variation->product_id.'&variation_id='.$variation->id}}"
                                   class="btn btn-default" target="_blank"><i class="fa fa-store"></i></a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="box-footer">
                {{$variations->links()}}
            </div>
        </div>


    </section>
@endsection