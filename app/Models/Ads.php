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
class Ads extends Model
{
    /**
     * The name of the table associated with the model.
     *
     * @var string
     */
    protected $table = 'propertypage_banner';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'image',
        'banner_type',
        'number',
        'number_type',
        'site_link',
        'contact_name',
        'contact_email',
        'contact_phone',
    ];
 
    /**
     * Retrieves paginated list of pages for admin with search capability.
     *
     * @param array $postData The data passed for pagination and search.
     * @return array The paginated and formatted list of pages.
     */
    
    public function listAds($postData)
    {
        $userObj = new Ads();

        $query = DB::table('propertypage_banner')->select('*');
        $searchText = isset($postData['search']['value']) ? $postData['search']['value'] : '';
        if (strlen($searchText) > 2) {
            $searchText = '%' . $searchText . '%';
            $query->where("banner_type", 'like', $searchText);
        }
        /**/
        $result = (new Pagination())->getDataTable($query, $postData);
        $sessionUser = auth()->user();
        $general = new General();
        foreach ($result['data'] as $key => $row) {

               $imagePath = public_path('upload/ads/' . $row->image);

               $imageUrl = (!empty($row->image) && file_exists($imagePath)) 
               ? asset('upload/ads/' . $row->image) 
               : asset('upload/profile/no-image.jpg');
            //   dd($imageUrl);die; 
            if ($row->image) {
                $result['data'][$key]->Image = '<a href="upload/ads/' . $row->image . '" data-toggle="lightbox" data-title="Image" class = "noroute pjax" target = "_blank">
                <img style="width:100px;height:100px" src="' . $imageUrl . '" class="h-auto" alt="blog image"></a>';
            }
               $result['data'][$key]->type_of_page = match ($row->banner_type) {
               1 => 'Agent List Page',
               2 => 'Property List Page',
               3 => 'Home Page',
               null => 'All Page',
                0 => 'All Page',
               default => 'All Page',
               };
             $result['data'][$key]->view_number_set = (!empty($row->number)) 
    ? $row->number 
    : 'No number set';
    $result['data'][$key]->created_at = $row->created_at ? date('d M Y', strtotime($row->created_at)) : '';

            if (auth()->user()->role == 0) {
                $result['data'][$key]->action = '<div class="act-btns">
                <a href="admin/advrtisement/view?id=' . $row->id . '" class="text-body pjax" title="View"><i class="bx bxs-show icon-base"></i></a>&nbsp;
                <a href="admin/advrtisement/update?id=' . $row->id . '" class="text-body pjax" title="Update"><i class="bx bxs-edit icon-base"></i></a>
                <button style=" border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/advrtisement/delete" data-id="' . $row->id . '" class="text-body pjax" title="Delete"><i class="bx bxs-trash icon-base"></i></button></div>';
            } else {
                $result['data'][$key]->action = '';
                if ($sessionUser->hasPermission('admin/advrtisement/view')) {
                    $result['data'][$key]->action .= '
                    <a href="admin/advrtisement/view?id=' . $row->id . '" class="text-body  pjax" title="View"><i class="bx bxs-show icon-base"></i></a>&nbsp;';
                }
                if ($sessionUser->hasPermission('admin/advrtisement/update')) {
                    $result['data'][$key]->action .= '
                    <a href="admin/advrtisement/update?id=' . $row->id . '" class="text-body pjax" title="Update"><i class="bx bxs-edit icon-base"></i></a>';
                }
                if ($sessionUser->hasPermission('admin/advrtisement/delete')) {
                    $result['data'][$key]->action .= '
                    <button style=" border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/advrtisement/delete" data-id="' . $row->id . '" class="text-body" title="Delete"><i class="bx bxs-trash icon-base"></i></button>';
                }
            }
        }
        return $result;
    }

    public function storeads(array $postData): array
    {

        $general = new General();
        $id = $postData['id'] ?? null;

        // Define validation rules
//         $rules = [
//             'first_name' => 'required|string|max:255',
//             'last_name' => 'required|string|max:255',
//             'email' => 'required|email|max:255|unique:user,email,' . $id,
//             'phone' => 'required|digits:10|numeric',
//             'status' => 'required|boolean',
//             'permission' => 'required|array',
//             'role' => 'required|string|max:255',
//         ];

        // Add specific rules for new admin creation
        $rules = [
            'site_link' => 'nullable|url|max:2048',
            'contact_name' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:32',
        ];
        if (!$id) {
            $rules['image'] = 'required|image|mimes:jpeg,png,jpg,gif|max:2048';
        } else {
            $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';
        }

        // Validate the data
        $validator = Validator::make($postData, $rules);
        if ($validator->fails()) {
            return [
                'status' => 0,
                'message' => $validator->errors()->first()
            ];
        }

        // Find or create a new user instance
        $model = $id ? Ads::find($id) : new Ads();

        // Handle profile image upload
        if (isset($postData['image']) && $postData['image']->isValid()) {
            $uploadResult = $general->uploadFile($postData['image'], 'ads');
            if (!$uploadResult['status']) {
                return $uploadResult;
            }
            $image = $uploadResult['file_name'];
            if ($image) {
                if ($model->image) {
                    $general->deleteFile($model->image, 'ads');
                }
                $model->image = $image;
            }
        }
//         dd($postData);
        // Set model attributes using the actual integer values from the form.
        // Casting to bool would turn values like 3, 2, or 1 into 1, which corrupts the banner type.
        $model->banner_type = isset($postData['ads_type']) ? (int) $postData['ads_type'] : 0;
        $model->number = isset($postData['set_number']) ? (int) $postData['set_number'] : 0;
        $siteLink = trim((string) ($postData['site_link'] ?? ''));
        $model->site_link = $siteLink === '' ? null : $siteLink;
        $model->contact_name = trim((string) ($postData['contact_name'] ?? '')) ?: null;
        $model->contact_email = trim((string) ($postData['contact_email'] ?? '')) ?: null;
        $model->contact_phone = trim((string) ($postData['contact_phone'] ?? '')) ?: null;
        $model->save();
        // Set response message
        $message = $id ? 'Ads updated successfully.' : 'Ads created successfully.';
        return [
            'status' => 1,
            'message' => $message,
            'next' => 'load',
            'url' => 'admin/advrtisement'
        ];
    }


}