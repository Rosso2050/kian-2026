<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers\Backend;

use App\Entities\Gallery;
use App\Entities\VigorMember;
use App\Http\Controllers\Controller;
use App\Repositories\VigorMemberRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class VigorController extends Controller
{
    protected $member;

    public function __construct(
        VigorMemberRepository $vigorMemberRepository
    )
    {
        $this->member = $vigorMemberRepository;

        View::share('menu', $this->adminMenu());
    }

    public function index()
    {

    }

    public function listMembers()
    {
        $members = $this->member->all();

        return view('backend.vigor.members_list')
            ->with('members', $members)
            ->with('title', 'Vigor Members');
    }

    public function addMember()
    {
        $gallery = Gallery::find(7);
        $images = $gallery->images;

        return view('backend.vigor.member_add')
            ->with('gallery', $gallery)
            ->with('images', $images)
            ->with('title', 'Add Board Member');
    }

    public function createMember(Request $request)
    {
        $member = new VigorMember($request->except('images'));
        $member->image_id = $request->images[0];
        $member->save();

        return redirect()
            ->to(route('admin.vigor.member.list'))
            ->withAlertSuccess($member->name . ' has been added!');
    }

    public function editMember($id)
    {
        $member = $this->member->find($id);

        $gallery = Gallery::find(7);
        $images = $gallery->images;

        return view('backend.vigor.member_edit')
            ->with('member', $member)
            ->with('gallery', $gallery)
            ->with('images', $images)
            ->with('title', 'Edit ' . $member->name);
    }

    public function updateMember(Request $request, $id)
    {
        $member = $this->member->find($id);

        $member->name = $request->name;
        $member->show = $request->show;
        $member->type = $request->type;
        $member->image_id = $request->images[0];

        $member->save();

        return redirect()
            ->back()
            ->withAlertSuccess('Updated!');

    }

    public function deleteMember($id)
    {
        $member = $this->member->find($id);
        $name = $member->name;
        $member->delete();

        return redirect()
            ->to(route('admin.vigor.member.list'))
            ->withAlertWarning($name . ' has been deleted!');
    }
}