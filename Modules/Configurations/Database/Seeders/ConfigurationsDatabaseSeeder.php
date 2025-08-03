<?php

namespace Modules\Configurations\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Configurations\Entities\Configurations;
use App\Models\User;

class ConfigurationsDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * run only one time when application is in demo mode other wise that seed will override all the config
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $configurations = [
            'config_app_name' => 'SWAN ADMIN',
            'config_app_currency' => 'INR',
            'config_app_lang' => 'en',
            'config_app_logo' => '',
            'config_login_image' => '',
            'config_app_favicon_icon' => '',
            'config_app_timestamp' => 'Asia/Kolkata',
            'config_color_scheme_class' => 'bg-primary',
            'config_right_footer_1' => 'NCC',
            'config_right_footer_2' => 'V.1.0.0',
            'config_left_footer_1' => 'All rights reserved',
            'config_left_footer_2' => '©',
            'config_is_footer_fixed' => 'fixed-footer',
            'config_is_header_fixed' => 'fixed-header',
            'config_is_sidebar_fixed' => 'fixed-sidebar',
            'config_is_checked_notification' => 'fixed-notification',
            'config_mail_mailer' => 'smtp',
            'config_mail_host' => 'smtp.mailtrap.io',
            'config_mail_port'  => '2525',
            'config_mail_encryption' => '63b0729bfa34df',
            'config_mail_username' => 'dbc68a55f74a49',
            'config_mail_password' => 'tls',
            'config_mail_from' => 'admin@codheunger.in',
            'config_certificate_quality' => '1.0',
        ];

        foreach ($configurations as $key => $config) {
            $insert = [
                'config' => $key,
                'value' => $config,
            ];
            Configurations::create($insert);
        }
    }
}
