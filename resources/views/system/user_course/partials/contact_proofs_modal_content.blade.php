<div class="modal-header" style="direction: rtl; display: flex; justify-content: space-between; align-items: center; width: 100%; border-bottom: 2px solid #00c0ef; padding: 15px;">
    <h4 class="modal-title font-weight-bold" style="margin: 0; color: #2b303a; font-size: 16px;">
        <i class="fa fa-camera text-info mr-1"></i> {{ __('lang.contact_attempt_proof') }} - [ {{ $userName }} ]
        @if(!empty($userRef))
            <span class="badge badge-secondary ml-1" style="font-size: 12px;">Ref: {{ $userRef }}</span>
        @endif
        @if(!empty($courseTitle))
            <span class="text-muted ml-2 font-13">({{ $courseTitle }})</span>
        @endif
    </h4>
    <button type="button" class="close pull-left" onclick="$('#general_modal').modal('hide')" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; font-size: 26px; line-height: 1; border: none; background: transparent; cursor: pointer;">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

<div class="modal-body" style="direction: rtl; text-align: right; padding: 20px; max-height: 75vh; overflow-y: auto;">
    <!-- Form Section -->
    <div class="card mb-4" style="border: 1px solid #dbeafe; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
        <div class="card-header bg-info text-white py-2" style="padding: 10px 15px; background-color: #0284c7 !important; color: #fff;">
            <h5 class="m-0 text-white font-weight-bold" style="font-size: 14px;">
                <i class="fa fa-cloud-upload mr-1"></i> {{ __('lang.upload_new_proof') }}
            </h5>
        </div>
        <div class="card-body p-3" style="background-color: #f8fafc; padding: 15px;">
            <form id="contactProofDrawForm" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="row">
                    <div class="col-md-7 col-12 mb-2">
                        <label class="font-weight-bold mb-1" style="font-size: 13px;">
                            {{ __('lang.contact_attempt_proofs') }} (يمكنك اختيار صورة أو أكثر) <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="images[]" id="draw_proof_images" class="form-control" multiple accept="image/*" required style="height: auto; padding: 6px; background: #fff;">
                        <small class="text-muted d-block mt-1">الامتدادات المدعومة: jpg, png, jpeg, gif, webp</small>
                    </div>
                    <div class="col-md-5 col-12 mb-2">
                        <label class="font-weight-bold mb-1" style="font-size: 13px;">{{ __('lang.contact_notes') }}</label>
                        <textarea name="notes" id="draw_proof_notes" class="form-control" rows="2" placeholder="ملاحظات حول محاولة التواصل (اختياري)..." style="font-size: 13px; background: #fff;"></textarea>
                    </div>
                </div>
                <div class="mt-2" style="text-align: right;">
                    <button type="button" id="btn_submit_draw_proof" onclick="doUploadContactProof('{{ $uploadUrl }}', {{ $item->id }}, '{{ $drawFn }}')" class="btn btn-success px-4" style="font-weight: 600; font-size: 13px;">
                        <i class="fa fa-upload mr-1"></i> {{ __('lang.upload_contact_proof') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Gallery Section -->
    <div class="card" style="border: 1px solid #e2e8f0; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
        <div class="card-header py-2" style="padding: 10px 15px; background-color: #f1f5f9; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <h5 class="m-0 font-weight-bold text-dark" style="font-size: 14px;">
                <i class="fa fa-images text-info mr-1"></i> {{ __('lang.contact_attempt_proofs') }} المرفوعة
                <span class="badge badge-info ml-1" id="draw_proofs_count_badge" style="font-size: 12px;">{{ $proofs->count() }}</span>
            </h5>
            <button type="button" class="btn btn-xs btn-outline-secondary" onclick="{{ $drawFn }}" title="تحديث">
                <i class="fa fa-refresh"></i> تحديث
            </button>
        </div>
        <div class="card-body p-3" style="padding: 15px;">
            @if($proofs->count() > 0)
                <div class="row">
                    @foreach($proofs as $proof)
                        <div class="col-md-4 col-sm-6 col-12 mb-3" id="draw_proof_card_{{ $proof->id }}">
                            <div class="card h-100 shadow-sm" style="border: 1px solid #cbd5e1; border-radius: 6px; overflow: hidden; background: #fff;">
                                <div style="height: 150px; background: #1e293b; display: flex; align-items: center; justify-content: center; position: relative;">
                                    <a href="{{ $proof->image_url }}" target="_blank" title="عرض بالحجم الكامل">
                                        <img src="{{ $proof->image_url }}" alt="Proof" style="max-height: 150px; max-width: 100%; object-fit: contain;">
                                    </a>
                                </div>
                                <div class="card-body p-2" style="font-size: 12px; background: #fff;">
                                    <div class="d-flex justify-content-between text-muted mb-1" style="display: flex; justify-content: space-between; align-items: center;">
                                        <span><i class="fa fa-user"></i> {{ $proof->admin->fullname ?? '-' }}</span>
                                        <span><i class="fa fa-clock-o"></i> {{ $proof->created_at ? $proof->created_at->format('Y-m-d H:i') : '' }}</span>
                                    </div>
                                    @if($proof->notes)
                                        <div class="p-1 mb-2 bg-light rounded text-dark" style="font-size: 11.5px; border-right: 3px solid #0284c7; word-break: break-word; background-color: #f8fafc;">
                                            {{ $proof->notes }}
                                        </div>
                                    @endif
                                    <div class="d-flex justify-content-between mt-2 pt-1" style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9;">
                                        <a href="{{ $proof->image_url }}" target="_blank" class="btn btn-xs btn-outline-info" style="font-size: 11px; padding: 2px 8px;">
                                            <i class="fa fa-external-link"></i> تكبير الصورة
                                        </a>
                                        <button type="button" class="btn btn-xs btn-outline-danger" onclick="doDeleteContactProof('{{ $deleteBaseUrl }}/{{ $proof->id }}', {{ $proof->id }}, {{ $item->id }}, '{{ $drawFn }}')" style="font-size: 11px; padding: 2px 8px;">
                                            <i class="fa fa-trash"></i> حذف
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-light text-center my-3" style="border: 1px dashed #cbd5e1; background: #fbfcfe; padding: 25px;">
                    <i class="fa fa-info-circle text-muted" style="font-size: 28px;"></i>
                    <div class="mt-2 font-weight-bold text-muted" style="font-size: 14px;">{{ __('lang.no_contact_proofs') }}</div>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="modal-footer" style="padding: 10px 15px; background: #f8f9fa;">
    <button type="button" class="btn btn-secondary btn-sm" onclick="$('#general_modal').modal('hide')" data-dismiss="modal">@lang('lang.close')</button>
</div>
