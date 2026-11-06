<?php

namespace App\Http\Controllers;

use App\Entities\CourseGroup;
use App\Entities\GroupLecture;
use App\Entities\UserCourse;
use Illuminate\Http\Request;

class CourseGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = CourseGroup::orderBy('updated_at', 'desc')->paginate(100);
        return view('system.user_course.course_group', compact('data'));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|string|unique:course_groups',
            'description' => 'required|string',
        ]);
        CourseGroup::create($request->all());
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }


    public function edit($id)
    {
        $item = CourseGroup::findorfail($id);
        $selected_ids = $item->students->pluck('id')->toArray();
        $students = UserCourse::where('status', 1)->whereDoesnthave('group')->orwhere('group_id', $item->id)->get();
        $students_options = '';
        foreach ($students as $student) {
            $students_options .= '<option ' . (in_array($student->id, $selected_ids) ? 'selected' : '') . ' value="' . $student->id . '">' . $student->fullname . '</option>';
        }
        $html = '<div class="modal-header" style="justify-content: unset;">
                <button type="button" onclick="$(\'#general_modal\').modal(\'hide\')" class="close btn btn-danger pull-right" data-bs-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true" >&times;</span></button>
                <h4 id="general_modal_title">' . __('lang.edit') . '[ ' . $item->title . ']</h4>
            </div>
           <form action="' . route('admin.course_group.update') . '" method="post" enctype="multipart/form-data">
           <input type="hidden" name="id" value="' . $id . '">
            <div id="general_modal_body" class="modal-body">
            ' . csrf_field() . '
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="title">' . __('lang.title') . '</label>
                            <input type="text" class="form-control"  value="' . $item->title . '"
                                   name="title" id="title"  placeholder="اسم المجموعة" 
                                   required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="fullname">' . __('lang.description') . '</label>
                            <textarea rows="4" type="text" class="form-control" 
                                   name="description" id="description"  
                                   required>' . $item->description . '</textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="students_ids">' . __('lang.students') . '</label>
                            <select multiple class="form-control" 
                                   name="students_ids[]" id="students_ids"  
                                   >' . $students_options . '</select>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="submit" id="pinCode_submit" class="btn btn-danger">' . __('lang.submit') . '</button>
            </div>
            </form>';
        return json_encode($html);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Entities\CourseGroup $courseGroup
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:course_groups',
            'title' => 'required|unique:course_groups,title,' . $request->id,
            'description' => 'required|string',
        ]);
        $item = CourseGroup::findorfail($request->id);
        $item->update($request->all());
        UserCourse::where('group_id', $request->id)->update(['group_id' => null]);
        foreach ($request->students_ids as $students_id) {
            $s = UserCourse::find($students_id);
            $s->group_id = $request->id;
            $s->save();
        }
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public function lectures($group_id)
    {
        $item = CourseGroup::findorfail($group_id);
        $lectures = $item->lectures;

        $lectures_table = '';
        foreach ($lectures as $lecture) {
            $lectures_table .= '<tr><td>' . $lecture->datetime . '</td><td>' . $lecture->meeting_details . '</td></tr>';
        }
        $html = '<div class="modal-header" style="justify-content: unset;">
                <button type="button" onclick="$(\'#general_modal\').modal(\'hide\')" class="close btn btn-danger pull-right" data-bs-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true" >&times;</span></button>
                <h4 id="general_modal_title">' . __('lang.lectures') . '[ ' . $item->title . ']</h4>
            </div>
           
            <div id="general_modal_body" class="modal-body">
            <form action="' . route('admin.course_group.lectures.store') . '" method="post" enctype="multipart/form-data">
           <input type="hidden" name="group_id" value="' . $group_id . '">
            ' . csrf_field() . '
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                            <label for="title">' . __('lang.datetime') . '</label>
                            <input type="text" class="form-control"  
                                   name="datetime" id="datetime"  
                                   required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        
                            <label for="meeting_details">' . __('lang.meeting_details') . '</label>
                            <br>
                            <textarea rows="4"  class="form-control" 
                                   name="meeting_details" id="meeting_details"  
                                   required></textarea>
                        
                    </div>
                </div>
                <button type="submit" id="pinCode_submit" class="btn btn-danger">' . __('lang.submit') . '</button>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="table-responsive">
                <table class="table">
                    <thead><th>' . __('lang.datetime') . '</th><th>' . __('lang.meeting_details') . '</th></thead>
                    <tbody>' . $lectures_table . '</tbody>
                </table>
              </div>
        </div>
    </div>
            </div>
            
            </form>
            <div class="modal-footer">
                
            </div>
            ';
        return json_encode($html);
    }

    public function lectures_store(Request $request)
    {
        $this->validate($request,[
            'datetime'=>'required|string',
            'meeting_details'=>'required|string',
        ]);
        GroupLecture::create($request->all());
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public function lectures_delete($id)
    {

    }
}
