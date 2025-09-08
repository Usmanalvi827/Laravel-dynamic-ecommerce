<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\PageBannerService;
use Illuminate\Http\Request;

class PageBannerController extends Controller
{
    //
    public function getalldata()
    {
        $pagesbanner = new PageBannerService();
        $page_banner = $pagesbanner->getalldata();
        return view("Backend.admin-pages.pagesbannerlisting", compact("page_banner"));
    }

    public function editMethod(string $id)
    {
        $pagesbanner = new PageBannerService();
       $banner= $pagesbanner->editData($id);
return view("Backend.admin-pages.pagesbannerupdate",compact("banner"));
    }

public function updateMethod(Request $request,string $id){
$pagesbanner = new PageBannerService();
      $pagesbanner->updateMethod($request,$id);
 return redirect()->route('admin.pagesbannerlisting')->with('message', 'Banner updated successfully!');
}

}
