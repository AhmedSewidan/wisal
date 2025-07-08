<?php

namespace Modules\Authorization\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Authorization\Entities\Permission;

class PermissionsSeederTableSeeder extends Seeder
{
    protected $mapKey = [
        "show" => [
            "lang" => [
                "ar" => "عرض",
                "en" => "show",
            ],
            'route' => 'dashboard.{route}.index,dashboard.{route}.datatable,dashboard.{route}.show'
        ],
        "add" => [
            "lang" => [
                "ar" => "أضافه",
                "en" => "add"
            ],
            'route' => 'dashboard.{route}.create,dashboard.{route}.store'
        ],
        "edit" => [
            "lang" => [
                "ar" => "تعديل",
                "en" => "edit"
            ],
            'route' => 'dashboard.{route}.edit,dashboard.{route}.update'
        ],
        "delete" => [
            "lang" => [
                "ar" => "حذف",
                "en" => "delete"
            ],
            'route' => 'dashboard.{route}.deletes,dashboard.{route}.destroy'
        ],
    ];

    

    private $permissions = [
        'access' => [
            'category' => ['ar' => 'لوحة التحكم', 'en' => 'access'],
            'single' => true,
            'route' => '',
            'name' => 'dashboard_access',
            'display_name' => [
                'en' => 'Dashboard access',
                'ar' => 'صلاحية المرور للوحة التحكم'
            ],
        ],
        'statistics' => [
            'category' => ['ar' => 'لوحة التحكم', 'en' => 'access'],
            'single' => true,
            'name' => 'statistics',
            'route' => '',
            'display_name' => [
                'en' => 'Show Statistics',
                'ar' => 'عرض الإحصائيات',
            ],
        ],
        'roles' => [
            'display_name' => ['ar' => 'الصلاحيات', 'en' => 'roles'],
            'single' => false
        ],
        'users' => [
            'display_name' => ['ar' => 'المدراء', 'en' => 'admins'],
            'single' => false
        ],
        'categories' => [
            'display_name' => ['ar' => 'الأسئلة', 'en' => 'Questions'],
            'single' => false
        ],
        'clients' => [
            'display_name' => ['ar' => 'العملاء', 'en' => 'Clients'],
            'single' => false
        ],
        'block_clients' => [
            'category' => ['ar' => 'العملاء', 'en' => 'Clients'],
            'display_name' => ['ar' => 'حظر', 'en' => 'Block'],
            'single' => true,
            'name' => 'block_clients',
            'route' => 'dashboard.clients.toggle-block',
        ],
        'messages' => [
            'display_name' => ['ar' => 'الرسائل', 'en' => 'Messages'],
            'single' => false
        ],
        'block_ips' => [
            'category' => ['ar' => 'الرسائل', 'en' => 'Messages'],
            'display_name' => ['ar' => 'حظر IPs', 'en' => 'Block IPs'],
            'single' => true,
            'name' => 'block_ips',
            'route' => 'dashboard.block-ips.block',
        ],
        'packages' => [
            'display_name' => ['ar' => 'الباقات', 'en' => 'Packages'],
            'single' => false
        ],
        'show_subscriptions' => [
            'category' => ['ar' => 'الباقات', 'en' => 'Packages'],
            'display_name' => ['ar' => 'عرض الإشتراكات', 'en' => 'Show subscriptions'],
            'single' => true,
            'name' => 'show_subscriptions',
            'route' => 'dashboard.package.subscriptions.datatable',
        ],
        'delete_subscriptions' => [
            'category' => ['ar' => 'الباقات', 'en' => 'Packages'],
            'display_name' => ['ar' => 'حذف الإشتراكات', 'en' => 'Delete subscriptions'],
            'single' => true,
            'name' => 'delete_subscriptions',
            'route' => 'dashboard.subscriptions.destroy',
        ],
        'cancel_subscriptions' => [
            'category' => ['ar' => 'الباقات', 'en' => 'Packages'],
            'display_name' => ['ar' => 'إلغاء الإشتراكات', 'en' => 'Cancel subscriptions'],
            'single' => true,
            'name' => 'cancel_subscriptions',
            'route' => 'dashboard.subscriptions.cancel',
        ],
        'requests' => [
            'display_name' => ['ar' => 'الطلبات', 'en' => 'Requests'],
            'single' => false
        ],
        'show_feedbacks' => [
            'category' => ['ar' => 'الطلبات', 'en' => 'Requests'],
            'display_name' => ['ar' => 'عرض التقيمات', 'en' => 'Show feedbacks'],
            'single' => true,
            'name' => 'show_feedbacks',
            'route' => 'dashboard.clientrequests.feedbacks.datatable',
        ],
        'delete_feedbacks' => [
            'category' => ['ar' => 'الطلبات', 'en' => 'Requests'],
            'display_name' => ['ar' => 'حذف التقيمات', 'en' => 'Delete feedbacks'],
            'single' => true,
            'name' => 'delete_feedbacks',
            'route' => 'dashboard.feedbacks.destroy',
        ],
        'reports' => [
            'display_name' => ['ar' => 'الشكاوي', 'en' => 'Reports'],
            'single' => false
        ],
        'edit_settings' => [
            'category' => ['ar' => 'لوحة التحكم', 'en' => 'access'],
            'single' => true,
            'name' => 'edit_settings',
            'route' => 'dashboard.setting.index,dashboard.setting.update',
            'display_name' => [
                'en' => 'edit settings',
                'ar' => 'التحكم في الإعدادات ',
            ],
        ],
        'show_requests_packages' => [
            'category' => ['ar' => 'طلبات الإنضمام للباقات', 'en' => 'Requests to join packages'],
            'single' => true,
            'name' => 'show_requests_packages',
            'route' => 'dashboard.subscriptions.transactions.pending',
            'display_name' => [
                'en' => 'Show',
                'ar' => 'عرض',
            ],
        ],
        'accept_reject_requests_packages' => [
            'category' => ['ar' => 'طلبات الإنضمام للباقات', 'en' => 'Requests to join packages'],
            'single' => true,
            'name' => 'accept_reject_requests_packages',
            'route' => 'dashboard.subscriptions.reject, dashboard.subscriptions.accept',
            'display_name' => [
                'en' => 'Accept and reject requests',
                'ar' => 'قبول ورفض الطلبات ',
            ],
        ],
        'show_requests_meetings' => [
            'category' => ['ar' => 'طلبات الدفع للمقابلات', 'en' => 'Requests for meetings'],
            'single' => true,
            'name' => 'show_requests_meetings',
            'route' => 'dashboard.request-payments.transactions.pending',
            'display_name' => [
                'en' => 'Show',
                'ar' => 'عرض',
            ],
        ],
        'accept_reject_requests_meetings' => [
            'category' => ['ar' => 'طلبات الدفع للمقابلات', 'en' => 'Requests for meetings'],
            'single' => true,
            'name' => 'accept_reject_requests_meetings',
            'route' => 'dashboard.request-payments.reject, dashboard.request-payments.accept',
            'display_name' => [
                'en' => 'Accept and reject requests',
                'ar' => 'قبول ورفض الطلبات ',
            ],
        ],
        'mobile-versions' => [
            'display_name' => ['ar' => 'Mobile versions', 'en' => 'Mobile versions'],
            'single' => false
        ],
    ];

    public function run()
    {
        foreach ($this->permissions as $route => $options) {
            if (isset($options['single']) && $options['single']) {

                $this->createPermission($options['name'],$options['route'], $options['category'], $options['display_name']);
            } else {


                foreach ($this->mapKey as $key => $value) {
                    $customRoute = str_replace('{route}',$route,$value['route']);

                    $this->createPermission($key."_".$route,$customRoute, $options['display_name'], $value['lang']);
                }
            }
        }
    }


    public function createPermission($name,$route, $display_name, $description)
    {
        Permission::updateOrCreate([
            'name' => $name,
        ],[
            'name' => $name,
            'category' => $display_name,
            'guard_name' => 'admin',
            'routes' => $route,
            'display_name' => $description
        ]);
    }
}
