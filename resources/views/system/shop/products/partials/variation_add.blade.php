
<div class="modal none-border"  id="variation_add_modal" style="z-index: 1010">
    <div class="modal-dialog" style="max-width: 70%;">
        <div class="modal-content">
            <div class="modal-header">
                {{__('app.add_variation')}}
            </div>
            <div class="modal-body" id="variation_add_modal_body">

                <div class="modal-body container">
                    <form method="post" action="{{route('admin.variations.store') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="product_id" id="product_id" >
                        {!! BuildFields('description',old(__('website.description')),'textarea',json_encode(['en'=>'طول الكم 25 سم مثﻻ','ar'=>'طول الكم 25 سم مثﻻ']),['required'=>'required']) !!}

                        <div class="row form-group">
                            <label for="color">@lang('lang.color')</label>
                            <input type="text" class="form-control" name="variation_color" id=""
                                   placeholder="Like Red..." required>
                        </div>
                        <div>
                            <div class="repeat-field">
                                <legend>1</legend>
                                <div class="form-group">
                                    <label for="">@lang('lang.size')</label>
                                    <input type="text" class="form-control" name="product_attrs[0][size]" id=""
                                           placeholder="Like Medium..." required>
                                </div>
                                <div class="form-group">
                                    <label>@lang('lang.stock')</label>
                                    <input type="number" class="form-control" name="product_attrs[0][var_stock]" id=""
                                           min="0" placeholder="0"
                                           required>
                                </div>
                            </div>
                        </div>

                        <button id="add-new-variation" class="btn btn-success" style="margin-bottom:15px"><i
                                    class="fa fa-plus"></i>@lang('lang.add_variation')
                        </button>
                        <legend>Gallery</legend>
                        <div class="form-group image-gallery">

                            <select class="form-control image-picker" name="p_images[]" multiple="multiple"
                                    id="gallery-select">
                                <option></option>

                            </select>
                            <nav aria-label="Page navigation example">
                                <nav>
                                    <ul class="pagination">
                                        <li>
                                            <a class="ajaxPagination prev" href="#gallery-select" data-page="0"
                                               data-gallery="0" aria-label="Prev ‹‹">‹ @lang('lang.prev')</a>
                                        </li>
                                        <li>
                                            <a class="ajaxPagination next" id="btn-next" href="#gallery-select" data-page="2"
                                               data-gallery="0" aria-label="Next »">@lang('lang.next') ›</a>
                                        </li>
                                    </ul>
                                </nav>
                            </nav>
                        </div>
                        <div class="row">
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                <button type="submit" class="btn btn-primary">@lang('lang.save')</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>