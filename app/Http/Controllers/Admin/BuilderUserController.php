<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MainUsers;
use Illuminate\Http\Request;

class BuilderUserController extends Controller
{
    public function index()
    {
        return view('admin/builder_user/index');
    }

    public function list(Request $request)
    {
        return response()->json((new MainUsers())->Builderlist($request->all()));
    }
}