<?php
if(isset($userId)){
    if($userId != 0){
        $freq_questions_categories = \App\Entities\QuestionCategory::where('user_type',1)->get();
    }else{
        $freq_questions_categories = \App\Entities\QuestionCategory::where('user_type',0)->get();
    }
}else{
    $freq_questions_categories = \App\Entities\QuestionCategory::where('user_type',0)->get();

}
//dd($freq_questions_categories);
$token = NoCSRF::generate('csrf_token');


?>


<script type="text/javascript" src="/javascripts/custom.js?v=<?= VERSION ?>"></script>


<div class="container">
    <h3 align="center"> Send Your Message تواصل معنا </h3>
    <h4 class="text-danger text-center">فى حالة وجود مشكلة فى تسجيل الدخول يرجى التواصل على صفحتنا على الفيس بوك</h4>
    <!--<h5 style="color: red ;font-family: inherit;text-align: center;font-size:16px;direction: rtl;">يحظر ارسال البرومو كود فى غير القسم التابع وفى غير موعده حتى لا تتعرض للعقوبة والغرامة</h5>
    <br>
    <br>-->
    <form id="send_question_form" method="post" action="/public/index.php/data/question/add" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
        <div class="row form-group">
            <div class="col-md-2 col-sm-2 col-xs-12">
                <label class="form-label" for="">IR</label>
            </div>
            <div class="col-md-8 col-sm-8 col-xs-12">
                <?php
                    $doxid='IR  اذا كان لديك حساب ادخل ال';
                if($userId != 0){
                    $doxid=\App\Entities\User::find($userId)->ref_id;
                }
                if(isset($_SESSION['ref_id'])){
                ?>
                <input type="text" name="doxid" id="doxid" class="form-control" value="<?= $_SESSION['ref_id'] ?>" <?= $userId!=0?'readonly ':'' ?> placeholder="<?= $_SESSION['ref_id'] ?>">
                <?php }else{ ?>
                    <input type="text" name="doxid" id="doxid" class="form-control" required placeholder="IR  اذا كان لديك حساب ادخل ال">
                <?php } ?>
            </div>
            <div class="col-md-2 col-sm-2 col-xs-12">
                <label class="form-label" for="" style="text-align: right">الرقم التعريفى</label>
            </div>
        </div>
<!--        --><?php //if($userId!=0){ ?>
        <div class="row form-group">
            <div class="col-md-2 col-sm-2 col-xs-12">
                <label class="form-label" for="">Section</label>
            </div>
            <input type="hidden" name="user_id" id="user_id" value="<?= $userId ?>">
            <div class="col-md-8 col-sm-8 col-xs-12">
                <select style="direction: rtl;text-align: right" onchange="get_freq_questions_byCatId(this.value)" class="form-control"
                        name="freq_questions_category" id="freq_questions_category">
                    <option value="">Select Category</option>
                    <?php foreach ($freq_questions_categories as $questions_category): ?>
                    <option value="<?= $questions_category->id   ?>"><?= $questions_category->name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 col-sm-2 col-xs-12">
                <label class="form-label" for="" style="text-align: right">القسم</label>
            </div>
        </div>
        <div class="row form-group">
            <div class="col-md-2 col-sm-2 col-xs-12">
                <label class="form-label" for="">Frequency Questions</label>
            </div>
            <div class="col-md-8 col-sm-8 col-xs-12">
                <select  required style="direction: rtl;text-align: right" class="form-control" name="freq_question_id" id="freq_question_id">
                    <option value="">Select Category First</option>

                </select>
            </div>
            <div class="col-md-2 col-sm-2 col-xs-12">
                <label class="form-label" for="" style="text-align: right">الأسئلة الشائعة</label>
            </div>
        </div>
<!--        --><?php //} ?>
        <div class="row form-group">
            <div class="col-md-2 col-sm-2 col-xs-12">
                <label class="form-label" for="">Problem Details</label>
            </div>
            <div class="col-md-8 col-sm-8 col-xs-12">
                <textarea required  class="form-control" name="other" id="other"></textarea>
            </div>
            <div class="col-md-2 col-sm-2 col-xs-12">
                <label class="form-label" for="" style="text-align: right">تفاصيل المشكلة</label>
            </div>
        </div>
        <div class="row form-group">
            <div class="col-md-2 col-sm-2 col-xs-12">
                <label class="form-label" for="">Image</label>
            </div>
            <div class="col-md-8 col-sm-8 col-xs-12">
                <input onchange="validate_photo(this)" class="form-control" type="file" name="file" id="file">
            </div>
            <div class="col-md-2 col-sm-2 col-xs-12">
                <label class="form-label" for="" style="text-align: right">ارفق صور للمشكلة</label>
            </div>
        </div>
        <div class="row form-group" style="display: flex; justify-content: center; gap: 12px; align-items: center;">
            <button class="kian-submit-btn" style="max-width: 220px;" type="submit">ارســـــال</button>
            <a href="/customerfeedback.php" class="btn btn-warning" style="height: 50px;">عرض الرسائل السابقة</a>
        </div>
    </form>
</div>
