<?php

namespace App\Services;

class SchemaService
{
    public static function generateProductSchema($product)
    {

        $cleanDescription = strip_tags(html_entity_decode($product->short_description));

        // Remove emojis and special characters
        $cleanDescription = preg_replace('/[^\w\s\.,?!]/u', '', $cleanDescription);


        // Prepare dynamic FAQs
        $faqs = [];

        if ($product->productFaq->count()) {
            foreach ($product->productFaq as $faq) {
                $faqs[] = [
                    "@type" => "Question",
                    "name" => $faq->title,
                    "acceptedAnswer" => [
                        "@type" => "Answer",
                        "text" => strip_tags(html_entity_decode($faq->discription)) ?: "No answer available.",
                    ],
                ];
            }
        }


        // Base schema
        $schema = [
            "@context" => "https://schema.org",
            "@graph" => [
                [
                    "@type" => "Product",
                    "name" => $product->name,
                    "image" => getImage($product->image, 'original'),
                    "description" => $cleanDescription,
                    "category" => optional($product->category)->title ?: "Uncategorized",
                    "offers" => [
                        "@type" => "Offer",
                        "price" => $product->variants->min('selling_price') ?: "0.00",
                        "priceCurrency" => "BDT",
                        "availability" => $product->quantity > 0 ? "https://schema.org/InStock" : "https://schema.org/OutOfStock",
                        "url" => url()->current(),
                    ],
                ]
            ],
        ];

        // Add FAQPage only if FAQs exist
        if (!empty($faqs)) {
            $schema["@graph"][] = [
                "@type" => "FAQPage",
                "mainEntity" => $faqs,
            ];
        }

        return $schema;
    }
}
