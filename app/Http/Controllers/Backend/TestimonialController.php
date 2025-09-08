<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\TestimonialService;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    //
    public function testiForm()
    {
        return view("Backend.admin-pages.testimonialsform");
    }

    public function datainsertform(Request $request)
    {
        $testimonial = new TestimonialService();
        $testimonial->dataInsert($request);
        return redirect()->back()->with('message', 'Testmonial saved successfully!');
    }

    public function dataShow()
    {
        $testimonial = new TestimonialService();
        $testimonial_data = $testimonial->getalldata();
        return view("Backend.admin-pages.testilisting", compact('testimonial_data'));
    }

public function EditMethod(string $id){
  $testimonial = new TestimonialService();
   $testimonial = $testimonial->editData($id);
        return view("Backend.admin-pages.testimonialupdate", compact('testimonial'));

}

public function updateMethod(Request $request, string $id)
{
    $testimonial = new TestimonialService();
    $testimonial->updateMethod($request, $id);
    return redirect()->route('testilisting')->with('message', 'Testimonail updated successfully!');
}

}
