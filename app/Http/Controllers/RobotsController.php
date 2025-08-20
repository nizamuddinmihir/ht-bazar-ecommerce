<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Models\Backend\Product;
use App\Enums\CountryWiseVisiblity;
use Illuminate\Support\Facades\Response;

class RobotsController extends Controller
{
    // Method to generate robots.txt
    public function generate()
    {
        $products = Product::where('status', Status::ACTIVE)->get();
        
        // Define the content of the robots.txt file
        $robotsContent = "User-agent: *\n";

        // Disallow everything by default
        // $robotsContent .= "Disallow: /product/\n";
        // $robotsContent .= "Disallow: /product\n";

        $robotsContent .= "Disallow: /login/\n";
        $robotsContent .= "Disallow: /login\n";

        $robotsContent .= "Disallow: /signup/\n";
        $robotsContent .= "Disallow: /signup\n";

        $robotsContent .= "Disallow: /cart/index\n";

        $robotsContent .= "Disallow: /cart\n"; 
        $robotsContent .= "Disallow: /cart/\n";

        $robotsContent .= "Disallow: /checkout/\n";

        $robotsContent .= "Disallow: /checkout\n";

        $robotsContent .= "Disallow: /manage\n";

        $robotsContent .= "Sitemap: https://subscriptionsbd.net/sitemap.xml\n";

        // Allow specific products that are available globally (not restricted to Bangladesh)
        // foreach ($products as $product) {
        //     // Allow crawling for these products
        //     $robotsContent .= "Allow: /product/{$product->permalink}\n";
            
        // }

        // Save the robots.txt to the public directory
        $robotsPath = public_path('robots.txt');
        file_put_contents($robotsPath, $robotsContent);

        return redirect()->route('seo.settings.index')->with('success', 'Robots.txt Generated Successfully');
    }

    // Method to serve the robots.txt file
    public function viewRobots()
    {
        return response()->file(public_path('robots.txt'), [
            'Content-Type' => 'text/plain',
        ]);
    }
}
