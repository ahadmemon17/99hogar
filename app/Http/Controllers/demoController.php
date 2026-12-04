<?php

namespace App\Http\Controllers;

use App\Helpers\General;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Property;
use App\Models\PropertyTypes;
use WhichBrowser\Analyser\Header\Useragent\Device\Printer;

class demoController extends Controller
{
    /**
     * Display the front index page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // dd(1111);
        $proparty_all = Property::with('user')
            ->where('status', 1)
            ->where('deactivated_property', '!=', 1)
            ->where('delete', '!=', 1)
            ->orderBy('add_date', 'desc')
            ->get();
        return view('proparty.index', compact('proparty_all'));
    }

    /**
     * Display a specific page based on the slug.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     * 
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function details(Request $request)
    {

        return view('proparty.details');
    }


    /**
     * Display the contact page.
     *
     * @return \Illuminate\View\View
     */
    public function contact()
    {
        return view('front.contact');
    }

    /**
     * Process the contact form submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function contactProcess(Request $request)
    {
        return response()->json((new \App\Services\GeneralService())->contactProcess($request->only(['name', 'email', 'subject', 'message'])));
    }

    public function demo()
    {
        return view('front.demo');
    }

    public function getPropertyTypes(Request $request)
    {
        $category_id = $request->category;
        $propertyTypes = PropertyTypes::where('category_id', $category_id)->get();

        $html = '';
        if ($category_id == 1) {
            foreach ($propertyTypes as $row) {
                $html .= '
                <li>
                    <input type="radio" name="residential_property_type"
                        id="res_' . $row->id . '" value="' . $row->id . '">
                    <label for="res_' . $row->id . '">' . $row->property_type_name . '</label>
                </li>';
            }
        }

        if ($category_id == 2) {
            foreach ($propertyTypes as $row) {
                $html .= '
                <li>
                    <input type="radio" name="commercial_property_type"
                        id="com_' . $row->id . '" value="' . $row->id . '">
                    <label for="com_' . $row->id . '">' . $row->property_type_name . '</label>
                </li>';
            }
        }
        return response()->json(['html' => $html]);
    }

    public function AddPropertySubmit(Request $request)
    {
        $auth = auth()->user();
        if ($auth) {
            return response()->json((new Property())->AddPropertySubmit($request->all(), $auth));
        } else {
            return response()->json(['status' => 'error', 'message' => 'You must be logged in to add a property.']);
        }
    }

   public function getPhone(Request $request)
    {
        $datass = Property::with('user')->find($request->property_id);

        if (!$datass || !$datass->user) {
            return response()->json(['error' => 'Not found'], 404);
        }
        //for  inquirer
        $hghg = $datass->user;
        $hghg = $datass->user;

        $user = auth()->user();
        $general = new General();
        $rand_otp = 8585;
        $apiKey = 's01CEHFjuu6h8vmIXkDzx8YP7a';
        $sender_id  = '99HOGR';
        $sms_type   = '2';
        // $mobile_no  = $user->phone;
        $mobile_no1  = '9825348690';
        $mobile_no2  = '7984107027';
        $entity_id  = '1001399880346460483';

        // $msg_text   = $rand_otp . ' is your OTP to verify your mobile number to 99HOGAR.';
        // $template_id = '1607100000000369987';
        // $sms1 =  $general->textMessage($apiKey, $sender_id, $sms_type, $mobile_no1, $msg_text, $entity_id, $template_id);


        // $template_id = '1607100000000369988';
        // $msg_text2 = 'OTP for mobile no verification for password reset. Do not share your OTP with anyone else. Your verification code is 7597. 99HOGAR';
        // $sms2 =  $general->textMessage($apiKey, $sender_id, $sms_type, $mobile_no1, $msg_text2, $entity_id, $template_id);

        //         $msg_text3 = 'Contact ' . $datass->user->first_name . ' at ' . $datass->phone . ' for details on main Location: main Price: 101010 posted on https://99hogar.com/proparty-details/?15
        // Thanks';


        $template_id = '1607100000000369985';
        $msg_text3 = 'Contact ' . $datass->user->first_name . ' at ' . $datass->phone . ' for details on ' . $datass->property_name . ' Location: ' . $datass->address . ' Price: ' . $datass->expectedprice . ' posted on https://99hogar.com/proparty-details/?' . $request->property_id . '
          Thanks';
        $sms3 =  $general->textMessage($apiKey, $sender_id, $sms_type, $mobile_no1, $msg_text3, $entity_id, $template_id);

        $template_id = '1607100000000369982';
        $msg_text4 = 'You can contact ' . $datass->user->first_name . ' at ' . $datass->phone . ' for details on ' . $datass->property_name . ' Location: ' . $datass->address . ' Price: ' . $datass->expectedprice . ' https://99hogar.com/proparty-details/?' . $request->property_id . ' Thanks';
        $sms4 =  $general->textMessage($apiKey, $sender_id, $sms_type, $mobile_no1, $msg_text4, $entity_id, $template_id);
        // dd($sms3,$sms4);

        return response()->json([
            'phone' => $datass->phone,
        ]);
    }
}
