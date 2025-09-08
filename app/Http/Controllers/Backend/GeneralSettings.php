<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\SettingsService;

class GeneralSettings extends Controller
{
    //
    public function generalsettingRouteForm()
    {
        return view("Backend.admin-pages.settingsform");
    }

public function generalsettingRouteFormUpdate()
    {
        return view("Backend.admin-pages.settingsformUpdate");
    }

    // public function generalsettingRouteTable()
    // {
    //     return view("Backend.admin-pages.settingslisting");
    // }


    //Data-Insert------------------>>>>>>>>>>>>>>
    public function DataInsertRouteForm(Request $request)
    {
        $service = new SettingsService();
        $service->DataInsert($request);
        return redirect()->back()->with('message', 'Settings saved successfully!');
    }

    //Data-Show-In-Lisiting------------------>>>>>>>>>>>>>>
    public function generalsettingRouteTable()
    {
        $service = new SettingsService();
        $data_settings = $service->getAllSettings();

        return view("Backend.admin-pages.settingslisting", compact('data_settings'));
    }

 public function EditMethod(string $id)
    {
        $setting = new SettingsService();
        $setting_edit = $setting->EditMethod($id);
        return view("Backend.admin-pages.settingsformUpdate", compact("setting_edit"));
    }

 public function UpdateMethod(Request $request, $id)
    {
        $setting = new SettingsService();
        $setting->UpdateMethod($request, $id);
        return redirect()->route('admin.settingsTable')->with('message', 'Settings updated successfully!');
    }

}
