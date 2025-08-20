<?php

namespace App\View\Composers;

use App\Enums\Status;
use Illuminate\View\View;
use App\Repositories\SocialIcon\SocialIconInterface;
use Illuminate\Support\Facades\Cache;

class SocialLinkComposer
{
    protected $repo;

    public function __construct(SocialIconInterface $repo)
    {

        $this->repo     = $repo;
    }

    /**
     * @param View $view
     */
    public function compose(View $view)
    {
        $view->with('social_links', Cache::remember('social_links', now()->addMinutes(10), fn() => $this->repo->all(status: Status::ACTIVE)));
    }
}
