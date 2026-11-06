

<div class="modal none-border"  id="show-pin"  style="z-index: 1059">
    <div class="modal-dialog" style="max-width: 70%;">
        <div class="modal-content" id="show-pin_body">

                <div class="modal-header" style="justify-content: unset;">
                    <button type="button" class="close"  data-bs-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">&times;</span></button>
                    <h4 id="myModalLabel">Your PIN</h4>
                </div>
                <div class="modal-representation" style="color: #fff;background-color: #00134c" >
                    <i class="fa fa-shield big text-white"></i>
                    <i class="fa fa-asterisk text-white"></i>
                    <i class="fa fa-asterisk text-white"></i>
                    <i class="fa fa-asterisk text-white"></i>
                </div>
                <div>

                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-5">
                            <div class="form-group">
                                <label for="verify-pin">PIN code</label>
                                <input type="password" class="form-control" id="dialog-pin-code"
                                       name="pinCode" maxlength="6" placeholder="PIN" data-content="Your PIN Code"
                                       required>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button onclick="verify_pin_form_submit()" id="request-pin-btn text-white" class="btn btn-primary"><i
                                class="fa fa-check"></i> @lang('lang.verify') </button>
                </div>

        </div>
    </div>
</div>