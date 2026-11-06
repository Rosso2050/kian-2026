<?php

namespace App\Http\Controllers;

use App\Entities\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $courses = Course::all();
        return view('system.courses.index', compact('courses'));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|array',
            'description' => 'required|array',
            'image' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000'
        ]);
        $course = Course::create(['title' => json_encode($request->title), 'description' => json_encode($request->description)]);
        if ($request->has('image')) {
            $image = $request->file('image');
            if (in_array(strtolower($image->getClientOriginalExtension()), ['jpeg','bmp','png','jpg','gif'])) {
                $name_photo = uniqid() . time() . '.' . $image->getClientOriginalExtension();
//                $file_photo = (public_path() . '/courses/' . $name_photo);


                $destinationPath = public_path('/courses');
                $image->move($destinationPath, $name_photo);
                $course->image = $name_photo;
                $course->save();
            }
        }
        return back()->with('success',__('lang.data_has_been_saved'));
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Entities\Course $course
     * @return \Illuminate\Http\Response
     */
    public function show(Course $course)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Entities\Course $course
     * @return \Illuminate\Http\Response
     */
    public function edit(Course $course)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Entities\Course $course
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Course $course)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Entities\Course $course
     * @return \Illuminate\Http\Response
     */
    public function destroy(Course $course)
    {
        //
    }
}
