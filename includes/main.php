<?php

require 'vendor/autoload.php';

use Melbahja\Seo\MetaTags;
use Spatie\SchemaOrg\Schema;
use Spatie\SchemaOrg\Enum\Rating;


function base_url()
{
    // Get the protocol (http or https)
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';

    // Get the host (domain name)
    $host = $_SERVER['HTTP_HOST'];

    // Get the current directory (root folder)
    $root = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

    // Combine everything to form the base URL
    return $protocol . '://' . $host . $root . '/';
}

function url_to($url)
{
    return base_url() . $url . '.php';
}


// function generateSchemas($businessName, $businessAddress, $businessPhone, $reviewRating, $reviewDescription, $reviewAuthor, $orgName, $orgUrl)
// {
//     // LocalBusiness Schema
//     $localBusiness = Schema::localBusiness()
//         ->name($businessName)
//         ->address(
//             Schema::postalAddress()
//                 ->streetAddress($businessAddress['street'])
//                 ->addressLocality($businessAddress['city'])
//                 ->addressRegion($businessAddress['state'])
//                 ->postalCode($businessAddress['postalCode'])
//                 ->addressCountry($businessAddress['country'])
//         )
//         ->telephone($businessPhone);

//     // Review Schema
//     $review = Schema::review()
//         ->reviewRating(
//             Schema::rating()
//                 ->ratingValue($reviewRating['ratingValue'])
//                 ->bestRating(5)
//         )
//         ->author(Schema::person()->name($reviewAuthor))
//         ->description($reviewDescription);

//     // Organization Schema
//     $organization = Schema::organization()
//         ->name($orgName)
//         ->url($orgUrl);

//     // Return the schemas as separate JSON-LD formatted data
//     return [
//         'localBusiness' => $localBusiness->toScript(),
//         'review' => $review->toScript(),
//         'organization' => $organization->toScript()
//     ];
// }

// function generateMetaTags($title, $keywords = null, $description = null, $image = null, $canonical = null)
// {
//     $metatags = new MetaTags();
//     $metatags
//         ->title($title)
//         ->description($description)
//         ->meta('author', 'Treetops Inn')
//         ->meta('keywords', $keywords ?? 'hotels in chennai, hotel in anna nagar, party hall in chennai, party hall in anna nagar')
//         ->image($image)
//         ->canonical($canonical ?? base_url());

//     return $metatags;
// }
