<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Imports\ProductImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class BackendController extends Controller
{
    public function login()
    {
        return view('backend.login');
    }
    public function forget_password()
    {
        return view('backend.forgot-password');
    }
    public function index()
    {
        return view('backend.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }


 public function import(Request $request)
{
    $request->validate([
        'file' => 'required|file|mimes:xlsx,xls,csv'
    ]);

    $file = $request->file('file');

    $path = $file->store('temp');

    Excel::import(new ProductImport, storage_path("app/{$path}"));

    return response()->json(['success' => 'تم استيراد الملف بنجاح']);
}
}
