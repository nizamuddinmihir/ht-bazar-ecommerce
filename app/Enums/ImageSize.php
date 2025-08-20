<?php

namespace App\Enums;

interface ImageSize
{
    // Common Image size

    const IMAGE_100x100         = [100, 100];    //Backend Images
    const IMAGE_16x16           = [16, 16];     //Backend Setting Favicon
    const IMAGE_32x32           = [32, 32];     //Backend Setting Favicon

    const IMAGE_219x250         = [219, 250];   // hero image slider
    const IMAGE_670x500         = [670, 500];   // hero image slider
    const IMAGE_244x244         = [244, 244];   // best selling product image
    const IMAGE_371x250         = [371, 250];   //  blogs image Home Page
    const IMAGE_750x450         = [750, 450];   //  blogs Details page Image
    const IMAGE_345x345         = [345, 345];   // Product Details Page product Image
    const IMAGE_65x65           = [65, 65];     // Shoping Cart and View Cart product Images

    const IMAGE_1200x630        = [1200, 630];    //product og image & og image

    const IMAGE_1600x1600       = [1600, 1600];
    

    
}
