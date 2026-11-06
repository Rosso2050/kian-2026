

<div class="modal none-border" id="question_answer_modal" style="z-index: 2002">
    <div class="modal-dialog" style="max-width: 40%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">@lang('lang.answer')</h4>
            </div>
            <div class="modal-body">
                <form method="post" action="{{route('admin.questions.answer')}}">
                    <div class="form-group">
                        <label>@lang('lang.answer')</label>
                        <textarea class="form-control" id="modal_answer_input"></textarea>
                    </div>
                    <div class="form-group">
                        <label>@lang('lang.solving_note')</label>
                        <textarea class="form-control" id="solving_note"></textarea>
                    </div>

                    <input type="hidden"  id="modal_message_id">
                </form>
            </div>
            <div class="modal-footer">
                <a onclick="modal_send_answer()"  type="button" class="btn btn-primary text-white">@lang('lang.submit')</a>
            </div>
        </div>

    </div>
</div>








<div class="modal none-border" id="show_question_file_modal" style="z-index: 2002">
    <div class="modal-dialog" style="max-width: 100%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>

            </div>
            <div class="modal-body" >

                    <img style="width: 100%;" src="" id="question_file" name="question_file">


            </div>
        </div>
        <div class="modal-footer">

        </div>
    </div>
</div>
