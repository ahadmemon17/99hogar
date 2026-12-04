<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MainUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AgentUserController extends Controller
{
    public function index()
    {
        return view('admin/agent_user/index');
    }

    public function list(Request $request)
    {
        return response()->json((new MainUsers())->Agentlist($request->all()));
    }

    public function view(Request $request)
    {
        $model = MainUsers::with('city_info.state.country')
            ->where('seller_type', 2)
            ->findOrFail($request->input('id'));

        return view('admin/agent_user/view', compact('model'));
    }

    public function update(Request $request)
    {
        $model = MainUsers::where('seller_type', 2)->findOrFail($request->input('id'));
        $nameParts = preg_split('/\s+/', trim((string) $model->name), 2);
        $model->first_name = $nameParts[0] ?? '';
        $model->last_name = $nameParts[1] ?? '';
        $model->image = $model->profile;
        $model->role = 4;
        $permission = [];
        $backUrl = route('admin/agent-user');

        return view('admin/user/update', compact('model', 'permission', 'backUrl'));
    }

    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), ['id' => 'required|integer']);
        if ($validator->fails()) {
            return response()->json(['status' => 0, 'message' => $validator->errors()->first()]);
        }

        $model = MainUsers::where('seller_type', 2)->find($request->input('id'));
        if (!$model) {
            return response()->json(['status' => 0, 'message' => 'Agent not found']);
        }

        $model->delete();
        return response()->json(['status' => 1, 'message' => 'Agent deleted successfully.', 'next' => 'table_refresh']);
    }
}