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
class Category extends Model
{
    /**
     * The name of the table associated with the model.
     *
     * @var string
     */
    protected $table = 'category';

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
    protected $fillable = ['category_name', 'created_at'];

    /**
     * Retrieves paginated list of pages for admin with search capability.
     *
     * @param array $postData The data passed for pagination and search.
     * @return array The paginated and formatted list of pages.
     */ 
    public function listCategory($postData)
    {
        $userObj = new Category();

        $query = DB::table('category')->select('*');
        $searchText = isset($postData['search']['value']) ? $postData['search']['value'] : '';
        if (strlen($searchText) > 2) {
            $searchText = '%' . $searchText . '%';
            $query->where("category_name", 'like', $searchText);
        }
        /**/
        $result = (new Pagination())->getDataTable($query, $postData);
        $sessionUser = auth()->user();
        $general = new General();
        foreach ($result['data'] as $key => $row) {
            $result['data'][$key]->category_name = $row->category_name;

            if (auth()->user()->role == 0) {
                $result['data'][$key]->action = '<div class="act-btns">
                <a href="admin/property-master/make-category/view?id=' . $row->id . '" class="text-body pjax" title="View"><i class="bx bxs-show icon-base"></i></a>&nbsp;
                <a href="admin/property-master/make-category/update?id=' . $row->id . '" class="text-body pjax" title="Update"><i class="bx bxs-edit icon-base"></i></a>
                <button style=" border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property-master/make-category/delete" data-id="' . $row->id . '" class="text-body pjax" title="Delete"><i class="bx bxs-trash icon-base"></i></button></div>';
            } else {
                $result['data'][$key]->action = '';
                if ($sessionUser->hasPermission('admin/property-master/make-category/view')) {
                    $result['data'][$key]->action .= '
                    <a href="admin/property-master/make-category/view?id=' . $row->id . '" class="text-body  pjax" title="View"><i class="bx bxs-show icon-base"></i></a>&nbsp;';
                }
                if ($sessionUser->hasPermission('admin/property-master/category/upadte')) {
                    $result['data'][$key]->action .= '
                    <a href="admin/property-master/category/upadte?id=' . $row->id . '" class="text-body pjax" title="Update"><i class="bx bxs-edit icon-base"></i></a>';
                }
                if ($sessionUser->hasPermission('admin/property-master/make-category/delete')) {
                    $result['data'][$key]->action .= '
                    <button style=" border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property-master/make-category/delete" data-id="' . $row->id . '" class="text-body" title="Delete"><i class="bx bxs-trash icon-base"></i></button>';
                }
            }
        }
        return $result;
    }
    
}