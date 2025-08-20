<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use Illuminate\Support\Facades\URL;
use App\Models\Backend\Product;
use App\Enums\CountryWiseVisiblity;
use App\Models\Backend\Blog;
use App\Models\Backend\Category;
use App\Models\Backend\SubCategory;

class SitemapController extends Controller
{
    public function generate()
    {
        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>');

        // include site maps 
        $xml = $this->addPagesMap($xml);
        $xml = $this->addProductMap($xml);
        $xml = $this->addBlogMap($xml);
        $xml = $this->addCategoryMap($xml);
        $xml = $this->addSubcategoryMap($xml);

        // Save the sitemap to the public directory
        $sitemapPath = public_path('sitemap.xml');
        $xml->asXML($sitemapPath);

        return redirect()->route('seo.settings.index')->with('success', 'Sitemap Generated Successfully');
    }

    public function viewSiteMap()
    {
        return response()->file(public_path('sitemap.xml'), [
            'Content-Type' => 'application/xml',
        ]);
    }


    private function addPagesMap($xml)
    {
        $pages = [
            'home'      => route('home'),
            'shop'      => route('shop'),
            'about'     => route('about'),
            'review'    => route('review'),
            'blog'      => route('blog'),
            'contact'   => route('contact'),
        ];

        foreach ($pages as $page) {
            $url = $xml->addChild('url');
            $url->addChild('loc', $page);
            $url->addChild('lastmod', now()->toAtomString());
            $url->addChild('changefreq', 'daily');
            $url->addChild('priority', '1.0');
        }

        return $xml;
    }

    private function addProductMap($xml)
    {
        $products = Product::where('status', Status::ACTIVE)->get(['permalink', 'country_wise_visiblity', 'updated_at']);
        foreach ($products as $product) {
            $url = $xml->addChild('url');
            $url->addChild('loc', URL::to('/product/' . $product->permalink));
            $url->addChild('lastmod', $product->updated_at->toAtomString());
            $url->addChild('changefreq', 'weekly');
            $url->addChild('priority', $product->country_wise_visiblity == CountryWiseVisiblity::BANGLADESH->value ? '0.5' : '1.0');
        }
        return $xml;
    }

    private function addBlogMap($xml)
    {
        $blogs = Blog::where('status', Status::ACTIVE)->get(['slug', 'updated_at']);
        foreach ($blogs as $blog) {
            $url = $xml->addChild('url');
            $url->addChild('loc',  route('blog.details', ['slug' => $blog->slug]));
            $url->addChild('lastmod', $blog->updated_at->toAtomString());
            $url->addChild('changefreq', 'weekly');
            $url->addChild('priority', '1.0');
        }
        return $xml;
    }

    private function addCategoryMap($xml)
    {
        $categories = Category::where('status', Status::ACTIVE)->get(['id', 'updated_at']);
        foreach ($categories as $category) {
            $url = $xml->addChild('url');
            $url->addChild('loc',  route('shop', ['category_id' => $category->id]));
            $url->addChild('lastmod', $category->updated_at->toAtomString());
            $url->addChild('changefreq', 'weekly');
            $url->addChild('priority', '1.0');
        }
        return $xml;
    }

    private function addSubcategoryMap($xml)
    {
        $subCategories = SubCategory::where('status', Status::ACTIVE)->get(['id', 'category_id', 'updated_at']);
        foreach ($subCategories as $item) {
            $url = $xml->addChild('url');
            $url->addChild('loc', htmlspecialchars(route('shop', ['category_id' => $item->category_id, 'sub_category_id' => $item->id]), ENT_QUOTES, 'UTF-8'));
            $url->addChild('lastmod', $item->updated_at->toAtomString());
            $url->addChild('changefreq', 'weekly');
            $url->addChild('priority', '1.0');
        }
        return $xml;
    }
}
