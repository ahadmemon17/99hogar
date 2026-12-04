<?php

namespace App\Models;

use App\Helpers\Pagination;
use App\Helpers\General;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Class Page
 *
 * Model for the `page` table.
 * Handles listing pages for admin with search and pagination.
 *
 * @package App\Models
 */
class MainUsers extends Model
{
    /**
     * The name of the table associated with the model.
     *
     * @var string
     */
    protected $table = 'user';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'otp',
        'delete',
        'forgot_otp',
        'otpstatus',
        'user_has_package',
        'usertype',
        'seller_type',
        'view_count',
        'total_view_count',
        'enquiry_count',
        'package_expirydate',
        'temporary_purpose',
        'name',
        'email',
        'phone',
        'password',
        'profile',
        'agent_area',
        'agent_description',
        'area',
        'cname',
        'state',
        'city',
        'facebookurl',
        'pinteresturl',
        'instagramurl',
        'twitterurl',
        'linkedinurl',
        'websiteurl',
        'exclusive_status',
        'created_at',
    ];

    public function Ownerlist($postData)
    {
        $userObj = new MainUsers();
        // ...existing code...
        $query = DB::table('user')
            ->select('user.*', 'cities.city as city_name')
            ->where('user.seller_type', 1)
            ->leftJoin('cities', 'user.city', '=', 'cities.id');
        // ...existing code...        /**/
        $searchText = isset($postData['search']['value']) ? $postData['search']['value'] : '';
        if (strlen($searchText) > 2) {
            $searchText = '%' . $searchText . '%';
            $query->where(function ($query) use ($searchText) {
                $query->where('user.name', 'like', $searchText)
                    ->orWhere('user.email', 'like', $searchText)
                    ->orWhere('user.phone', 'like', $searchText)
                    ->orWhere('cities.city', 'like', $searchText);
            });
        }
        /**/
        $result = (new Pagination())->getDataTable($query, $postData);
        // dd($result);
        $sessionUser = auth()->user();
        $general = new General();
        foreach ($result['data'] as $key => $row) {
            // dd($row);
            $imageUrl = $general->getFileUrl($row->profile, 'profile');
            if ($row->profile) {
                $result['data'][$key]->image = '<a href="upload/profile/' . $row->profile . '" data-toggle="lightbox" data-title="Image" class = "noroute pjax" target = "_blank">
                <img style="width:30px;height:30px" src="' . $imageUrl . '" class="h-auto rounded-circle" alt="blog image"></a>';
            } else {
                $result['data'][$key]->image = '';
            }
            $result['data'][$key]->name = $row->name;
            $result['data'][$key]->email = $row->email;
            $result['data'][$key]->city = $row->city_name;
          
            if($row->seller_type == 1){
                $role = $row->seller_type = 'Owner';
            } elseif($row->seller_type == 2){
                $role =  $row->seller_type = 'Agent';
            } elseif($row->seller_type == 3){
                $role = $row->seller_type = 'Builder';
            } else {
                $role = $row->seller_type = 'User';
            }
            $result['data'][$key]->role = $role;
          
            $result['data'][$key]->type = 
            $row->usertype == 1 ? 'Buyer' : 
            ($row->usertype == 2 ? 'Seller' : 'User');

            $result['data'][$key]->phone = $row->phone;
            $result['data'][$key]->status = $userObj->getStatusBadge($row->status);
            $result['data'][$key]->created_at = $general->dateFormat($row->created_at);
            $result['data'][$key]->updated_at = $general->dateFormat($row->updated_at);

            if (auth()->user()->role == 0) {
                $result['data'][$key]->action = '
            <div class="act-btns"><a href="admin/owner-user/view?id=' . $row->id . '" class="text-body pjax" title="View"><i class="bx bxs-show icon-base"></i></a>;
            <a href="admin/owner-user/update?id=' . $row->id . '" class="text-body pjax" title="Update"><i class="bx bxs-edit icon-base"></i></a>
            <button style=" border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/user/delete" data-id="' . $row->id . '" class="text-body" title="Delete"><i class="bx bxs-trash icon-base"></i></button></div>';
            } else {
                $result['data'][$key]->action = '';
                if ($sessionUser->hasPermission('admin/owner-user/view')) {
                    $result['data'][$key]->action .= '
                    <a href="admin/owner-user/view?id=' . $row->id . '" class="text-body pjax" title="View"><i class="bx bxs-show icon-base"></i></a>&nbsp;</div>';
                }
                if ($sessionUser->hasPermission('admin/owner-user/update')) {
                    $result['data'][$key]->action .= '
                    <a href="admin/owner-user/update?id=' . $row->id . '" class="text-body pjax" title="Update"><i class="bx bxs-edit icon-base"></i></a>';
                }
                if ($sessionUser->hasPermission('admin/owner-user/delete')) {
                    $result['data'][$key]->action .= '
                    <button style=" border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/user/delete" data-id="' . $row->id . '" class="text-body" title="Delete"><i class="bx bxs-trash icon-base"></i></button>';
                }
            }
        }
        return $result;
    }

    public function Agentlist($postData)
    {
        $userObj = new MainUsers();
        $sessionUser = auth()->user();
        $query = DB::table('user')
            ->select('user.*', 'cities.city as city_name')
            ->leftJoin('cities', 'user.city', '=', 'cities.id')
            ->where('user.seller_type', 2);

        $searchText = isset($postData['search']['value']) ? $postData['search']['value'] : '';
        if (strlen($searchText) > 2) {
            $searchText = '%' . $searchText . '%';
            $query->where(function ($query) use ($searchText) {
                $query->where('user.name', 'like', $searchText)
                    ->orWhere('user.email', 'like', $searchText)
                    ->orWhere('user.phone', 'like', $searchText)
                    ->orWhere('cities.city', 'like', $searchText);
            });
        }

        $result = (new Pagination())->getDataTable($query, $postData);
        $general = new General();
        foreach ($result['data'] as $key => $row) {
            if ($row->profile) {
                $imageUrl = $general->getFileUrl($row->profile, 'profile');
                $result['data'][$key]->image = '<img style="width:30px;height:30px" src="' . $imageUrl . '" class="h-auto rounded-circle" alt="Agent profile">';
            } else {
                $result['data'][$key]->image = '';
            }
            $result['data'][$key]->role = 'Agent';
            $result['data'][$key]->type = $row->usertype == 1 ? 'Buyer' : ($row->usertype == 2 ? 'Seller' : 'User');
            $result['data'][$key]->city = $row->city_name;
            $result['data'][$key]->status = $userObj->getStatusBadge($row->status);
            $result['data'][$key]->created_at = $general->dateFormat($row->created_at);
            $result['data'][$key]->action = '<div class="act-btns">';
            if ($sessionUser->hasPermission('admin/agent-user/view')) {
                $result['data'][$key]->action .= '<a href="admin/agent-user/view?id=' . $row->id . '" class="text-body pjax" title="View"><i class="bx bxs-show icon-base"></i></a>';
            }
            if ($sessionUser->hasPermission('admin/agent-user/update')) {
                $result['data'][$key]->action .= '<a href="admin/agent-user/update?id=' . $row->id . '" class="text-body pjax" title="Update"><i class="bx bxs-edit icon-base"></i></a>';
            }
            if ($sessionUser->hasPermission('admin/agent-user/delete')) {
                $result['data'][$key]->action .= '<button style="border:none;background:none" onclick="app.confirmAction(this);" data-action="admin/agent-user/delete" data-id="' . $row->id . '" class="text-body" title="Delete"><i class="bx bxs-trash icon-base"></i></button>';
            }
            $result['data'][$key]->action .= '</div>';
        }

        return $result;
    }

    public function Builderlist($postData)
    {
        $userObj = new MainUsers();
        $query = DB::table('user')
            ->select('user.*', 'cities.city as city_name')
            ->leftJoin('cities', 'user.city', '=', 'cities.id')
            ->where('user.seller_type', 3);

        $searchText = isset($postData['search']['value']) ? $postData['search']['value'] : '';
        if (strlen($searchText) > 2) {
            $searchText = '%' . $searchText . '%';
            $query->where(function ($query) use ($searchText) {
                $query->where('user.name', 'like', $searchText)
                    ->orWhere('user.email', 'like', $searchText)
                    ->orWhere('user.phone', 'like', $searchText)
                    ->orWhere('cities.city', 'like', $searchText);
            });
        }

        $result = (new Pagination())->getDataTable($query, $postData);
        $general = new General();
        foreach ($result['data'] as $key => $row) {
            if ($row->profile) {
                $imageUrl = $general->getFileUrl($row->profile, 'profile');
                $result['data'][$key]->image = '<img style="width:30px;height:30px" src="' . $imageUrl . '" class="h-auto rounded-circle" alt="Builder profile">';
            } else {
                $result['data'][$key]->image = '';
            }
            $result['data'][$key]->role = 'Builder';
            $result['data'][$key]->type = $row->usertype == 1 ? 'Buyer' : ($row->usertype == 2 ? 'Seller' : 'User');
            $result['data'][$key]->city = $row->city_name;
            $result['data'][$key]->status = $userObj->getStatusBadge($row->status);
            $result['data'][$key]->created_at = $general->dateFormat($row->created_at);
            $result['data'][$key]->action = '';
        }

        return $result;
    }

    public function storeAdmin(array $postData): array
    {
        $id = isset($postData['id']) && is_numeric($postData['id']) ? (int) $postData['id'] : null;
        $validator = Validator::make($postData, [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:user,email' . ($id ? ',' . $id : ''),
            'phone' => 'required|digits:10',
            'password' => $id ? 'nullable|string|min:6|max:255' : 'required|string|min:6|max:255',
            'status' => 'required|boolean',
            'seller_type' => 'required|integer|in:1,2,3',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return ['status' => 0, 'message' => $validator->errors()->first()];
        }

        $profile = null;
        if (isset($postData['image']) && $postData['image']->isValid()) {
            $upload = (new General())->uploadFile($postData['image'], 'profile');
            if (!$upload['status']) {
                return $upload;
            }
            $profile = $upload['file_name'];
        }

        $sellerType = (int) $postData['seller_type'];
        $model = $id ? MainUsers::where('seller_type', $sellerType)->find($id) : new MainUsers();
        if (!$model) {
            return ['status' => 0, 'message' => 'Seller not found'];
        }

        $sellerLabels = [1 => 'Owner', 2 => 'Agent', 3 => 'Builder'];
        $sellerRoutes = [
            1 => 'admin/owner-user',
            2 => 'admin/agent-user',
            3 => 'admin/builder-user',
        ];
        $now = now();

        $model->name = trim($postData['first_name'] . ' ' . $postData['last_name']);
        $model->email = $postData['email'];
        $model->phone = $postData['phone'];
        if (!empty($postData['password'])) {
            $model->password = (new \App\Services\AuthService())->encryptPassword($postData['password']);
        }
        if ($profile !== null) {
            $model->profile = $profile;
        }
        $model->seller_type = $sellerType;
        $model->usertype = 2;
        $model->status = $postData['status'];
        $model->country = $postData['country'] ?? null;
        if (!$id) {
            $model->created_at = $now;
        }
        $model->updated_at = $now;
        $model->save();

        return [
            'status' => 1,
            'message' => $sellerLabels[$sellerType] . ($id ? ' updated' : ' created') . ' successfully.',
            'next' => 'load',
            'url' => route($sellerRoutes[$sellerType]),
        ];
    }

    public function getStatusBadge($status)
    {
        return $status == 1 ? '<span class="badge rounded-pill bg-label-success">Active</span>' : '<span class="badge rounded-pill bg-label-danger">Inactive</span>';
    }
    public function city_info()
    {
        return $this->belongsTo(Cities::class, 'city', 'id'); 
    }
}
