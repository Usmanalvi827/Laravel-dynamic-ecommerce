<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\HomeBanner;
use Illuminate\Http\Request;
use App\Services\BannerService;

class BannerController extends Controller
{
    //Bannner-Data-Add
    public function bannerForm()
    {
        return view("Backend.admin-pages.bannerform");
    }

    // public function bannerTable()
    // {
    //     return view("Backend.admin-pages.bannerlisting");
    // }

    public function dataInsertRouteForm(Request $request)
    {
        $banner = new BannerService();
        $banner->DataInsert($request);
        return redirect()->back()->with('message', 'Data Insert Succfully!');
    }


    public function bannerTable()
    {
        $banner = new BannerService();
        $banner_get = $banner->getData();
        return view("Backend.admin-pages.bannerlisting", compact("banner_get"));
    }

    public function bannerDelete(string $id)
    {
        $banner = new BannerService();
        $banner->DeleteMethod($id);
        return redirect()->back()->with('success', 'Banner record deleted successfully!');
    }

    public function EditMethod(string $id)
    {
        $banner = new BannerService();
        $banner_edit = $banner->EditMethod($id);
        return view("Backend.admin-pages.bannerupdate", compact("banner_edit"));
    }


    public function UpdateMethod(Request $request, $id)
    {
        $banner = new BannerService();
        $banner->UpdateMethod($request, $id);
        return redirect()->route('admin.bannerdisplaydata')->with('message', 'Banner updated successfully!');
    }
}
