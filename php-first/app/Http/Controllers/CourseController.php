<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\User;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request) {

        $user = $request->user();
        $courses = $user->courses;

        return Inertia::render('Courses/Index/Index', [
            'courses' => $courses,
            'user'    => $user->only([ 'id','name']),
        ]);
    }
    public function view(Course $course) {
        return Inertia::render('Courses/View/Index', [
            'course' => $course
        ]);
    }
    public function edit(Course $course) {

        Gate::authorize('edit', $course);

        return Inertia::render('Courses/Edit/Index', [
            'course' => $course
        ]);
    }

    public function create(User $user) {
        $new_course = new Course();
        $new_course->user_id = $user->id;
        $new_course->name = 'New course name';
        $new_course->description = 'New course description';
        $new_course->save();

        return Redirect()->back()->with('flash.banner', 'Course created successfully');
    }

    public function update(Request $request, Course $course) {
        
        Gate::authorize('update', $course);
        
        $validated = $request -> validate([
            'name' => ['required', 'string', 'max:99'],
            'description' => ['required', 'string', 'max:99'],

        ]);
        
        $course -> name = $request->name;
        $course -> description = $request -> description;
        $course -> save();

        return Redirect()->back()->with('flash.banner', 'Course saved successfully');

    }

    public function delete(Request $request, Course $course){

        Gate::authorize('delete', $course);

        $course->delete();

        $user_id = $request->user()->id;

        return Redirect(route('courses' , ['user' => $user_id]));
    }

}
