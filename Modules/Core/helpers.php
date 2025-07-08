<?php

use App\Models\User;
use App\Notifications\MovieTicketPaid;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use Modules\Apps\Entities\FrontSection;
use Modules\Apps\Entities\MobileVersion;
use Modules\Area\Entities\Country;
use Modules\Area\Entities\State;
use Modules\Core\Traits\Api\Cache\Cache;
use Modules\Core\Traits\Api\Encryption;
use Modules\Transaction\Services\Whatsapp\WhatsAppTokenService;
use Modules\User\Entities\Client;
use Modules\User\Entities\ClientCode;
use Spatie\Valuestore\Valuestore;
use Modules\Core\Packages\Setting\Setting;

if (!function_exists('getIcon')) {
    function getIcon($key)
    {
        $icons = [
            'users' => 'bx bx-user',
            'clients' => 'bx bx-user', 'orders' => 'bx bx-cart',
            'categories' => 'fa fa-list-alt',
            'products' => 'bx bx-cube', 'statuses' => 'fa-toggles', 'teams' => 'fa-people-fill',
             'departments' => 'fa-building', 'branches' => 'fa-building'
        ];

        if (array_key_exists($key, $icons)) {
            return $icons[$key];
        } else {
            return 'bx bx-purchase-tag';
        }
    }
}

if (!function_exists('customSectionHasChiled')) {
    function customSectionHasChiled($id)
    {
        return in_array($id, FrontSection::PARENT_HAS_CHILDREN);
    }
}


if (!function_exists('getCustomValue')) {
    function getCustomValue($model, $key, $default = '', $isFile = false)
    {
        if (!$model) {
            return isset(explode('.', request()->route()->getName())[0]) && explode('.', request()->route()->getName())[0] == 'dashboard' ? $default : '';
        }

        if ($isFile)
            return isset($model) && $model && optional($model->value)->getFirstMediaUrl($key) != "" ?
                optional($model->value)->getFirstMediaUrl($key) : $default;
        else
            return isset($model) && $model && isset(optional($model->value)->values[$key]) ?
                $model->value->values[$key] : (isset(explode('.', request()->route()->getName())[0]) && explode('.', request()->route()->getName())[0] == 'dashboard' ? $default : '');
    }
}

if (!function_exists('base64')) {
    function base64($imgUrl)
    {

        $folder = 'uploads/api';

        $path   = $imgUrl;
        $type   = '.jpg';
        $imgname = md5(rand() * time()) . '.' . $type;

        // Get new name of image Url & Path of folder to save in it
        $fname = $folder . '/' . $imgname;
        $img = Image::make($path);

        // End of this proccess
        $img->save($fname);

        return $fname;
    }
}
// Get Setting Values
// if (!function_exists('trigger')) {

// function trigger($name, ...$params) {
//     dd($name);
//     return app(\Livewire\EventBus::class)->trigger($name, ...$params);
// }
// }

if (!function_exists('setting')) {

    function setting($key, $index = null)
    {
        $value = null;
        $data = Setting::get($key);
        if (!is_null($index)) {

            if ($data) {
                $value = array_key_exists($index, $data) ? $data[$index] : null;
            }
        } else {

            $value = $data ? $data : null;
        }

        return $value ? $value : null;
    }
}
// Get Setting Values
if (!function_exists('getProtectionSetting')) {

    function getProtectionSetting($course = null)
    {
        if ($course) {

            if ($course->protection_settings_status) {

                return buildProtectionObject(optional($course)->protection_settings);
            } elseif (optional($course->doctor)->protection_settings_status) {

                return buildProtectionObject(optional($course->doctor)->protection_settings);
            }
        }

        return Cache::rememberForeverWithCallback('settings', 'protection', function () {
            return buildProtectionObject(\Setting::get('protection'));
        });
    }
}
// Get Setting Values
if (!function_exists('getUniqueClientCode')) {

    function getUniqueClientCode()
    {
        $rand = \Str::random(5);

        if (ClientCode::where('code', $rand)->first()) {
            return getUniqueClientCode();
        }
        return $rand;
    }
}
// Get Setting Values
if (!function_exists('getListOfNumbers')) {

    function getListOfNumbers($maxNumber)
    {
        $list = [];

        for ($i = 1; $i <= $maxNumber; $i++) {
            $list["$i"] = $i;
        }
        return $list;
    }
}
// Get Setting Values
if (!function_exists('categoryTreeReverce')) {

    function categoryTreeReverce($category, $categorieslist = [], $isFirst = true)
    {


        if ($category) {

            $categorieslist[route('dashboard.courses.categoriesFolders', $category->id)] = $category->title;

            if ($category->parent) {
                return categoryTreeReverce($category->parent, $categorieslist, false);
            }
        }

        $categorieslist[route('dashboard.courses.categoriesFolders')] =  __('apps::dashboard._layout.aside.categories');
        $categorieslist[route('dashboard.home')] =  __('apps::dashboard.index.title');
        return array_reverse($categorieslist);
    }
}

if (!function_exists('buildProtectionObject')) {

    function buildProtectionObject($protection)
    {
        return  [
            'show_on_video' => isset($protection['show_on_video']) && $protection['show_on_video'] == 'on' ? true : false,
            'show_on_quiz' => isset($protection['show_on_quiz']) && $protection['show_on_quiz'] == 'on' ? true : false,
            'show_student_name' => isset($protection['show_student_name']) && $protection['show_student_name'] == 'on' ? true : false,
            'show_student_phone' => isset($protection['show_student_phone']) && $protection['show_student_phone'] == 'on' ? true : false,
            'show_student_data_moving' => isset($protection['show_student_data_moving']) && $protection['show_student_data_moving'] == 'on' ? true : false,

            'text_position' => isset($protection['position']) ? $protection['position'] : null,

            'font_size' => isset($protection['font_size']) ? (int)$protection['font_size'] : null,
            'font_color' => isset($protection['font_color']) ? $protection['font_color'] : null,

            'quiz_show_student_name' => isset($protection['quiz_show_student_name']) && $protection['quiz_show_student_name'] == 'on' ? true : false,
            'quiz_show_student_phone' => isset($protection['quiz_show_student_phone']) && $protection['quiz_show_student_phone'] == 'on' ? true : false,
            'quiz_font_size' => isset($protection['quiz_font_size']) ? (int)$protection['quiz_font_size'] : null,
            'quiz_font_color' => isset($protection['quiz_font_color']) ? $protection['quiz_font_color'] : null,
            'quiz_degree_of_clarity' => isset($protection['quiz_degree_of_clarity']) ? $protection['quiz_degree_of_clarity'] : null,
            'quiz_whatermark_repeat_number' => isset($protection['quiz_whatermark_repeat_number']) ? $protection['quiz_whatermark_repeat_number'] : null,
            'quiz_whatermark_rotate' => isset($protection['quiz_whatermark_rotate']) ? $protection['quiz_whatermark_rotate'] : null,

            'meeting_show_student_name' => isset($protection['meeting_show_student_name']) && $protection['meeting_show_student_name'] == 'on' ? true : false,
            'meeting_show_student_phone' => isset($protection['meeting_show_student_phone']) && $protection['meeting_show_student_phone'] == 'on' ? true : false,
            'meeting_font_size' => isset($protection['meeting_font_size']) ? (int)$protection['meeting_font_size'] : null,
            'meeting_font_color' => isset($protection['meeting_font_color']) ? $protection['meeting_font_color'] : null,
            'meeting_degree_of_clarity' => isset($protection['meeting_degree_of_clarity']) ? $protection['meeting_degree_of_clarity'] : null,
            'meeting_whatermark_repeat_number' => isset($protection['meeting_whatermark_repeat_number']) ? $protection['meeting_whatermark_repeat_number'] : null,
            'meeting_whatermark_rotate' => isset($protection['meeting_whatermark_rotate']) ? $protection['meeting_whatermark_rotate'] : null,



            'show_data_duration_by_second' => isset($protection['show_data_duration_by_second']) ? (int)$protection['show_data_duration_by_second'] : null,
            'tts_status' => isset($protection['tts_status']) && $protection['tts_status'] == 'on' ? true : false,
            'sound_repetition_duration_by_second' => isset($protection['sound_repetition_duration_by_second']) ? (int)$protection['sound_repetition_duration_by_second'] : null,
            'sound_repetition_power' => isset($protection['sound_repetition_power']) ? (int)$protection['sound_repetition_power'] : 1,

            'pdf_show_student_name' => isset($protection['pdf_show_student_name']) && $protection['pdf_show_student_name'] == 'on' ? true : false,
            'pdf_show_student_phone' => isset($protection['pdf_show_student_phone']) && $protection['pdf_show_student_phone'] == 'on' ? true : false,
            'pdf_degree_of_clarity' => isset($protection['pdf_degree_of_clarity']) ? $protection['pdf_degree_of_clarity'] : null,

            'pdf_show_new_way' => \Setting::get('pdf_send_ws') && \Setting::get('pdf_send_ws') == 1 ? true : false,
        ];
    }
}

if (!function_exists('color_theme')) {

    function color_theme($category)
    {
        return $category ? $category->color : '';
    }
}

if (!function_exists('frontBaseUrl')) {

    function frontBaseUrl()
    {
        return str_replace("cdn", $tenant->subdomain, env("APP_URL"));
    }
}

if (!function_exists('getCurrncy')) {

    function getCurrncy()
    {
        return __("L.E");
    }
}

if (!function_exists('calculateOfferAmountByPercentage')) {
    function calculateOfferAmountByPercentage($productPrice, $offerPercentage)
    {
        $percentageResult = (floatval($offerPercentage) * floatval($productPrice)) / 100;
        return floatval($productPrice) - $percentageResult;
    }
}

if (!function_exists('getProtectionData')) {

    function getProtectionData($data, $indexs)
    {
        $outPut = null;
        $keys = explode('.', $indexs);
        if (count($keys)) {
            foreach ($keys as $index) {

                if (isset($data[$index])) {
                    $outPut = $data[$index];
                } else {
                    return null;
                }
            }

            return $outPut;
        }

        return null;
    }
}

if (!function_exists('print_student_data_in_pdf')) {

    function print_student_data_in_pdf($course = null)
    {
        $print_student_data_in_pdf = \Setting::get('courses.print_student_data_in_pdf');

        if ($course) {

            if ($course->protection_settings_status) {
                $print_student_data_in_pdf = getProtectionData(optional($course)->protection_settings, 'courses.print_student_data_in_pdf');
            } elseif (optional($course->doctor)->protection_settings_status) {

                $print_student_data_in_pdf = getProtectionData(optional($course->doctor)->protection_settings, 'courses.print_student_data_in_pdf');
            }
        }

        return $print_student_data_in_pdf && $print_student_data_in_pdf == 'on' ? 1 : 0;
    }
}

if (!function_exists('test')) {

    function test()
    {


        $model = Modules\Courses\Entities\Lesson::find(4);

        foreach (Modules\Courses\Entities\Lesson::where('id', '!=', 4)->where('type', 'quiz')->get() as $lesson) {

            foreach ($model->questions()->get() as $fq) {

                $new_fq = $lesson->questions()->create([
                    'title' => $fq->title,
                    'status' => 1,
                ]);

                foreach ($fq->answers()->get() as $answer) {
                    $new_answer = $new_fq->answers()->create([
                        'title' => $answer->title,
                        'true_answer' => $answer->true_answer,
                        'status' => 1,
                    ]);
                }
            }
        }
    }
}

if (!function_exists('generate_signature')) {
    function generate_signature($api_key, $api_secret, $meeting_number, $role)
    {
        $key = $api_key;
        $secret = $api_secret;
        $token = array(
            "sdkKey" => $key,
            "mn" => $meeting_number,
            "role" => $role,
            "iat" => time(),
            "exp" => time() + 3600, //60 seconds as suggested
            "tokenExp" => time() + 3600,
        );
        $encode = \Firebase\JWT\JWT::encode($token, $secret, 'HS256');

        return $encode;
    }
}

if (!function_exists('setValidationAttributes')) {

    function setValidationAttributes(array $attributes, $local = 'ar')
    {
        if (config('core.validation-attributes.' . $local)) {
            $attributes += (array)config('core.validation-attributes.' . $local);
            Illuminate\Support\Facades\Config::set('core.validation-attributes.' . $local, $attributes);
        }
    }
}

// Active Dashboard Menu
if (!function_exists('active_menu')) {
    function active_menu($routeNames)
    {
        $routeNames = (array) $routeNames;

        if (in_array(Illuminate\Support\Facades\Route::currentRouteName(), $routeNames)) {
            return 'active';
        }

        foreach ($routeNames as $routeName) {
            return (strpos(Illuminate\Support\Facades\Route::currentRouteName(), $routeName) == 0) ? '' : 'active';
        }
    }
}

if (!function_exists('active_slide_menu')) {
    function active_slide_menu($routeNames)
    {
        $response = [];
        foreach ((array)$routeNames as $name) {
            array_push($response, active_menu($name));
        }

        return in_array('active', $response) ? 'true' : 'false';
    }
}

if (!function_exists('active_profile')) {

    function active_profile($route)
    {
        return (Route::currentRouteName() == $route) ? 'active' : '';
    }
}

// GET THE CURRENT LOCALE
if (!function_exists('locale')) {

    function locale()
    {
        return app()->getLocale();
    }
}

// CHECK IF CURRENT LOCALE IS RTL
if (!function_exists('is_rtl')) {

    function is_rtl($locale = null)
    {

        $locale = ($locale == null) ? locale() : $locale;

        if (in_array($locale, config('rtl_locales'))) {
            return 'rtl';
        }

        return 'ltr';
    }
}

if (!function_exists('getCurrncy')) {

    function getCurrncy()
    {
        return __("SR");
    }
}

if (!function_exists('getPriceWithCurrncy')) {

    function getPriceWithCurrncy($price)
    {
        return "$price " . __("SR");
    }
}


if (!function_exists('slugfy')) {
    /**
     * The Current dir
     *
     * @param string $locale
     */
    function slugfy($string, $separator = '-')
    {
        $url = trim($string);
        $url = strtolower($url);
        $url = preg_replace('|[^a-z-A-Z\p{Arabic}0-9 _]|iu', '', $url);
        $url = preg_replace('/\s+/', ' ', $url);
        $url = str_replace(' ', $separator, $url);

        return $url;
    }
}


// if (! function_exists('path_without_domain')) {
//     /**
//      * Get Path Of File Without Domain URL
//      *
//      * @param string $locale
//      */
//     function path_without_domain($path)
//     {
//         return parse_url($path, PHP_URL_PATH);
//     }
// }


if (!function_exists('path_without_domain')) {
    /**
     * Get Path Of File Without Domain URL
     *
     * @param string $locale
     */
    function path_without_domain($path)
    {
        $url = $path;
        $parts = explode("/", $url);
        array_shift($parts);
        array_shift($parts);
        array_shift($parts);
        $newurl = implode("/", $parts);

        return $newurl;
    }
}

if (!function_exists('int_to_array')) {
    /**
     * convert a comma separated string of numbers to an array
     *
     * @param string $integers
     */
    function int_to_array($integers)
    {
        return array_map("intval", explode(",", $integers));
    }
}


if (!function_exists('combinations')) {

    function combinations($arrays, $i = 0)
    {

        if (!isset($arrays[$i])) {
            return array();
        }

        if ($i == count($arrays) - 1) {
            return $arrays[$i];
        }

        // get combinations from subsequent arrays
        $tmp = combinations($arrays, $i + 1);

        $result = array();

        // concat each array from tmp with each element from $arrays[$i]
        foreach ($arrays[$i] as $v) {
            foreach ($tmp as $t) {
                $result[] = is_array($t) ?
                    array_merge(array($v), $t) :
                    array($v, $t);
            }
        }

        return $result;
    }
}


if (!function_exists('htmlView')) {
    /**
     * Access the OrderStatus helper.
     */
    function htmlView($content)
    {
        return
            '<!DOCTYPE html>
           <html lang="en">
             <head>
               <meta charset="utf-8">
               <meta http-equiv="X-UA-Compatible" content="IE=edge">
               <meta name="viewport" content="width=device-width, initial-scale=1">
               <link href="css/bootstrap.min.css" rel="stylesheet">
               <!--[if lt IE 9]>
                 <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
                 <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
               <![endif]-->
             </head>
             <body>
               ' . $content . '
               <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
               <script src="js/bootstrap.min.js"></script>
             </body>
           </html>';
    }
}


if (!function_exists('currency')) {
    /**
     * The Current currency
     *
     * @param string $currency
     */
    function currency($price)
    {
        if (session()->get('currency'))
            return convertCurrency($price) . ' ' . currentCurrency();

        return convertCurrency($price) . ' ' . currentCurrency();
    }
}

if (!function_exists('convertCurrency')) {
    /**
     * The Convert Price
     *
     * @param string $price
     */
    function convertCurrency($price)
    {
        if (session()->get('currency'))
            return (round(($price * session()->get('currency')['rate']) / 5) * 5);

        if (Request::header('Currency-Rate'))
            return (round(($price * \Request::header('Currency-Rate')) / 5) * 5);

        return round($price);
    }
}

if (!function_exists('currentCurrency')) {
    /**
     * The Current currentCurrency
     *
     * @param string $currentCurrency
     */
    function currentCurrency()
    {
        if (session()->get('currency'))
            return session()->get('currency')['code'];

        if (Request::header('Currency-Rate'))
            return \Request::header('Currency-Code');

        return setting('default_currency');
    }
}

if (!function_exists('ajaxSwitch')) {

    function ajaxSwitch($model, $url, $switch = 'status', $open = 1, $close = 0)
    {
        return view('apps::dashboard.components.ajax-switch', compact('model', 'url', 'switch', 'open', 'close'))->render();
    }
}



if (!function_exists('active_class')) {
    function active_class($path, $active = 'active')
    {
        return call_user_func_array('Request::is', (array)$path) ? $active : '';
    }
}


if (!function_exists('is_active_route')) {
    function is_active_route($path)
    {
        return call_user_func_array('Request::is', (array)$path) ? 'true' : 'false';
    }
}


if (!function_exists('show_class')) {
    function show_class($path)
    {
        return call_user_func_array('Request::is', (array)$path) ? 'show' : '';
    }
}


if (!function_exists('darkTheme')) {
    function darkTheme()
    {
        return auth()->check() && auth()->user()->theme == 'dark' ? 'dark' : is_rtl();
    }
}


if (!function_exists('sidebarTheme')) {
    function sidebarTheme()
    {
        return auth()->check() ? auth()->user()->sidebar : 'light';
    }
}


if (!function_exists('horizontal')) {
    function horizontal()
    {
        return auth()->check() ? auth()->user()->horizontal : false;
    }
}


if (!function_exists('get_drive_id_from_url')) {
    function get_drive_id_from_url($url)
    {
        preg_match('~/d/\K[^/]+(?=/)~', $url, $result);
        return isset($result[0]) ? $result[0] : '';
    }
}



if (!function_exists('hashUrl')) {
    function hashUrl($chapter_id, $modelId, $url)
    {
        $mykey = optional(request()->user())->id . "-" . $chapter_id . "-" . env("VIDEO_ENCRYPTION_KEY") . "-" . $modelId . "-" . optional(request()->user())->name;
        $myiv = optional(request()->user())->id . "-" . $chapter_id . "-" . env("VIDEO_ENCRYPTION_IV") . "-" . $modelId . "-" . optional(request()->user())->name;

        return $url ? (new Encryption($mykey, $myiv))->encrypt($url) : null;
    }
}



if (!function_exists('slugAr')) {

    function slugAr($string, $separator = '-')
    {
        if (is_null($string)) {
            return "";
        }
        $string = trim($string);
        $string = mb_strtolower($string, "UTF-8");
        // '/' and/or '\' if found and not removed it will change the get request route
        $string = str_replace('/', $separator, $string);
        $string = str_replace('\\', $separator, $string);
        $string = preg_replace("/[^a-z0-9_\sءاأإآؤئبتثجحخدذرزسشصضطظعغفقكلمنهويةى]/u", "", $string);
        $string = preg_replace("/[\s-]+/", " ", $string);
        $string = preg_replace("/[\s_]/", $separator, $string);
        $string = preg_replace("/[\s#]/", $separator, $string);
        return $string;
    }
}


if (!function_exists('findMedianSortedArrays')) {
    function findMedianSortedArrays($nums1, $nums2) {
        
        $result = [];
        $counter = count($nums1) + count($nums2);

        for($i = 0; $i < $counter; $i++) {
          
            if(count($nums2) && (!isset($nums1[0]) || $nums1[0] > $nums2[0])){
                $element = array_shift($nums2);
            }else{
                $element = array_shift($nums1);
            }
            
            $result[] = $element;
        }
        $resultCount = count($result);
        
        if($resultCount % 2 == 0){
            $output = ( $result[($resultCount / 2)] + $result[($resultCount / 2 - 1)]) / 2;
        }else{
            $output = $result[(($resultCount - 1) / 2)];
        }

        return $output;
    }
}
if (!function_exists('importStudents')) {

    function importStudents()
    {

        foreach(config('import_students') as $student){
            $phone_code = "+20";
            $firstPhone = substr($student['phone'], 0, 3);
            if(in_array($firstPhone,["+20","20"])){
                $phone = str_replace(["+20","20"],["",""],$student['phone']);

            }elseif(in_array($firstPhone,["+96","96"])){

                $phone_code = "+966";
                $phone = str_replace(["+966","966"],["",""],$student['phone']);
            }elseif(in_array($firstPhone,["+97","97"])){

                $phone_code = "+973";
                $phone = str_replace(["+973","973"],["",""],$student['phone']);
            }else{

                $firstPhone = substr($student['phone'], 0, 1);
                $phone = $student['phone'];

                if($firstPhone == "5"){

                    $phone_code = "+966";
                }
            }

            Client::create([
                'extra_data' => [
                    "Id" => $student['Id'],
                    "Code" => $student['Code'],
                    "PdfFileName" => $student['PdfFileName'],
                    "URL" => $student['URL'],
                    "old_phone" => $student['phone'],
                ], 
                'email' => $student['email'], 
                'phone' => $phone, 
                'phone_code' => $phone_code, 
                'name' => $student['first_name'], 
                'full_name' => $student['first_name'] . " " .  $student['last_name'], 
                'first_name' => $student['first_name'], 
                'last_name' => $student['last_name'], 
                'job_title' => $student['job_title'], 
                'company' => $student['company'], 
                'activation' => "active", 
                'password' => \Hash::make($student['phone']), 
            ]);
        }

        return "done";
    }
}


if (!function_exists('availabiltyFind')) {
    function availabiltyFind($availabilities,$dayCode,$column)
    {
        return isset($availabilities[$dayCode][0]) ? $availabilities[$dayCode][0]->$column : null;
    }
}

if (!function_exists('getDayCode')) {
    function getDayCode($date)
    {
        return strtolower(Carbon::parse($date)->format('D'));
    }
}

if (!function_exists('timeTranslation')) {
    function timeTranslation($time)
    {
        $time = Carbon::parse($time);
        return $time->format('h:i') . ' ' . (($time->format('A') === 'AM') ? 'صباحًا' : 'مساءً');
    }
}

if (!function_exists('resetCountries')) {
    function resetCountries()
    {
        Country::query()->update(['status' => 0]);
        $countries = file_get_contents(storage_path('countries.json'));
        $countries = json_decode($countries, true);

        foreach ($countries['countries'] as $country) {
            $dbCountry = Country::updateOrCreate([
                'iso2' => $country['iso2'],
            ], [
                'name' => ["ar" => $country['name_ar'], "en" => $country['name_en']],
                'title' => ["ar" => $country['name_ar'], "en" => $country['name_en']],
                'iso2' => $country['iso2'],
                'status' => 1,
            ]);
            
            foreach ($country['states'] as $city) {
                $dbCity = State::create([
                    'name' => ["ar" => $city['name_ar'], "en" => $city['name_en']],
                    'title' => ["ar" => $city['name_ar'], "en" => $city['name_en']],
                    'status' => 1,
                    'country_id' => $dbCountry->id,
                ]);
            }
        }
        echo "done";
    }
}   