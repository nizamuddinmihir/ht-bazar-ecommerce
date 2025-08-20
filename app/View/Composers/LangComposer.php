<?php

namespace App\View\Composers;

use App\Enums\Status; 
use Illuminate\View\View;
use App\Repositories\Language\LanguageInterface;
use Illuminate\Support\Facades\Cache;

class LangComposer
{
    protected $repoLang;

    public function __construct(LanguageInterface $repoLang)
    {
        $this->repoLang     = $repoLang;
    }

    /**
     * @param View $view
     */
    public function compose(View $view)
    {
        $view->with('languages', Cache::remember("languages", now()->addMinutes(10), fn() => $this->repoLang->all(status: Status::ACTIVE)));
    }
}
