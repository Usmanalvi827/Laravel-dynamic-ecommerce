<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\ContactService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    //Page-View-Blade
    // public function contactView()
    // {
    //     return view("Backend.admin-pages.contact-list");
    // }

    public function DataInsertRouteForm(Request $request)
    {
        $contact = new ContactService();
        $contact->dataInsert($request);
        return redirect()->back()->with("message", "Form Submit Succfully");
    }

    public function contactView()
    {
        $contact = new ContactService();
        $contact_data = $contact->getAllContactData();
        return view("Backend.admin-pages.contact-list", compact("contact_data"));
    }

public function contactdelete(string $id)
{
       $contact = new ContactService();
     $contact->deleteMehtod($id);
return view("Backend.admin-pages.contact-list");
}


}
