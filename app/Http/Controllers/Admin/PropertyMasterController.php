<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Property;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserAuth;
use App\Models\UserActivity;

class PropertyMasterController extends Controller
{
    /**
     * Display the admin dashboard index page.
     *
     * @return \Illuminate\View\View
     */
    public function CategoryIndex()
    {
        return view('admin/property_master/category/index');
    }

    /**
     * List the admins based on the request data.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function CategoryList(Request $request)
    {
        return response()->json((new Category())->listCategory($request->all()));
    }

    /**
     * Show the form for creating a new admin.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $model = new User();
        return view('admin/property_master/category/create', compact('model'));
    }

    /**
     * Show the form for updating an existing admin.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function CategoryUpdate(Request $request)
    {
        $model = Category::find($request->input('id'));
        if (!$model) {
            return redirect('admin/property-master/category')->withError('error', 'No data found');
        }
        return view('admin/property_master/category/update', compact('model'));
    }

    /**
     * Save a new admin or update an existing admin.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function save(Request $request)
    {
        return response()->json((new User())->storeAdmin($request->all()));
    }

    /**
     * Delete an existing admin.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function delete(Request $request)
    {
        $model = User::find($request->input('id'));
        if (!$model) {
            return response()->json(['status' => 0, 'message' => 'No data found']);
        }
        $model->delete();
        return response()->json(['status' => 1, 'message' => 'Data deleted successfully.', 'next' => 'table_refresh']);
    }

    /**
     * View details of a specific admin.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function CategoryView(Request $request)
    {
        $id = $request->input('id');
        $model = Category::where('id', $id)->first();
        return view('admin/property_master/category/view', compact('model'));
    }
}
