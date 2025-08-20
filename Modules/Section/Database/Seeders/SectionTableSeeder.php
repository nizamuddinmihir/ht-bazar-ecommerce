<?php

namespace Modules\Section\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Section\Enums\Type;
use Modules\Section\Entities\Section;
use Illuminate\Database\Eloquent\Model;
use App\Repositories\Upload\UploadInterface;

class SectionTableSeeder extends Seeder
{
    private $uploadRepo;

    public function __construct(UploadInterface $uploadRepo)
    {
        $this->uploadRepo = $uploadRepo;
    }

    public function run()
    {
        Model::unguard();

        foreach ($this->sectionData() as $data) {
            Section::create($data);
        }
    }


    public function sectionData(): array
    {
        return [
            
            // Revise Sections
            ['type' => Type::REVIEWS,                   'key' => 'section_name',                    'value' => 'Reviews'],
            ['type' => Type::REVIEWS,                   'key' => 'title',                           'value' => 'Best Reviews Our Subscriptions BD' ],
            ['type' => Type::REVIEWS,                   'key' => 'short_description',               'value' => 'Read honest reviews and opinions from customers of Subscriptions BD facebook page and group.' ],
            ['type' => Type::REVIEWS,                   'key' => 'facebook_review_link',            'value' => 'https://www.facebook.com' ],
            ['type' => Type::REVIEWS,                   'key' => 'trustpilot_review_link',          'value' => 'https://www.trustpilot.com' ],


            // Footer About Section
            ['type' => Type::FOOTER_CONTENT->value,              'key' => 'verified_by_image',              'value' => $this->uploadRepo->uploadByPath("frontend/assets/img/payment-method.webp")],
            ['type' => Type::FOOTER_CONTENT->value,              'key' => 'licenses_image',                 'value' => $this->uploadRepo->uploadByPath("frontend/assets/img/No-2-1.png")],



            // Product Details Section

            ['type' => Type::PRODUCT_DETAILS->value,           'key' => 'check_before_purchase_short_description',   'value' => 'By checking these details, you can ensure a smooth shopping experience!'],
            ['type' => Type::PRODUCT_DETAILS->value,           'key' => 'email_delivery_short_description',          'value' => 'Once your order is processed, you will receive an email confirmation with your order details. Shipping updates, tracking information, and any important notifications will be sent directly to your email.'],
            ['type' => Type::PRODUCT_DETAILS->value,           'key' => 'email_delivery_duration',                   'value' => '1-12 Hours'],
            ['type' => Type::PRODUCT_DETAILS->value,           'key' => 'support_short_description',                 'value' => 'Our customer support team is here to assist you with any inquiries or issues you may have. Whether it`s related to products, orders, or services, you can reach us via email, phone, or live chat for prompt and friendly assistance. '],
            ['type' => Type::PRODUCT_DETAILS->value,           'key' => 'support_duration',                          'value' => '11am - 1159pm (GMT +6)'],
            ['type' => Type::PRODUCT_DETAILS->value,           'key' => 'terms_short_description',                   'value' => 'By using our website and services, you agree to our Terms and Conditions. Please review them carefully to understand your rights and responsibilities regarding orders, payments, returns, and more.'],
            ['type' => Type::PRODUCT_DETAILS->value,           'key' => 'replacement_and_refund_policy',             'value' => 'Replacement And Refund Policy System'],
            ['type' => Type::PRODUCT_DETAILS->value,           'key' => 'shared_account_terms',                      'value' =>  'All users sharing the account are responsible for adhering to the Terms and Conditions. Any action taken on the account will be attributed to the primary account holder.'],
            ['type' => Type::PRODUCT_DETAILS->value,           'key' => 'term_and_conditions',                      'value' =>  ''],

            ['type' => Type::PRODUCT_DETAILS->value,           'key' => 'product_details_image',                     'value' =>  $this->uploadRepo->uploadByPath("frontend/assets/img/We-are-DBID-1.jpg")],


            // Privacy Policy page
            ['type' => Type::PRIVACY_POLICY->value,            'key' => 'title',                                     'value' => 'Privacy Policy'],
            ['type' => Type::PRIVACY_POLICY->value,            'key' => 'description',                               'value' => 'We collect several types of information for various purposes to provide and improve our services to you.'],

            // Return Policy
            ['type' => Type::RETURN_POLICY->value,             'key' => 'title',                                     'value' => 'Return Policy'],
            ['type' => Type::RETURN_POLICY->value,             'key' => 'description',                               'value' => '30-Day Return: You can return any product within 30 days of receiving it for a full refund or exchange.'],

            // TERMS CONDITION
            ['type' => Type::TERMS_AND_CONDITION->value,       'key' => 'title',                                     'value' => 'Terms & Condition'],
            ['type' => Type::TERMS_AND_CONDITION->value,       'key' => 'description',                               'value' => 'These Terms and Conditions ("Agreement") govern the use of the website, services, products, and any other offerings provided by [Your Company Name] ("we", "our", "us")'],

            // About Us
            ['type' => Type::ABOUT_US->value,                  'key' => 'about_image',                               'value' => $this->uploadRepo->uploadByPath("backend/images/about-images.webp")],
            ['type' => Type::ABOUT_US->value,                  'key' => 'title',                                     'value' => 'About Me and My Company'],
            ['type' => Type::ABOUT_US->value,                  'key' => 'description',                               'value' => '<h3 class="mb-3">About Subscriptions BD</h3><p>Subscriptions BD is the best e-commerce website for purchasing digital contents like subscriptions, digital keys, and more.</p><p>Welcome to <strong>Subscriptions BD</strong>, your trusted partner for online subscriptions and services in Bangladesh. Since our inception in 2019, we have been dedicated to providing reliable and convenient solutions for all your digital needs. Whether it’s entertainment, education, or productivity tools, we are here to connect you with the services that matter most to you.</p><h4 class="mt-4">Our Commitment to Trust and Security</h4><p>At <strong>Subscriptionsbd.net</strong>, we prioritize your trust and safety above all. We are proud to be a DBID verified seller under the Ministry of Commerce, Bangladesh, holding the DBID number: <strong>453105002</strong>. Our business operations are fully compliant with government regulations, including Trade License Number: <strong>2201010800020367</strong>.</p><p>To ensure secure transactions, we partner with trusted payment providers such as <strong>SSLcommerz</strong> and <strong>bKash Merchant</strong>. Your financial security is our top priority, and we go the extra mile to ensure a smooth, hassle-free purchasing experience.</p><h4 class="mt-4">Proven Excellence and Customer Satisfaction</h4><p>Over the years, we have successfully processed over <strong>15,000+</strong> orders, earning the trust and loyalty of customers across Bangladesh.</p><ul><li>Trustpilot Rating: <strong>4.8/5</strong></li><li>Hundreds of positive reviews on our Facebook page and group</li><li>Continuous focus on customer satisfaction and service excellence</li></ul><p class="mt-4">Thank you for choosing <strong>Subscriptionsbd.net</strong>. We look forward to serving you and helping you access the best services in the digital world.</p>'],
            ['type' => Type::ABOUT_US->value,                  'key' => 'trade_licence_number',                      'value' => 'xxxxxxxxxxxxxxxxxx'],
            ['type' => Type::ABOUT_US->value,                  'key' => 'dbid_number',                               'value' => 'xxxxxxxx'],
            ['type' => Type::ABOUT_US->value,                  'key' => 'uk_company_number',                         'value' => 'xxxxxxxxxxx'],
            ['type' => Type::ABOUT_US->value,                  'key' => 'bd_postal_address',                         'value' => 'মোঃ আব্দুল করিম<br>দক্ষিণ খিলগাঁও, খিলগাঁও<br>ঢাকা - ১২১৯<br>মোবাইল: +৮৮০১৭xxxxxxxx'],
            ['type' => Type::ABOUT_US->value,                  'key' => 'uk_postal_address',                         'value' => 'Mr. Abdul Karim <br> Flat 12B, 22 Churchill Gardens Rd<br>London, SW1V 3DW<br>Mobile: +44 7911 xxxxxx'],


            // About Us
            ['type' => Type::HOW_WE_WORK->value,               'key' => 'section_name',                              'value' => 'We Work'],
            ['type' => Type::HOW_WE_WORK->value,               'key' => 'title',                                     'value' => 'How We Work'],
            ['type' => Type::HOW_WE_WORK->value,               'key' => 'short_description',                         'value' => 'Why you can consider Subscriptions BD as your best E-Commerce for the digital products'],

            // home page notice
            ['type' => Type::HOME_PAGE_NOTICE->value,          'key' => 'home_page_notice',                          'value' => 'off'],
            ['type' => Type::HOME_PAGE_NOTICE->value,          'key' => 'description',                               'value' => 'A Home Page Notice typically refers to a message or announcement displayed on the home page of a website. This notice is often used to communicate important information to visitors. '],

            // home page notice
            ['type' => Type::VACATION_MODE->value,             'key' => 'vacation_mode',                             'value' => 'off'],
            ['type' => Type::VACATION_MODE->value,             'key' => 'start_time',                                'value' => '2024-12-24T23:59'],
            ['type' => Type::VACATION_MODE->value,             'key' => 'end_time',                                  'value' => '2024-12-27T23:59'],

            // // About Us
            // ['type' => Type::QUICK_SUPPORT,              'key' => 'location',                                   'value' => '4517 Washington Ave. Manchester,Kentucky 39495' ],
            // ['type' => Type::QUICK_SUPPORT,              'key' => 'gmail',                                      'value' => 'support@jobnect.com' ],
            // ['type' => Type::QUICK_SUPPORT,              'key' => 'phone',                                      'value' => '+0088 12345678910' ],
        ];
    }
}
