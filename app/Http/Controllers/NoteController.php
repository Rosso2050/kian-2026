<?php

namespace App\Http\Controllers;

use App\Entities\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;

class NoteController extends Controller
{
    public function __construct()
    {
        $this->middleware('IsAdmin');
    }

    public function initial_popup($type, $id)
    {
        $data = Note::where('entity_type', $type)->where('entity_id', $id)->orderBy('id', 'desc')->get();

        $tbody = '';
        foreach ($data as $i => $item) {
            $delete_btn=$item->created_by==Auth::id()?'<a  class="btn btn-danger text-white" href="'.route('admin.notes.delete',$item->id).'"><i class="fa fa-minus-square"></i> '.__('lang.delete').'</a>':'';
            $tbody .= '<tr>
            <td>' . ($i + 1) . '</td>
            <td>' . $item->note . '</td>
            <td>' . $item->Creator->fullname . '</td>
            <td>' . $delete_btn . '</td>
            </tr>';
        }

        $html = '
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title">' . Input::get('title') . '</h4>
            </div>
            
            <div class="modal-body">
            <form method="post" action="' . route('admin.notes.store') . '">
            ' . csrf_field() . '    
                    <textarea placeholder="' . __('lang.note') . '" rows="3" class="form-control" name="note"></textarea>
                    <input type="hidden" name="entity_type" value="' . $type . '">
                    <input type="hidden" name="entity_id" value="' . $id . '">
                <button  type="submit" class="btn btn-dark text-white btn-block"><i class="fa fa-save"></i> ' . __('lang.save') . '</button>
                </form>
                <hr>
                <table class="table">
                    <thead>
                        <th>#</th>
                        <th>' . __('lang.note') . '</th>
                        <th>' . __('lang.By') . '</th>
                        <th>' . __('lang.actions') . '</th>
                    </thead>
                    <tbody>' . $tbody . '</tbody>
                </table>
            </div>
            <div class="modal-footer">
                
            </div>
            ';
        return ['html' => $html];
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
            'entity_type' => 'in:user,contract,order',
            'entity_id' => 'required|numeric',
            'note' => 'required|string'
        ]);
        $request->merge(['created_by' => Auth::id()]);
        Note::create($request->except('token'));
        return back()->with('flash_message', __('lang.data_has_been_saved'));
    }


    public function delete($id)
    {
        Note::findorfail($id)->delete();
        return back()->with('flash_message', __('lang.data_has_been_saved'));
    }
}
