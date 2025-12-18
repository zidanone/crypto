<?php

namespace App\Traits;

trait FileInfo
{

    /*
    |--------------------------------------------------------------------------
    | File Information
    |--------------------------------------------------------------------------
    |
    | This trait basically contain the path of files and size of images.
    | All information are stored as an array. Developer will be able to access
    | this info as method and property using FileManager class.
    |
    */

    public function fileInfo(){
        $data['withdrawVerify'] = [
            'path'=>'assets/images/verify/withdraw'
        ];
        $data['depositVerify'] = [
            'path'      =>'assets/images/verify/deposit'
        ];
        $data['verify'] = [
            'path'      =>'assets/verify'
        ];
        $data['default'] = [
            'path'      => 'assets/images/general/default.png',
        ];
        $data['ticket'] = [
            'path'      => 'assets/support',
        ];
        $data['logoIcon'] = [
            'path'      => 'assets/images/general',
            'size'      => '140x40',
        ];
        $data['favicon'] = [
            'size'      => '128x128',
        ];
        $data['extensions'] = [
            'path'      => 'assets/images/plugins',
            'size'      => '36x36',
        ];
        $data['seo'] = [
            'path'      => 'assets/images/seo',
            'size'      => '1180x600',
        ];
        $data['userProfile'] = [
            'path'      =>'assets/images/user/profile',
            'size'      =>'350x300',
        ];
        $data['adminProfile'] = [
            'path'      =>'assets/admin/images/profile',
            'size'      =>'400x400',
        ];
        $data['adImage'] = [
            'path'      =>'assets/images/frontend/adImage',
        ];

        $data['paymentGateway'] = [
            'path'      => 'assets/images/gateway/method',
            'size'      => '400x400',
        ];
        $data['withdrawMethod'] = [
            'path'      => 'assets/images/withdraw/method',
            'size'      => '400x400',
        ];


                $data['frontend']  = [
            'path'      =>'assets/images/frontend',
        ];

        $data['categoryImage']= [
            'path'      =>'assets/images/frontend',
            'size'      =>'416x318',
        ];

        $data['banner_one']= [
            'path'      =>'assets/images/frontend/banner_one',
        ];

        $data['about_one']= [
            'path'      =>'assets/images/frontend/about_one',
            'size'      =>'322x441',
        ];
        $data['service_one']= [
            'path'      =>'assets/images/frontend/service_one',

        ];
        $data['choose_us_one']= [
            'path'      =>'assets/images/frontend/choose_us_one',
        ];

        $data['faq_one']= [
            'path'      =>'assets/images/frontend/faq_one',

        ];

        $data['testimonial_one']= [
            'path'      =>'assets/images/frontend/testimonial_one',

        ];
        $data['blog_one']= [
            'path'      =>'assets/images/frontend/blog_one',

        ];

        $data['marque']= [
            'path'      =>'assets/images/frontend/marque',
        ];

        $data['common']= [
            'path'      =>'assets/templates/default/images/shape',
        ];
        
        return $data;
	}

}
