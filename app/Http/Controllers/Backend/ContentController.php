<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ContentService;

class ContentController extends Controller
{
    //
    public function contentTable()
    {
$content=new ContentService();
$content_data=$content->getalldata();
        return view("Backend.admin-pages.contentlisting",compact("content_data"));
    }
public function editMethod(string $id)
{
$content=new ContentService();
$content=$content->editData($id);
return view("Backend.admin-pages.contentupdate",compact("content"));
}

public function updateMethod(Request $request,string $id)
{
$content=new ContentService();
  $content->updateMethod($request, $id);
    return redirect()->route('admin.contentdisplaydata')->with('message', 'Content updated successfully!');

}


}
