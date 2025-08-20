<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach ($this->permissions() as $key => $keywords) {
            $permission = Permission::firstOrCreate(['attribute' => $key]);
            $permission->keywords = $keywords;
            $permission->save();
        }
    }

    private function permissions(): array
    {
        return [

            'dashboard'                         =>
            [
                // 'total_user'                 => 'total_user_dashboard_widget',
                // 'total_customer'             => 'total_customer_dashboard_widget',
                // 'total_reseller'             => 'total_reseller_dashboard_widget',
            ],

            'users'                             =>
            [
                'read'                          => 'user_read',
                'create'                        => 'user_create',
                'update'                        => 'user_update',
                'delete'                        => 'user_delete',
                'permission_update'             => 'permission_update',
            ],

            'profile'                           =>
            [
                'profile_read'                  => 'profile_read',
                'profile_update'                => 'profile_update',
                'password_update'               => 'password_update'
            ],


            'roles'                             => ['read' =>  'role_read', 'create' => 'role_create', 'update' =>  'role_update', 'delete' =>  'role_delete'],
            // 'language'                          => ['read' =>  'language_read', 'create' => 'language_create', 'update' =>  'language_update', 'delete' =>  'language_delete', 'phrase' =>  'language_phrase_update'],
            'general_settings'                  => ['read' =>  'general_settings_read', 'update' => 'general_settings_update'],
            'recaptcha_settings'                => ['read' =>  'recaptcha_settings_read', 'update' => 'recaptcha_settings_update'],
            'mail_settings'                     => ['read' =>  'mail_settings_read', 'update' => 'mail_settings_update'],
            'notification_channel_setting'      => ['read' => 'notification_channel_setting_read', 'update' => 'notification_channel_setting_update',],

            'payment_gateway'                   => ['read' => 'payment_gateway_setting_read', 'update' => 'payment_gateway_setting_update'],

            'sms_setting'                       => ['read' => 'sms_setting_read', 'update' => 'sms_setting_update'],

            'seo_setting'                       => ['read' => 'seo_setting_read', 'update' => 'seo_setting_update'],

            // 'database_backup'                   => ['read' => 'database_backup_read', 'database_backup_download' => 'database_backup_download'],

            // 'todo'                              => ['read' =>  'todo_read', 'create' => 'todo_create', 'update' => 'todo_update', 'delete' => 'todo_delete'],
            'activity_logs'                     => ['read' => 'activity_logs_read', 'view' => 'activity_logs_view', 'login_activity_read' => 'login_activity_read'],


            'slider'                            => ['read' => 'slider_read', 'create' => 'slider_create', 'update' => 'slider_update', 'delete' => 'slider_delete'],

            'why_choose_us'                     => ['read' => 'why_choose_us_read', 'create' => 'why_choose_us_create', 'update' => 'why_choose_us_update', 'delete' => 'why_choose_us_delete'],

            'return_policy'                     => ['read' => 'return_policy_read', 'create' => 'return_policy_create', 'update' => 'return_policy_update', 'delete' => 'return_policy_delete'],

            'heading_notice'                    => ['read' => 'heading_notice_read', 'create' => 'heading_notice_create', 'update' => 'heading_notice_update', 'delete' => 'heading_notice_delete'],

            'counter'                           => ['read' => 'counter_read', 'create' => 'counter_create', 'update' => 'counter_update', 'delete' => 'counter_delete'],

            'socialicon'                        => ['read' => 'socialicon_read', 'create' => 'socialicon_create', 'update' => 'socialicon_update', 'delete' => 'socialicon_delete'],

            'section'                           => ['read' => 'section_read', 'update' => 'section_update'],

            'blog'                              => ['read' => 'blog_read', 'create' => 'blog_create', 'update' => 'blog_update', 'delete' => 'blog_delete'],
            'blog_category'                     => ['read' => 'blog_category_read', 'create' => 'blog_category_create', 'update' => 'blog_category_update', 'delete' => 'blog_category_delete'],

            'faqs'                              => ['read' => 'faqs_read', 'create' => 'faqs_create', 'update' => 'faqs_update', 'delete' => 'faqs_delete'],

            'heading
            _notice'                    => ['read' => 'heading
            _notice_read', 'create' => 'heading
            _notice_create', 'update' => 'heading
            _notice_update', 'delete' => 'heading
            _notice_delete'],


            'reviewsCategory'                   => ['read' => 'reviews_category_read', 'create' => 'reviews_category_create', 'update' => 'reviews_category_update', 'delete' => 'reviews_category_delete'],

            'reviews'                           => ['read' => 'reviews_read', 'create' => 'reviews_create', 'update' => 'reviews_update', 'delete' => 'reviews_delete'],

            'category'                          => ['read' => 'category_read', 'create' => 'category_create', 'update' => 'category_update', 'delete' => 'category_delete'],

            'subcategory'                       => ['read' => 'subcategory_read', 'create' => 'subcategory_create', 'update' => 'subcategory_update', 'delete' => 'subcategory_delete'],

            'product'                           => ['read' => 'product_read', 'create' => 'product_create', 'update' => 'product_update', 'delete' => 'product_delete'],

            'product_faq'                       => ['read' => 'product_faq_read', 'create' => 'product_faq_create', 'update' => 'product_faq_update', 'delete' => 'product_faq_delete'],

            'product_blog'                      => ['read' => 'product_blog_read', 'create' => 'product_blog_create', 'update' => 'product_blog_update', 'delete' => 'product_blog_delete'],

            'customer'                          => ['read' => 'customer_read', 'create' => 'customer_create', 'update' => 'customer_update', 'delete' => 'customer_delete'],

            'order'                             => ['read' => 'order_read', 'order_view_read' => 'order_view_read', 'create' => 'order_create', 'update' => 'order_update', 'delete' => 'order_delete', 'order_invoice_print' => 'order_invoice_print', 'order_review_request' => 'order_review_request'],

            'attribute'                         => ['read' => 'attribute_read', 'create' => 'attribute_create', 'update' => 'attribute_update', 'delete' => 'attribute_delete'],

            'attribute_value'                   => ['read' => 'attribute_value_read', 'create' => 'attribute_value_create', 'update' => 'attribute_value_update', 'delete' => 'attribute_value_delete'],

            'stock_manage'                      => ['read' => 'stock_manage_read', 'create' => 'stock_manage_create', 'update' => 'stock_manage_update', 'delete' => 'stock_manage_delete'],

            'product_delivery'                  => ['read' => 'product_delivery_read', 'create' => 'product_delivery_create', 'update' => 'product_delivery_update', 'delete' => 'product_delivery_delete'],

            'customer_inquiry'                  => ['read' => 'customer_inquiry_read', 'delete' => 'customer_inquiry_delete'],

            'reports'                           =>
            [
                'order_reports_read'            => 'order_reports_read',
                'stock_reports_read'            => 'stock_reports_read',
                'sales_reports_read'            => 'sales_reports_read',
                'profit_reports_read'           => 'profit_reports_read',
                'product_stock_reports_read'    => 'product_stock_reports_read',
                'customer_reports_read'         => 'customer_reports_read'
            ],

            'widget'                            => ['read' => 'widget_read', 'create' => 'widget_create', 'update' => 'widget_update', 'delete' => 'widget_delete'],


        ];
    }
}
