<?php

namespace App\Providers;


use Illuminate\Support\ServiceProvider;
use App\Repositories\Cart\CartInterface;



use App\Repositories\Faqs\FaqsInterface;
use App\Repositories\Role\RoleInterface;
use App\Repositories\Todo\TodoInterface;
use App\Repositories\User\UserInterface;
use App\Repositories\Cart\CartRepository;
use App\Repositories\Faqs\FaqsRepository;
use App\Repositories\Role\RoleRepository;
use App\Repositories\Todo\TodoRepository;
use App\Repositories\User\UserRepository;
use App\Repositories\Order\OrderInterface;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Report\ReportInterface;
use App\Repositories\Upload\UploadInterface;
use App\Repositories\Widget\WidgetInterface;
use App\Repositories\Report\ReportRepository;
use App\Repositories\Upload\UploadRepository;
use App\Repositories\Widget\WidgetRepository;
use App\Repositories\Product\ProductInterface;
use App\Repositories\Reviews\ReviewsInterface;
use App\Repositories\Product\ProductRepository;
use App\Repositories\Reviews\ReviewsRepository;
use App\Repositories\Delivery\DeliveryInterface;
use App\Repositories\Language\LanguageInterface;
use App\Repositories\Settings\SettingsInterface;
use App\Repositories\Delivery\DeliveryRepository;
use App\Repositories\Language\LanguageRepository;
use App\Repositories\Settings\SettingsRepository;
use App\Repositories\BlockList\BlockListInterface;
use App\Repositories\HowItWork\HowItWorkInterface;
use App\Repositories\BlockList\BlockListRepository;
use App\Repositories\HowItWork\HowItWorkRepository;
use App\Repositories\SocialIcon\SocialIconInterface;
use App\Repositories\SocialIcon\SocialIconRepository;
use App\Repositories\Product\Category\CategoryInterface;
use App\Repositories\ReturnPolicy\ReturnPolicyInterface;
use App\Repositories\Product\Category\CategoryRepository;
use App\Repositories\ReturnPolicy\ReturnPolicyRepository;
use App\Repositories\LoginActivity\LoginActivityInterface;
use App\Repositories\SlidingNotice\SlidingNoticeInterface;
use App\Repositories\LoginActivity\LoginActivityRepository;
use App\Repositories\SlidingNotice\SlidingNoticeRepository;
use App\Repositories\CustomerInquiry\CustomerInquiryInterface;
use App\Repositories\Product\SubCategory\SubCategoryInterface;
use App\Repositories\CustomerInquiry\CustomerInquiryRepository;
use App\Repositories\Product\SubCategory\SubCategoryRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(LoginActivityInterface::class,         LoginActivityRepository::class);

        $this->app->bind(SettingsInterface::class,              SettingsRepository::class);

        $this->app->bind(LanguageInterface::class,              LanguageRepository::class);

        $this->app->bind(UploadInterface::class,                UploadRepository::class);

        // $this->app->bind(AuthInterface::class,               AuthRepository::class);

        $this->app->bind(UserInterface::class,                  UserRepository::class);

        $this->app->bind(RoleInterface::class,                  RoleRepository::class);

        $this->app->bind(TodoInterface::class,                  TodoRepository::class);



        $this->app->bind(FaqsInterface::class,                  FaqsRepository::class);


        $this->app->bind(ReviewsInterface::class,               ReviewsRepository::class);

        $this->app->bind(HowItWorkInterface::class,             HowItWorkRepository::class);


        $this->app->bind(SocialIconInterface::class,            SocialIconRepository::class);

        $this->app->bind(CategoryInterface::class,              CategoryRepository::class);

        $this->app->bind(SubCategoryInterface::class,           SubCategoryRepository::class);

        $this->app->bind(ProductInterface::class,               ProductRepository::class);


        // //////////////////////////////////////////////////////////////////////////////////////////
        $this->app->bind(OrderInterface::class,                 OrderRepository::class);
        // /////////////////////////////////////////////////////////////////////////////////////////


        $this->app->bind(DeliveryInterface::class,              DeliveryRepository::class);
        // $this->app->bind(FrontendOrderInterface::class,         FrontendOrderRepository::class);

        $this->app->bind(CustomerInquiryInterface::class,       CustomerInquiryRepository::class);
        $this->app->bind(ReportInterface::class,                ReportRepository::class);

        $this->app->bind(SlidingNoticeInterface::class,         SlidingNoticeRepository::class);

        $this->app->bind(BlockListInterface::class,             BlockListRepository::class);

        $this->app->bind(WidgetInterface::class,                WidgetRepository::class);

        $this->app->bind(CartInterface::class,                CartRepository::class);

        // ///////////////////////////////
        $this->app->bind(ReturnPolicyInterface::class,                ReturnPolicyRepository::class);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
