<?php

namespace App\Enums;

enum WidgetType: string
{
    case HERO               = 'hero';
    case IMAGE_BANNER       = 'image_banner';
    case FEATURE_BLOCK      = 'feature_block';
    case INFORMATIVE        = 'informative';

    case BROWSE_CATEGORY        = 'browse_category';
    case PRODUCT_GALLERY_ONE    = 'product_gallery_one';
    case PRODUCT_GALLERY_TWO    = 'product_gallery_two';
    case PRODUCT_GALLERY_THREE  = 'product_gallery_three';
    case PRODUCT_GALLERY_FOUR   = 'product_gallery_four';
    case PRODUCT_BY_CATEGORY    = 'product_by_category';
    case BLOG                   = 'blog';
    case FAQ                    = 'faq';
    // case SLIDER             = 'slider';

    public function view(): string
    {
        return match ($this) {
            self::HERO                  => 'frontend.widgets.hero',
            self::IMAGE_BANNER          => 'frontend.widgets.image-banner',
            self::FEATURE_BLOCK         => 'frontend.widgets.feature-block',
            self::INFORMATIVE           => 'frontend.widgets.informative',

            self::BROWSE_CATEGORY       => 'frontend.widgets.browse-category',
            self::PRODUCT_GALLERY_ONE   => 'frontend.widgets.product-gallery-one',
            self::PRODUCT_GALLERY_TWO   => 'frontend.widgets.product-gallery-two',
            self::PRODUCT_GALLERY_THREE => 'frontend.widgets.product-gallery-three',
            self::PRODUCT_GALLERY_FOUR  => 'frontend.widgets.product-gallery-four',
            self::PRODUCT_BY_CATEGORY   => 'frontend.widgets.product-by-category',

            self::BLOG                  => 'frontend.widgets.blog-gallery',
            self::FAQ                   => 'frontend.widgets.faq',

            // self::SLIDER                => 'frontend.widgets.slider',
        };
    }

    public function demo(): string
    {
        return match ($this) {
            self::HERO                  => 'backend/images/widgets/hero.jpeg',
            self::IMAGE_BANNER          => 'backend/images/widgets/image-banner.jpeg',
            self::FEATURE_BLOCK         => 'backend/images/widgets/feature-block.jpeg',
            self::INFORMATIVE           => 'backend/images/widgets/informative.jpeg',

            self::BROWSE_CATEGORY       => 'backend/images/widgets/browse-category.jpeg',

            self::PRODUCT_GALLERY_ONE   => 'backend/images/widgets/product-gallery-one.jpeg',
            self::PRODUCT_GALLERY_TWO   => 'backend/images/widgets/product-gallery-two.jpeg',
            self::PRODUCT_GALLERY_THREE => 'backend/images/widgets/product-gallery-three.jpeg',
            self::PRODUCT_GALLERY_FOUR  => 'backend/images/widgets/product-gallery-four.jpeg',
            self::PRODUCT_BY_CATEGORY   => 'backend/images/widgets/product-by-category.jpeg',

            self::BLOG                  => 'backend/images/widgets/blog-gallery.jpeg',
            self::FAQ                   => 'backend/images/widgets/faq.jpeg',

            // self::SLIDER                => 'backend/images/widgets/slider.jpeg',
        };
    }

    public static function settingsFields(): array
    {
        return [
            ['name' => 'container',         'type' => 'select', 'optional' => true, 'options' => ['container' => ___('label.default'), 'container-fluid' => 'Container Fluid'], 'default' => 'container'],
            ['name' => 'padding_top',       'type' => 'number', 'optional' => true, 'default' => 0],
            ['name' => 'padding_bottom',    'type' => 'number', 'optional' => true, 'default' => 50],
            ['name' => 'background',        'type' => 'select', 'optional' => true, 'options' => ['bg_color' => ___('label.color'), 'bg_image' => ___('label.image'), 'both' => ___('label.both')], 'default' => null],
            ['name' => 'bg_color',          'type' => 'color',  'optional' => true, 'default' => '#ffffff'],
            ['name' => 'bg_image',          'type' => 'file',   'optional' => true, 'default' => null],
        ];
    }

    public function fields(): array
    {
        // $keys = ['name', 'type', 'img_sizes, 'options', 'data_url', 'multiple', 'optional', default]; // each array must have 'name  and 'type' and others are depends . img_sizes for image (if need) 

        return match ($this) {
            self::HERO => [
                ['name' => 'image_one',         'type' => 'file',   'img_sizes' => ['thumb' => [120, 120], 'medium' => [230, 230]]],
                ['name' => 'image_one_link',    'type' => 'url'],
                ['name' => 'image_two',         'type' => 'file',   'img_sizes' => ['thumb' => [120, 120], 'medium' => [230, 230]]],
                ['name' => 'image_two_link',    'type' => 'url'],
                ['name' => 'image_three',       'type' => 'file',   'img_sizes' => ['thumb' => [120, 120], 'medium' => [230, 230]]],
                ['name' => 'image_three_link',  'type' => 'url'],
                ['name' => 'image_four',        'type' => 'file',   'img_sizes' => ['small' => [400, 120], 'large' => [760, 230]]],
                ['name' => 'image_four_link',   'type' => 'url'],
            ],


            self::IMAGE_BANNER => [
                ['name' => 'image', 'type' => 'file'],
                ['name' => 'link',  'type' => 'url'],
            ],

            self::FEATURE_BLOCK => [
                ['name' => 'block_one_icon',            'type' => 'file'],
                ['name' => 'block_one_heading',         'type' => 'text'],
                ['name' => 'block_one_description',     'type' => 'textarea'],

                ['name' => 'block_two_icon',            'type' => 'file'],
                ['name' => 'block_two_heading',         'type' => 'text'],
                ['name' => 'block_two_description',     'type' => 'textarea'],

                ['name' => 'block_three_icon',          'type' => 'file'],
                ['name' => 'block_three_heading',       'type' => 'text'],
                ['name' => 'block_three_description',   'type' => 'textarea'],

                ['name' => 'block_four_icon',           'type' => 'file'],
                ['name' => 'block_four_heading',        'type' => 'text'],
                ['name' => 'block_four_description',    'type' => 'textarea'],
            ],

            self::INFORMATIVE => [
                ['name' => 'heading',           'type' => 'text', 'optional' => true],
                ['name' => 'description',       'type' => 'textarea', 'optional' => true],
                // ['name' => 'button_one_url',    'type' => 'url',    'optional' => true],
                // ['name' => 'button_one_text',   'type' => 'text',   'optional' => true],
                // ['name' => 'button_two_url',    'type' => 'url',    'optional' => true],
                // ['name' => 'button_two_text',   'type' => 'text',   'optional' => true],
            ],

            self::BROWSE_CATEGORY   => [
                ['name' => 'categories',  'type'  => 'select',  'data_url' => route('category.search'), 'optional' => true, 'multiple' => true],
            ],

            self::PRODUCT_GALLERY_ONE   => [
                ['name' => 'button_link',   'type' => 'url', 'optional' => true],
                ['name' => 'button_text',   'type' => 'text'],
                ['name' => 'category',      'type'  => 'select',    'data_url' => route('category.search'), 'optional' => true],
                ['name' => 'products',      'type'  => 'select',    'data_url' => route('product.search'),  'optional' => true, 'multiple' => true,],
                ['name' => 'product_badge', 'type' => 'text', 'optional' => true,],
            ],

            self::PRODUCT_GALLERY_TWO => [
                ['name' => 'button_link',       'type' => 'url', 'optional' => true],
                ['name' => 'button_text',       'type' => 'text'],
                ['name' => 'banner_heading',    'type' => 'text'],
                ['name' => 'banner_slogan',     'type' => 'text'],
                ['name' => 'banner_link',       'type' => 'url'],
                ['name' => 'banner_button',     'type' => 'text'],
                ['name' => 'banner_image',      'type' => 'file'],
                ['name' => 'product_badge',     'type' => 'text', 'optional' => true,],
                ['name' => 'category',          'type'  => 'select',    'data_url' => route('category.search'), 'optional' => true],
                ['name' => 'products',          'type'  => 'select',    'data_url' => route('product.search'),  'optional' => true, 'multiple' => true,],
            ],

            self::PRODUCT_GALLERY_THREE   => [
                ['name' => 'heading',       'type' => 'text'],
                ['name' => 'description',   'type' => 'textarea'],
                ['name' => 'category',      'type'  => 'select',    'data_url' => route('category.search'), 'optional' => true],
                ['name' => 'products',      'type'  => 'select',    'data_url' => route('product.search'),  'optional' => true, 'multiple' => true,],
            ],

            self::PRODUCT_GALLERY_FOUR   => [
                ['name' => 'heading',       'type' => 'text'],
                ['name' => 'description',   'type' => 'textarea'],
                ['name' => 'category',      'type'  => 'select',    'data_url' => route('category.search'), 'optional' => true],
                ['name' => 'products',      'type'  => 'select',    'data_url' => route('product.search'),  'optional' => true, 'multiple' => true,],
            ],

            self::PRODUCT_BY_CATEGORY   => [
                ['name' => 'heading',       'type' => 'text'],
                ['name' => 'description',   'type' => 'textarea'],
                ['name' => 'categories',    'type'  => 'select',    'data_url' => route('category.search'), 'multiple' => true,],
            ],

            self::BLOG   => [
                ['name' => 'heading',       'type' => 'text'],
                ['name' => 'description',   'type' => 'textarea'],
                ['name' => 'blogs',         'type' => 'select', 'data_url' => route('blog.search'), 'multiple' => true, 'optional' => true],
            ],

            self::FAQ   => [
                ['name' => 'heading',       'type' => 'text'],
                ['name' => 'description',   'type' => 'textarea'],
            ],

            default => [], // Dynamic widgets use related models
        };
    }
}
