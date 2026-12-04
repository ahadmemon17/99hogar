<?php

namespace App\Models;

use App\Helpers\Pagination;
use App\Helpers\General;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * Class Page
 *
 * Model for the `page` table.
 * Handles listing pages for admin with search and pagination.
 *
 * @package App\Models
 */
class Property extends Model
{
    /**
     * The name of the table associated with the model.
     *
     * @var string
     */
    protected $table = 'property';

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
        'sortname',
        'featured_status',
        'popular_status',
        'posted_by',
        'user_id',
        'status',
        'property_name',
        'purpose',
        'pantry',
        'category',
        'property_type',
        'state',
        'city',
        'area',
        'society_apartment',
        'house_no',
        'floor_no',
        'address',
        'bedroomtype',
        'noofbedroom',
        'noofbathrooms',
        'noofbalconies',
        'carpetarea',
        'carpetareafrom',
        'carpetareato',
        'carpet_area_type',
        'furnishing_status',
        'totalfloor',
        'property_on_floor',
        'construction_status',
        'age_of_property',
        'property_images',
        'first_image',
        'brochure',
        'youtubelink',
        'expectedprice',
        'pricepersqft',
        'pricepersqftfrom',
        'pricepersqftto',
        'description_of_property',
        'charge_brokerage',
        'brokerage',
        'property_features',
        'society_features',
        'property_facing',
        'location_advantages',
        'cabin',
        'work_station',
        'confrence_room',
        'alloted_parking',
        'private_washroom',
        'common_washroom',
        'phone',
        'alt_phone',
        'email',
        'add_date',
        'expire_date',
        'view_count',
        'delete',
        'deactivated_property'
    ];
    // Property Model
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function stateRecord()
    {
        return $this->belongsTo(States::class, 'state');
    }

    public function cityRecord()
    {
        return $this->belongsTo(Cities::class, 'city');
    }

    public function areaRecord()
    {
        return $this->belongsTo(Area::class, 'area');
    }

    public function typeRecord()
    {
        return $this->belongsTo(PropertyTypes::class, 'property_type');
    }

    public function listAdmin_property($postData)
    {
        $userObj = new Property();

        $query = DB::table('property')
            ->where('delete', 0)
            ->leftJoin('user', 'user.id', '=', 'property.user_id')  // Use LEFT JOIN to avoid exclusion
            ->leftJoin('property_type', 'property_type.id', '=', 'property.property_type')  // Use LEFT JOIN
            ->select(
                'property.*',
                'user.first_name as user_first_name',
                'user.last_name as user_last_name',
                'user.email as user_email',
                'user.phone as user_phone',
                'property_type.property_type_name as property_type_name'
            );

        // $properties = $query->get();  // Fetch all records without pagination

        // dd($properties);  // Debugging: Dump all records


        /**/
        $searchText = isset($postData['search']['value']) ? $postData['search']['value'] : '';
        if (strlen($searchText) > 2) {
            $searchText = '%' . $searchText . '%';

            $query->where(function ($query) use ($searchText) {
                $query->where('property_name', 'like', $searchText)
                    ->orWhere('address', 'like', $searchText);
            });
        }

        /**/
        $result = (new Pagination())->getDataTable($query, $postData);

        $sessionUser = auth()->user();
        $general = new General();
        foreach ($result['data'] as $key => $row) {
            $imageUrl = asset('uploads/property_add/' . $row->first_image);
            $noImage  = asset('upload/no-image.jpg'); // default image

            if ($row->first_image) {
                $result['data'][$key]->image = '
    <a href="' . $imageUrl . '" data-toggle="lightbox" data-title="Image" class="noroute pjax" target="_blank">
        <img 
            src="' . $imageUrl . '" 
            onerror="this.onerror=null;this.src=\'' . $noImage . '\';"
            style="width:100px;height:100px"
            class="h-auto"
            alt="property image">
    </a>';
            } else {
                $result['data'][$key]->image = '
        <img src="' . $noImage . '" style="width:100px;height:100px" alt="no image">';
            }
            // $result['data'][$key]->image = 'no image';
            $result['data'][$key]->property_title = $row->property_name;
            $result['data'][$key]->Address = $row->address;
            $result['data'][$key]->Price = $row->expectedprice;
            $result['data'][$key]->Date_Published = $row->add_date;
            $result['data'][$key]->Username = $row->user_first_name . ' ' . $row->user_last_name;
            $result['data'][$key]->Contact_Details = 'Email:  ' . $row->user_email . '<br> Phone: ' . $row->user_phone;
            $result['data'][$key]->Purpose = ($row->purpose == 2) ? 'Sale' : (($row->purpose == 3) ? 'Rent' : 'Unknown');
            $result['data'][$key]->Category = ($row->category == 1) ? 'Residential' : (($row->category == 2) ? 'Commercial' : 'Unknown');
            $result['data'][$key]->property_Type = $row->property_type_name;

            $result['data'][$key]->Posted_By =
                ($row->posted_by == 1) ? 'Owner' : (($row->posted_by == 2) ? 'Agent' : (($row->posted_by == 3) ? 'Builder' : 'Unknown'));

            if ($row->status == 0) {
                $result['data'][$key]->Status =
                    '<span class="badge rounded-pill bg-label-warning">Pending</span>';
            } elseif ($row->status == 1) {
                $result['data'][$key]->Status =
                    '<span class="badge rounded-pill bg-label-success">Approved</span>';
            } elseif ($row->status == 2) {
                $result['data'][$key]->Status =
                    '<span class="badge rounded-pill bg-label-danger">Rejected</span>';
            }

            if (auth()->user()->role == 0) {
                $result['data'][$key]->action = '
        <div class="act-btns">
            <a href="admin/property-list/view?id=' . $row->id . '" class="text-body pjax" title="View">
                <i class="bx bxs-show icon-base"></i>
            </a>
            <a href="admin/pending-property/update?id=' . $row->id . '" class="text-body pjax" title="Update">
                <i class="bx bxs-edit icon-base"></i>
            </a>
            <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/pending-property/delete" data-id="' . $row->id . '" class="text-body" title="Delete">
                <i class="bx bxs-trash icon-base"></i>
            </button>';

                // Add Featured and Popular buttons ONLY when status is 1
                // Add Featured and Popular buttons ONLY when status is 1
                if ($row->status == 1) {

                    $result['data'][$key]->action .= '
    <div class="dropdown d-inline">
        <button class="btn btn-sm p-0 border-0 bg-transparent" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bx bx-dots-vertical-rounded icon-base"></i>
        </button>

        <ul class="dropdown-menu dropdown-menu-end">';

                    // ---------------- Top Location ----------------
                    if ($row->featured_status == 1) {
                        $result['data'][$key]->action .= '
            <li>
                <button class="dropdown-item"
                    onclick="app.confirmAction(this);"
                    data-action="admin/property/make-featured"
                    data-id="' . $row->id . '"
                    title="Remove Top Location">
                    <i class="bx bxs-star"></i> Remove Top Location
                </button>
            </li>';
                    } else {
                        $result['data'][$key]->action .= '
            <li>
                <button class="dropdown-item"
                    onclick="app.confirmAction(this);"
                    data-action="admin/property/make-featured"
                    data-id="' . $row->id . '"
                    title="Make Top Location">
                    <i class="bx bxs-star"></i> Make Top Location
                </button>
            </li>';
                    }

                    // ---------------- POPULAR ----------------
                    if ($row->popular_status == 1) {
                        $result['data'][$key]->action .= '
            <li>
                <button class="dropdown-item"
                    onclick="app.confirmAction(this);"
                    data-action="admin/property/make-popular"
                    data-id="' . $row->id . '"
                    title="Remove Exclusive ">
                    <i class="bx bxs-hot"></i> Remove Exclusive
                </button>
            </li>';
                    } else {
                        $result['data'][$key]->action .= '
            <li>
                <button class="dropdown-item"
                    onclick="app.confirmAction(this);"
                    data-action="admin/property/make-popular"
                    data-id="' . $row->id . '"
                    title="Make Exclusive">
                    <i class="bx bxs-hot"></i> Make Exclusive
                </button>
            </li>';
                    }

                    // ---------------- TOP PROJECT (NO LOGIC CHANGED) ----------------
                    if ($row->top_project_status == 1) {
                        if ($sessionUser->hasPermission('admin/property/remove-top-project')) {
                            $result['data'][$key]->action .= '
                <li>
                    <button class="dropdown-item"
                        onclick="app.confirmAction(this);"
                        data-action="admin/property/make-top-project"
                        data-id="' . $row->id . '"
                        title="Remove Top Project">
                        <i class="bx bxs-medal"></i> Remove top project
                    </button>
                </li>';
                        }
                    } else {
                        if ($sessionUser->hasPermission('admin/property/make-top-project')) {
                            $result['data'][$key]->action .= '
                <li>
                    <button class="dropdown-item"
                        onclick="app.confirmAction(this);"
                        data-action="admin/property/make-top-project"
                        data-id="' . $row->id . '"
                        title="Make Top Project">
                        <i class="bx bxs-medal"></i> Make top project
                    </button>
                </li>';
                        }
                    }

                    $result['data'][$key]->action .= '
        </ul>
    </div>';
                }

                $result['data'][$key]->action .= '</div>';
            } else {
                $result['data'][$key]->action = '';

                if ($sessionUser->hasPermission('admin/property-list/view')) {
                    $result['data'][$key]->action .= '
            <a href="admin/property-list/view?id=' . $row->id . '" class="text-body pjax" title="View">
                <i class="bx bxs-show icon-base"></i>
            </a>&nbsp;';
                }

                if ($sessionUser->hasPermission('admin/pending-property/update')) {
                    $result['data'][$key]->action .= '
            <a href="admin/pending-property/update?id=' . $row->id . '" class="text-body pjax" title="Update">
                <i class="bx bxs-edit icon-base"></i>
            </a>';
                }

                if ($sessionUser->hasPermission('admin/pending-property/delete')) {
                    $result['data'][$key]->action .= '
            <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/pending-property/delete" data-id="' . $row->id . '" class="text-body" title="Delete">
                <i class="bx bxs-trash icon-base"></i>
            </button>';
                }

                // Add Featured and Popular buttons ONLY when status is 1
                // Add Featured and Popular buttons ONLY when status is 1
                if ($row->status == 1) {

                    $result['data'][$key]->action .= '
    <div class="dropdown d-inline">
        <button class="btn btn-sm p-0 border-0 bg-transparent" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bx bx-dots-vertical-rounded icon-base"></i>
        </button>

        <ul class="dropdown-menu dropdown-menu-end">';

                    // ---------------- Top Location ----------------
                    if ($row->featured_status == 1) {
                        $result['data'][$key]->action .= '
            <li>
                <button class="dropdown-item"
                    onclick="app.confirmAction(this);"
                    data-action="admin/property/make-featured"
                    data-id="' . $row->id . '"
                    title="Remove Top Location">
                    <i class="bx bxs-star"></i> Remove Top Location
                </button>
            </li>';
                    } else {
                        $result['data'][$key]->action .= '
            <li>
                <button class="dropdown-item"
                    onclick="app.confirmAction(this);"
                    data-action="admin/property/make-featured"
                    data-id="' . $row->id . '"
                    title="Make Top Location">
                    <i class="bx bxs-star"></i> Make Top Location
                </button>
            </li>';
                    }

                    // ---------------- POPULAR ----------------
                    if ($row->popular_status == 1) {
                        $result['data'][$key]->action .= '
            <li>
                <button class="dropdown-item"
                    onclick="app.confirmAction(this);"
                    data-action="admin/property/make-popular"
                    data-id="' . $row->id . '"
                    title="Remove Exclusive">
                    <i class="bx bxs-hot"></i> Remove Exclusive
                </button>
            </li>';
                    } else {
                        $result['data'][$key]->action .= '
            <li>
                <button class="dropdown-item"
                    onclick="app.confirmAction(this);"
                    data-action="admin/property/make-popular"
                    data-id="' . $row->id . '"
                    title="Make Exclusive">
                    <i class="bx bxs-hot"></i> Make Exclusive
                </button>
            </li>';
                    }

                    // ---------------- TOP PROJECT (NO LOGIC CHANGED) ----------------
                    if ($row->top_project_status == 1) {
                        if ($sessionUser->hasPermission('admin/property/remove-top-project')) {
                            $result['data'][$key]->action .= '
                <li>
                    <button class="dropdown-item"
                        onclick="app.confirmAction(this);"
                        data-action="admin/property/make-top-project"
                        data-id="' . $row->id . '"
                        title="Remove Top Project">
                        <i class="bx bxs-medal"></i> Remove top project
                    </button>
                </li>';
                        }
                    } else {
                        if ($sessionUser->hasPermission('admin/property/make-top-project')) {
                            $result['data'][$key]->action .= '
                <li>
                    <button class="dropdown-item"
                        onclick="app.confirmAction(this);"
                        data-action="admin/property/make-top-project"
                        data-id="' . $row->id . '"
                        title="Make Top Project">
                        <i class="bx bxs-medal"></i> Make top project
                    </button>
                </li>';
                        }
                    }

                    $result['data'][$key]->action .= '
        </ul>
    </div>';
                }
            }
        }
        return $result;
    }

    public function listAdmin_panding_property($postData)
    {
        $userObj = new Property();

        $query = DB::table('property')
            ->where('delete', 0)
            ->leftJoin('user', 'user.id', '=', 'property.user_id')  // Use LEFT JOIN to avoid exclusion
            ->leftJoin('property_type', 'property_type.id', '=', 'property.property_type')  // Use LEFT JOIN
            ->where('property.status', '=', 0) // Add this line to filter by status = 1
            ->select(
                'property.*',
                'user.first_name as user_first_name',
                'user.last_name as user_last_name',
                'user.email as user_email',
                'user.phone as user_phone',
                'property_type.property_type_name as property_type_name'
            );

        /**/
        $searchText = isset($postData['search']['value']) ? $postData['search']['value'] : '';
        if (strlen($searchText) > 2) {
            $searchText = '%' . $searchText . '%';

            $query->where(function ($query) use ($searchText) {
                $query->where('property_name', 'like', $searchText)
                    ->orWhere('address', 'like', $searchText);
            });
        }

        /**/
        $result = (new Pagination())->getDataTable($query, $postData);

        $sessionUser = auth()->user();
        $general = new General();
        foreach ($result['data'] as $key => $row) {
            $imageUrl = asset('uploads/property_add/' . $row->first_image);
            $noImage  = asset('upload/no-image.jpg'); // default image

            if ($row->first_image) {
                $result['data'][$key]->image = '
    <a href="' . $imageUrl . '" data-toggle="lightbox" data-title="Image" class="noroute pjax" target="_blank">
        <img 
            src="' . $imageUrl . '" 
            onerror="this.onerror=null;this.src=\'' . $noImage . '\';"
            style="width:100px;height:100px"
            class="h-auto"
            alt="property image">
    </a>';
            } else {
                $result['data'][$key]->image = '
        <img src="' . $noImage . '" style="width:100px;height:100px" alt="no image">';
            }
            // $result['data'][$key]->image = 'no image';
            $result['data'][$key]->property_title = $row->property_name;
            $result['data'][$key]->Address = $row->address;
            $result['data'][$key]->Price = $row->expectedprice;
            $result['data'][$key]->Date_Published = $row->add_date;
            $result['data'][$key]->Username = $row->user_first_name . ' ' . $row->user_last_name;
            $result['data'][$key]->Contact_Details = 'Email:  ' . $row->user_email . '<br> Phone: ' . $row->user_phone;
            $result['data'][$key]->Purpose = ($row->purpose == 2) ? 'Sale' : (($row->purpose == 3) ? 'Rent' : 'Unknown');
            $result['data'][$key]->Category = ($row->category == 1) ? 'Residential' : (($row->category == 2) ? 'Commercial' : 'Unknown');
            $result['data'][$key]->property_Type = $row->property_type_name;

            $result['data'][$key]->Posted_By =
                ($row->posted_by == 1) ? 'Owner' : (($row->posted_by == 2) ? 'Agent' : (($row->posted_by == 3) ? 'Builder' : 'Unknown'));

            if ($row->status == 0) {
                $result['data'][$key]->Status =
                    '<span class="badge rounded-pill bg-label-warning">Pending</span>';
            } elseif ($row->status == 1) {
                $result['data'][$key]->Status =
                    '<span class="badge rounded-pill bg-label-success">Approved</span>';
            } elseif ($row->status == 2) {
                $result['data'][$key]->Status =
                    '<span class="badge rounded-pill bg-label-danger">Rejected</span>';
            }

            if (auth()->user()->role == 0) {
                $result['data'][$key]->action = '
        <div class="act-btns">
            <a href="admin/property-list/view?id=' . $row->id . '" class="text-body pjax" title="View">
                <i class="bx bxs-show icon-base"></i>
            </a>
            <a href="admin/pending-property/update?id=' . $row->id . '" class="text-body pjax" title="Update">
                <i class="bx bxs-edit icon-base"></i>
            </a>
            <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/pending-property/delete" data-id="' . $row->id . '" class="text-body" title="Delete">
                <i class="bx bxs-trash icon-base"></i>
            </button>';

                // Add Featured and Popular buttons ONLY when status is 1
                if ($row->status == 1) {

                    // Check if the property is already featured
                    if ($row->featured_status == 1) {
                        $result['data'][$key]->action .= '
                <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/remove-featured" data-id="' . $row->id . '" class="text-body" title="Remove Featured">
                    <i class="bx bxs-star icon-base"></i> Remove Featured
                </button> ';
                    } else {
                        $result['data'][$key]->action .= '
                <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/make-featured" data-id="' . $row->id . '" class="text-body" title="Make Featured">
                    <i class="bx bxs-star icon-base"></i> Make Featured
                </button> ';
                    }

                    // Check if the property is already popular
                    if ($row->popular_status == 1) {
                        $result['data'][$key]->action .= '
                <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/remove-popular" data-id="' . $row->id . '" class="text-body" title="Remove Popular">
                    <i class="bx bxs-hot icon-base"></i> Remove Popular
                </button> ';
                    } else {
                        $result['data'][$key]->action .= '
                <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/make-popular" data-id="' . $row->id . '" class="text-body" title="Make Popular">
                    <i class="bx bxs-hot icon-base"></i> Make Popular
                </button> ';
                    }
                }

                $result['data'][$key]->action .= '</div>';
            } else {
                $result['data'][$key]->action = '';

                if ($sessionUser->hasPermission('admin/property-list/view')) {
                    $result['data'][$key]->action .= '
            <a href="admin/property-list/view?id=' . $row->id . '" class="text-body pjax" title="View">
                <i class="bx bxs-show icon-base"></i>
            </a>&nbsp;';
                }

                if ($sessionUser->hasPermission('admin/pending-property/update')) {
                    $result['data'][$key]->action .= '
            <a href="admin/pending-property/update?id=' . $row->id . '" class="text-body pjax" title="Update">
                <i class="bx bxs-edit icon-base"></i>
            </a>';
                }

                if ($sessionUser->hasPermission('admin/pending-property/delete')) {
                    $result['data'][$key]->action .= '
            <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/pending-property/delete" data-id="' . $row->id . '" class="text-body" title="Delete">
                <i class="bx bxs-trash icon-base"></i>
            </button>';
                }

                // Add Featured and Popular buttons ONLY when status is 1
                if ($row->status == 1) {

                    // Check if the property is already featured
                    if ($row->featured_status == 1) {
                        if ($sessionUser->hasPermission('admin/property/remove-featured')) {
                            $result['data'][$key]->action .= '
                    <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/remove-featured" data-id="' . $row->id . '" class="text-body" title="Remove Featured">
                        <i class="bx bxs-star icon-base"></i> Remove Featured
                    </button> ';
                        }
                    } else {
                        if ($sessionUser->hasPermission('admin/property/make-featured')) {
                            $result['data'][$key]->action .= '
                    <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/make-featured" data-id="' . $row->id . '" class="text-body" title="Make Featured">
                        <i class="bx bxs-star icon-base"></i> Make Featured
                    </button> ';
                        }
                    }

                    // Check if the property is already popular
                    if ($row->popular_status == 1) {
                        if ($sessionUser->hasPermission('admin/property/remove-popular')) {
                            $result['data'][$key]->action .= '
                    <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/remove-popular" data-id="' . $row->id . '" class="text-body" title="Remove Popular">
                        <i class="bx bxs-hot icon-base"></i> Remove Popular
                    </button> ';
                        }
                    } else {
                        if ($sessionUser->hasPermission('admin/property/make-popular')) {
                            $result['data'][$key]->action .= '
                    <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/make-popular" data-id="' . $row->id . '" class="text-body" title="Make Popular">
                        <i class="bx bxs-hot icon-base"></i> Make Popular
                    </button> ';
                        }
                    }
                }
            }
        }
        return $result;
    }


    public function listAdmin_approved_property($postData)
    {
        $userObj = new Property();

        $query = DB::table('property')
            ->where('delete', 0)
            ->leftJoin('user', 'user.id', '=', 'property.user_id')  // Use LEFT JOIN to avoid exclusion
            ->leftJoin('property_type', 'property_type.id', '=', 'property.property_type')  // Use LEFT JOIN
            ->where('property.status', '=', 1) // Add this line to filter by status = 1
            ->select(
                'property.*',
                'user.first_name as user_first_name',
                'user.last_name as user_last_name',
                'user.email as user_email',
                'user.phone as user_phone',
                'property_type.property_type_name as property_type_name'
            );



        /**/
        $searchText = isset($postData['search']['value']) ? $postData['search']['value'] : '';
        if (strlen($searchText) > 2) {
            $searchText = '%' . $searchText . '%';

            $query->where(function ($query) use ($searchText) {
                $query->where('property_name', 'like', $searchText)
                    ->orWhere('address', 'like', $searchText);
            });
        }

        /**/
        $result = (new Pagination())->getDataTable($query, $postData);

        $sessionUser = auth()->user();
        $general = new General();
        foreach ($result['data'] as $key => $row) {
            $imageUrl = asset('uploads/property_add/' . $row->first_image);
            $noImage  = asset('upload/no-image.jpg'); // default image

            if ($row->first_image) {
                $result['data'][$key]->image = '
    <a href="' . $imageUrl . '" data-toggle="lightbox" data-title="Image" class="noroute pjax" target="_blank">
        <img 
            src="' . $imageUrl . '" 
            onerror="this.onerror=null;this.src=\'' . $noImage . '\';"
            style="width:100px;height:100px"
            class="h-auto"
            alt="property image">
    </a>';
            } else {
                $result['data'][$key]->image = '
        <img src="' . $noImage . '" style="width:100px;height:100px" alt="no image">';
            }
            // $result['data'][$key]->image = 'no image';
            $result['data'][$key]->property_title = $row->property_name;
            $result['data'][$key]->Address = $row->address;
            $result['data'][$key]->Price = $row->expectedprice;
            $result['data'][$key]->Date_Published = $row->add_date;
            $result['data'][$key]->Username = $row->user_first_name . ' ' . $row->user_last_name;
            $result['data'][$key]->Contact_Details = 'Email:  ' . $row->user_email . '<br> Phone: ' . $row->user_phone;
            $result['data'][$key]->Purpose = ($row->purpose == 1) ? 'Sale' : (($row->purpose == 2) ? 'Rent' : 'Unknown');
            $result['data'][$key]->Category = ($row->category == 1) ? 'Residential' : (($row->category == 2) ? 'Commercial' : 'Unknown');
            $result['data'][$key]->property_Type = $row->property_type_name;

            $result['data'][$key]->Posted_By =
                ($row->posted_by == 1) ? 'Owner' : (($row->posted_by == 2) ? 'Agent' : (($row->posted_by == 3) ? 'Builder' : 'Unknown'));

            if ($row->status == 0) {
                $result['data'][$key]->Status =
                    '<span class="badge rounded-pill bg-label-warning">Pending</span>';
            } elseif ($row->status == 1) {
                $result['data'][$key]->Status =
                    '<span class="badge rounded-pill bg-label-success">Approved</span>';
            } elseif ($row->status == 2) {
                $result['data'][$key]->Status =
                    '<span class="badge rounded-pill bg-label-danger">Rejected</span>';
            }

            if (auth()->user()->role == 0) {
                $result['data'][$key]->action = '
        <div class="act-btns">
            <a href="admin/property-list/view?id=' . $row->id . '" class="text-body pjax" title="View">
                <i class="bx bxs-show icon-base"></i>
            </a>
            <a href="admin/pending-property/update?id=' . $row->id . '" class="text-body pjax" title="Update">
                <i class="bx bxs-edit icon-base"></i>
            </a>
            <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/pending-property/delete" data-id="' . $row->id . '" class="text-body" title="Delete">
                <i class="bx bxs-trash icon-base"></i>
            </button>';

                // Add Featured and Popular buttons ONLY when status is 1
                if ($row->status == 1) {

                    // Check if the property is already featured
                    if ($row->featured_status == 1) {
                        $result['data'][$key]->action .= '
                <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/remove-featured" data-id="' . $row->id . '" class="text-body" title="Remove Featured">
                    <i class="bx bxs-star icon-base"></i> Remove Featured
                </button> ';
                    } else {
                        $result['data'][$key]->action .= '
                <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/make-featured" data-id="' . $row->id . '" class="text-body" title="Make Featured">
                    <i class="bx bxs-star icon-base"></i> Make Featured
                </button> ';
                    }

                    // Check if the property is already popular
                    if ($row->popular_status == 1) {
                        $result['data'][$key]->action .= '
                <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/remove-popular" data-id="' . $row->id . '" class="text-body" title="Remove Popular">
                    <i class="bx bxs-hot icon-base"></i> Remove Popular
                </button> ';
                    } else {
                        $result['data'][$key]->action .= '
                <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/make-popular" data-id="' . $row->id . '" class="text-body" title="Make Popular">
                    <i class="bx bxs-hot icon-base"></i> Make Popular
                </button> ';
                    }
                }

                $result['data'][$key]->action .= '</div>';
            } else {
                $result['data'][$key]->action = '';

                if ($sessionUser->hasPermission('admin/property-list/view')) {
                    $result['data'][$key]->action .= '
            <a href="admin/property-list/view?id=' . $row->id . '" class="text-body pjax" title="View">
                <i class="bx bxs-show icon-base"></i>
            </a>&nbsp;';
                }

                if ($sessionUser->hasPermission('admin/pending-property/update')) {
                    $result['data'][$key]->action .= '
            <a href="admin/pending-property/update?id=' . $row->id . '" class="text-body pjax" title="Update">
                <i class="bx bxs-edit icon-base"></i>
            </a>';
                }

                if ($sessionUser->hasPermission('admin/pending-property/delete')) {
                    $result['data'][$key]->action .= '
            <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/pending-property/delete" data-id="' . $row->id . '" class="text-body" title="Delete">
                <i class="bx bxs-trash icon-base"></i>
            </button>';
                }

                // Add Featured and Popular buttons ONLY when status is 1
                if ($row->status == 1) {

                    // Check if the property is already featured
                    if ($row->featured_status == 1) {
                        if ($sessionUser->hasPermission('admin/property/remove-featured')) {
                            $result['data'][$key]->action .= '
                    <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/remove-featured" data-id="' . $row->id . '" class="text-body" title="Remove Featured">
                        <i class="bx bxs-star icon-base"></i> Remove Featured
                    </button> ';
                        }
                    } else {
                        if ($sessionUser->hasPermission('admin/property/make-featured')) {
                            $result['data'][$key]->action .= '
                    <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/make-featured" data-id="' . $row->id . '" class="text-body" title="Make Featured">
                        <i class="bx bxs-star icon-base"></i> Make Featured
                    </button> ';
                        }
                    }

                    // Check if the property is already popular
                    if ($row->popular_status == 1) {
                        if ($sessionUser->hasPermission('admin/property/remove-popular')) {
                            $result['data'][$key]->action .= '
                    <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/remove-popular" data-id="' . $row->id . '" class="text-body" title="Remove Popular">
                        <i class="bx bxs-hot icon-base"></i> Remove Popular
                    </button> ';
                        }
                    } else {
                        if ($sessionUser->hasPermission('admin/property/make-popular')) {
                            $result['data'][$key]->action .= '
                    <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/make-popular" data-id="' . $row->id . '" class="text-body" title="Make Popular">
                        <i class="bx bxs-hot icon-base"></i> Make Popular
                    </button> ';
                        }
                    }
                }
            }
        }
        return $result;
    }
    public function listAdmin_deleted_property($postData)
    {
        $userObj = new Property();
        $query = DB::table('property')
            ->leftJoin('user', 'user.id', '=', 'property.user_id')  // Use LEFT JOIN to avoid exclusion
            ->leftJoin('property_type', 'property_type.id', '=', 'property.property_type')  // Use LEFT JOIN
            ->where('property.delete', '=', 1) // Add this line to filter by status = 1
            ->select(
                'property.*',
                'user.first_name as user_first_name',
                'user.last_name as user_last_name',
                'user.email as user_email',
                'user.phone as user_phone',
                'property_type.property_type_name as property_type_name'
            );



        /**/
        $searchText = isset($postData['search']['value']) ? $postData['search']['value'] : '';
        if (strlen($searchText) > 2) {
            $searchText = '%' . $searchText . '%';

            $query->where(function ($query) use ($searchText) {
                $query->where('property_name', 'like', $searchText)
                    ->orWhere('address', 'like', $searchText);
            });
        }

        /**/
        $result = (new Pagination())->getDataTable($query, $postData);

        $sessionUser = auth()->user();
        $general = new General();
        foreach ($result['data'] as $key => $row) {
            $imageUrl = asset('uploads/property_add/' . $row->first_image);
            $noImage  = asset('upload/no-image.jpg'); // default image

            if ($row->first_image) {
                $result['data'][$key]->image = '
    <a href="' . $imageUrl . '" data-toggle="lightbox" data-title="Image" class="noroute pjax" target="_blank">
        <img 
            src="' . $imageUrl . '" 
            onerror="this.onerror=null;this.src=\'' . $noImage . '\';"
            style="width:100px;height:100px"
            class="h-auto"
            alt="property image">
    </a>';
            } else {
                $result['data'][$key]->image = '
        <img src="' . $noImage . '" style="width:100px;height:100px" alt="no image">';
            }
            // $result['data'][$key]->image = 'no image';
            $result['data'][$key]->property_title = $row->property_name;
            $result['data'][$key]->Address = $row->address;
            $result['data'][$key]->Price = $row->expectedprice;
            $result['data'][$key]->Date_Published = $row->add_date;
            $result['data'][$key]->Username = $row->user_first_name . ' ' . $row->user_last_name;
            $result['data'][$key]->Contact_Details = 'Email:  ' . $row->user_email . '<br> Phone: ' . $row->user_phone;
            $result['data'][$key]->Purpose = ($row->purpose == 1) ? 'Sale' : (($row->purpose == 2) ? 'Rent' : 'Unknown');
            $result['data'][$key]->Category = ($row->category == 1) ? 'Residential' : (($row->category == 2) ? 'Commercial' : 'Unknown');
            $result['data'][$key]->property_Type = $row->property_type_name;

            $result['data'][$key]->Posted_By =
                ($row->posted_by == 1) ? 'Owner' : (($row->posted_by == 2) ? 'Agent' : (($row->posted_by == 3) ? 'Builder' : 'Unknown'));

            if ($row->status == 0) {
                $result['data'][$key]->Status =
                    '<span class="badge rounded-pill bg-label-warning">Pending</span>';
            } elseif ($row->status == 1) {
                $result['data'][$key]->Status =
                    '<span class="badge rounded-pill bg-label-success">Approved</span>';
            } elseif ($row->status == 2) {
                $result['data'][$key]->Status =
                    '<span class="badge rounded-pill bg-label-danger">Rejected</span>';
            }

            if (auth()->user()->role == 0) {
                $result['data'][$key]->action = '
        <div class="act-btns">
            <a href="admin/property-list/view?id=' . $row->id . '" class="text-body pjax" title="View">
                <i class="bx bxs-show icon-base"></i>
            </a>';

                // Add Featured and Popular buttons ONLY when status is 1
                if ($row->status == 1) {
                    $result['data'][$key]->action .= '
            <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/make-featured" data-id="' . $row->id . '" class="text-body" title="Make Featured">
                <i class="bx bxs-star icon-base"></i> Featured
            </button>
            <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/make-popular" data-id="' . $row->id . '" class="text-body" title="Make Popular">
                <i class="bx bxs-hot icon-base"></i> Popular
            </button>';
                }

                $result['data'][$key]->action .= '</div>';
            } else {
                $result['data'][$key]->action = '';

                if ($sessionUser->hasPermission('admin/property-list/view')) {
                    $result['data'][$key]->action .= '
            <a href="admin/property-list/view?id=' . $row->id . '" class="text-body pjax" title="View">
                <i class="bx bxs-show icon-base"></i>
            </a>&nbsp;';
                }


                // Add Featured and Popular buttons ONLY when status is 1

            }
        }
        return $result;
    }
    public function listAdmin_rejected_property($postData)
    {
        $userObj = new Property();
        $query = DB::table('property')
            ->leftJoin('user', 'user.id', '=', 'property.user_id')  // Use LEFT JOIN to avoid exclusion
            ->leftJoin('property_type', 'property_type.id', '=', 'property.property_type')  // Use LEFT JOIN
            ->where('property.status', '=', 2) // Add this line to filter by status = 1 
            ->select(
                'property.*',
                'user.first_name as user_first_name',
                'user.last_name as user_last_name',
                'user.email as user_email',
                'user.phone as user_phone',
                'property_type.property_type_name as property_type_name'
            );



        /**/
        $searchText = isset($postData['search']['value']) ? $postData['search']['value'] : '';
        if (strlen($searchText) > 2) {
            $searchText = '%' . $searchText . '%';

            $query->where(function ($query) use ($searchText) {
                $query->where('property_name', 'like', $searchText)
                    ->orWhere('address', 'like', $searchText);
            });
        }

        /**/
        $result = (new Pagination())->getDataTable($query, $postData);

        $sessionUser = auth()->user();
        $general = new General();
        foreach ($result['data'] as $key => $row) {
            $imageUrl = asset('uploads/property_add/' . $row->first_image);
            $noImage  = asset('upload/no-image.jpg'); // default image

            if ($row->first_image) {
                $result['data'][$key]->image = '
    <a href="' . $imageUrl . '" data-toggle="lightbox" data-title="Image" class="noroute pjax" target="_blank">
        <img 
            src="' . $imageUrl . '" 
            onerror="this.onerror=null;this.src=\'' . $noImage . '\';"
            style="width:100px;height:100px"
            class="h-auto"
            alt="property image">
    </a>';
            } else {
                $result['data'][$key]->image = '
        <img src="' . $noImage . '" style="width:100px;height:100px" alt="no image">';
            }
            // $result['data'][$key]->image = 'no image';
            $result['data'][$key]->property_title = $row->property_name;
            $result['data'][$key]->Address = $row->address;
            $result['data'][$key]->Price = $row->expectedprice;
            $result['data'][$key]->Date_Published = $row->add_date;
            $result['data'][$key]->Username = $row->user_first_name . ' ' . $row->user_last_name;
            $result['data'][$key]->Contact_Details = 'Email:  ' . $row->user_email . '<br> Phone: ' . $row->user_phone;
            $result['data'][$key]->Purpose = ($row->purpose == 1) ? 'Sale' : (($row->purpose == 2) ? 'Rent' : 'Unknown');
            $result['data'][$key]->Category = ($row->category == 1) ? 'Residential' : (($row->category == 2) ? 'Commercial' : 'Unknown');
            $result['data'][$key]->property_Type = $row->property_type_name;

            $result['data'][$key]->Posted_By =
                ($row->posted_by == 1) ? 'Owner' : (($row->posted_by == 2) ? 'Agent' : (($row->posted_by == 3) ? 'Builder' : 'Unknown'));

            if ($row->status == 0) {
                $result['data'][$key]->Status =
                    '<span class="badge rounded-pill bg-label-warning">Pending</span>';
            } elseif ($row->status == 1) {
                $result['data'][$key]->Status =
                    '<span class="badge rounded-pill bg-label-success">Approved</span>';
            } elseif ($row->status == 2) {
                $result['data'][$key]->Status =
                    '<span class="badge rounded-pill bg-label-danger">Rejected</span>';
            }

            if (auth()->user()->role == 0) {
                $result['data'][$key]->action = '
        <div class="act-btns">
            <a href="admin/property-list/view?id=' . $row->id . '" class="text-body pjax" title="View">
                <i class="bx bxs-show icon-base"></i>
            </a>';

                // Add Featured and Popular buttons ONLY when status is 1
                if ($row->status == 1) {
                    $result['data'][$key]->action .= '
            <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/make-featured" data-id="' . $row->id . '" class="text-body" title="Make Featured">
                <i class="bx bxs-star icon-base"></i> Featured
            </button>
            <button style="border:none; background:none;" onclick="app.confirmAction(this);" data-action="admin/property/make-popular" data-id="' . $row->id . '" class="text-body" title="Make Popular">
                <i class="bx bxs-hot icon-base"></i> Popular
            </button>';
                }

                $result['data'][$key]->action .= '</div>';
            } else {
                $result['data'][$key]->action = '';

                if ($sessionUser->hasPermission('admin/property-list/view')) {
                    $result['data'][$key]->action .= '
            <a href="admin/property-list/view?id=' . $row->id . '" class="text-body pjax" title="View">
                <i class="bx bxs-show icon-base"></i>
            </a>&nbsp;';
                }


                // Add Featured and Popular buttons ONLY when status is 1

            }
        }
        return $result;
    }

    public function AddPropertySubmit($data, $auth)
    {
        $userId = $auth->id;

        $property_data = [];
        $property_data['user_id'] = $userId;
        $property_data['posted_by'] = 1; // Assuming '1' indicates owner
        $property_data['purpose'] = $data['purpose'];
        $property_data['category'] = $data['category'];

        if ($property_data['category'] == 1) {
            $property_data['property_type'] = $data['residential_property_type'];
        } elseif ($property_data['category'] == 2) {
            $property_data['property_type'] = $data['commercial_property_type'];
        }

        // Location details 
        $property_data['state'] = $data['state'];
        $property_data['city'] = $data['city'];
        $property_data['area'] = $data['area'];
        $property_data['society_apartment'] = $data['society_apartment'];
        $property_data['house_no'] = $data['house_no'];
        $property_data['floor_no'] = $data['floor_no'];
        $property_data['cabin'] = $data['cabin'] ?? '';
        $property_data['work_station'] = $data['work_station'] ?? '';
        $property_data['confrence_room'] = $data['confrence_room'] ?? '';
        $property_data['alloted_parking'] = $data['alloted_parking'] ?? '';
        $property_data['private_washroom'] = $data['private_washroom'] ?? '';
        $property_data['common_washroom'] = $data['common_washroom'] ?? '';
        $property_data['pantry'] = $data['pantry'] ?? '';
        $property_data['address'] = $data['address'];

        // Property Profile
        $property_data['property_name'] =  ucwords(strtolower($data['property_name']));
        $property_data['bedroomtype'] = $data['bedroomtype'] ?? null;
        $property_data['noofbedroom'] = $data['noofbedroom'] ?? null;
        $property_data['noofbathrooms'] = $data['noofbathrooms'] ?? null;
        $property_data['noofbalconies'] = $data['noofbalconies'] ?? null;
        $property_data['carpetarea'] = $data['carpetarea'] ?? null;
        $property_data['carpet_area_type'] = $data['carpet_area_type'] ?? null;

        $hide_hide_hide = $data['hide_hide_hide'] ?? null;
        if ($hide_hide_hide == 1) {
            $property_data['furnishing_status'] = null;
            $property_data['construction_status'] = null;
        } else {
            $property_data['furnishing_status'] = $data['furnishing_status'] ?? null;
            $property_data['construction_status'] = $data['construction_status'] ?? null;
        }

        $property_data['totalfloor'] = $data['totalfloor'] ?? null;
        $property_data['property_on_floor'] = $data['property_on_floor'] ?? null;
        $property_data['age_of_property'] = $data['age_of_property'] ?? null;

        // photos and brochure
        $main_image = null;
        if (!empty($data['image'])) {
            $file = $data['image']; // UploadedFile object
            $allowedExtensions = ['jpeg', 'jpg', 'png', 'JPEG', 'JPG', 'PNG'];
            $extension = $file->getClientOriginalExtension();

            if (!in_array($extension, $allowedExtensions)) {
                return back()->with('error_msg', 'Invalid Image Extension');
            }

            $filename = Str::uuid() . '.' . $extension;
            $destinationPath = public_path('uploads/property_add');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $file->move($destinationPath, $filename);

            $main_image = $filename;
        }
        $property_data['first_image'] = $main_image;
        $res_image = [];
        if (!empty($data['res_image']) && is_array($data['res_image'])) {
            foreach ($data['res_image'] as $file) {
                if ($file->isValid()) {
                    // Validate extension
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
                    $extension = $file->getClientOriginalExtension();

                    if (!in_array($extension, $allowedExtensions)) {
                        return back()->with('error', 'Invalid image extension');
                    }

                    // Generate unique filename
                    $filename = Str::uuid() . '.' . $extension;

                    // Upload path
                    $destinationPath = public_path('uploads/property_add');

                    // Create directory if not exists
                    if (!file_exists($destinationPath)) {
                        mkdir($destinationPath, 0777, true);
                    }

                    // Move file
                    $file->move($destinationPath, $filename);

                    // Push filename into array
                    $res_image[] = $filename;
                }
            }
        }

        if (empty($property_data['first_image']) && !empty($res_image)) {
            $property_data['first_image'] = $res_image[0];
        }

        $property_data['property_images'] = json_encode($res_image);

        $property_data['youtubelink'] = $data['youtubelink'] ?? null;
        $property_data['expectedprice'] = $data['expectedprice'] ?? null;
        $property_data['pricepersqft'] = $data['pricepersqft'] ?? null;
        $property_data['description_of_property'] = $data['description_of_property'] ?? null;
        $property_features = $data['property_features'] ?? null;

        // DD($property_features);exit;
        if ($property_features != null || !empty($property_features)) {
            $property_data['property_features'] = json_encode($property_features);
        } else {
            $property_data['property_features'] = "0";
        }

        $society_features = $data['society_features'] ?? null;
        if ($society_features != null || !empty($society_features)) {
            $property_data['society_features'] = json_encode($society_features);
        } else {
            $property_data['society_features'] = "0";
        }

        $location_advantages = $data['location_advantages'] ?? null;
        if ($location_advantages != null || !empty($location_advantages)) {
            $property_data['location_advantages'] = json_encode($location_advantages);
        } else {
            $property_data['location_advantages'] = "0";
        }

        $property_data['property_facing'] = $data['property_facing'] ?? null;

        // contact details
        $property_data['phone'] = $data['phone'] ?? null;
        $property_data['alt_phone'] = $data['alt_phone'] ?? 0;
        $property_data['email'] = $data['email'] ?? null;

        // by default values
        $property_data['featured_status'] = 0;
        $property_data['popular_status'] = 0;
        $property_data['status'] = 0;
        $property_data['view_count'] = 0;
        $property_data['delete'] = 0;


        $check_property_detailsdata = $this->check_property_details($property_data['society_apartment'], $property_data['house_no'], $property_data['floor_no'], $property_data['purpose']);
        if ($check_property_detailsdata == 0) {
            $insert_property_dataformdata = Property::create($property_data);
            if ($insert_property_dataformdata) {
                return [
                    'status' => 'success',
                    'message' => 'Property added successfully and is pending for approval.'
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => 'Something went wrong. Please try again.'
                ];
            }
        } else {
            return [
                'status' => 'error',
                'message' => 'Property already exists with same details.'
            ];
        }
    }

    public function check_property_details($society_apartment, $house_no, $floor_no, $purpose)
    {
        $property = Property::where('society_apartment', $society_apartment)
            ->where('house_no', $house_no)
            ->where('floor_no', $floor_no)
            ->where('purpose', $purpose)
            ->count();

        if ($property > 0) {
            return true;
        } else {
            return false;
        }
    }
}
