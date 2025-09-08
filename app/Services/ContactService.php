<?php

namespace App\Services;

use Illuminate\Support\Facades\DB; // ✅ make sure this is imported at the top
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactService
{
    //Data Insert
    public function dataInsert(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'address' => 'required|string|max:255',
            'phonenum' => 'required|numeric',

        ]);

        // Save record
        $contact_save = new Contact();
        $contact_save->name = $request->name;
        $contact_save->email = $request->email;
        $contact_save->address = $request->address;
        $contact_save->phonenumber = $request->phonenum;

        $contact_save->save();
    }

//Data-Show-In-Listing
    public function getAllContactData()
    {
        return DB::table('contacts')->get();
    }

public function deleteMehtod($id)
{
 $conatct = Contact::findOrFail($id);
$conatct->delete();
}

}
