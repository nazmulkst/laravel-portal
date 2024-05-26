<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Config;

class ConfigController extends Controller
{
    public function index()
    {
        $configList = Config::all();
        return view('admin.config.index', compact('configList'));
    }
    public function edit()
    {
        $configList = Config::all();
        return view('admin.config.edit', compact('configList'));
    }
    public function update(Request $request)
    {
        $configArray = ['api_url', 'api_key', 'api_password', 'template_url'];
        $request->validate([
            'api_url' => 'required',
            'api_key' => 'required',
            'api_password' => 'required',
            'template_url' => 'required'
        ]);

        foreach ($configArray as $item) {
            $info = Config::where('config_key', $item)->first();
            $info->config_value = $request[$item];
            $info->save();
        }

        // return redirect('/admin/config/index');
        return redirect('/admin/config/index')->with('message', 'Configuration Updated Successfuly.');
    }
}
