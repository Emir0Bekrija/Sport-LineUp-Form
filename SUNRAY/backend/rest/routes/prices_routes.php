<?php

use OpenApi\Annotations as OA;
require_once __DIR__ . '/../services/PricesService.class.php';

Flight::set('prices_service', new PricesService());


Flight::group('/prices', function() {

    Flight::route('GET /', function() {
        $prices_service = Flight::get('prices_service');
        $data = $prices_service->get_prices();
        Flight::json(['data' => $data]);
    });


    //na ovaj nacin dobijam konkretan item sa zadnjom cijenom
    Flight::route('POST /product_from_website', function() {
        $prices_service = Flight::get('prices_service');
        $data = Flight::request()->data->getData();
        $product_id=$data['product_id'];
        $website_id=$data['website_id'];
        
        if (!empty($product_id) && !empty($website_id)) {
            $data = $prices_service->product_data($product_id, $website_id);
            Flight::json(['data' => $data]);
        } else {
            // Return an error response if parameters are missing
            Flight::json(['error' => 'Missing required parameters: product_id and website_id'], 400);
        }
    });

    //na ovaj nacin dobijam sve iteme sa zadnjom cijenom sa odredjenog website-a
    Flight::route('POST /all_from_website', function() {
        $prices_service = Flight::get('prices_service');
        $data = Flight::request()->data->getData();
        $website_id=$data['website_id'];
        
        if (!empty($website_id)) {
            $data = $prices_service->get_prices_by_website_id($website_id);
            Flight::json(['data' => $data]);
        } else {
            // Return an error response if parameters are missing
            Flight::json(['error' => 'Missing required parameters: website_id'], 400);
        }
    });

    //ova nema ni u dao ni u servisu
    Flight::route('POST /all_prices_for_product', function() {
        $prices_service = Flight::get('prices_service');
        $data = Flight::request()->data->getData();
        $product_id=$data['product_id'];
    
        if (!empty($product_id)) {
            $data = $prices_service->get_prices_by_product_id($product_id);
            Flight::json(['data' => $data]);
        } else {
            // Return an error response if parameters are missing
            Flight::json(['error' => 'Missing required parameters: product_id'], 400);
        }
    });

    //ova ruta je bila dobra 
    /*Flight::route('POST /get_all_prices_by_product_id', function() {
        $prices_service = Flight::get('prices_service');
        $data = Flight::request()->data->getData();
        $product_id=$data['product_id'];
        $website_id=$data['website_id'];
    
        if (!empty($product_id) && !empty($website_id)) {
            $data = $prices_service->get_all_prices_by_product_id($product_id, $website_id);
            Flight::json(['data' => $data]);
        } else {
            // Return an error response if parameters are missing
            Flight::json(['error' => 'Missing required parameters: product_id'], 400);
        }
    });*/

    

    Flight::route('POST /get_all_prices_by_product_id', function() {
        $prices_service = Flight::get('prices_service');
        $data = Flight::request()->data->getData();
        $product_id = $data['product_id'];
        $website_id=$data['website_id'];    
        if (!empty($product_id)) {
            $data = $prices_service->get_all_prices_by_product_id($product_id, $website_id);
            // Get all website IDs for the product
            $web_ids = $prices_service->get_website_for_product_id($product_id, $website_id);

            $result = [];
            foreach ($web_ids as $web) {
                $website_id = $web['WebsiteID'];
                $website_name = $web['Name'];
                // Fetch prices for the product on this website
                $prices = $prices_service->get_all_prices_by_product_id($product_id, $website_id);
                $result[] = [
                    'website_id' => $website_id,
                    'website_name' => $website_name,
                    'prices' => $prices
                ];
            }

            // Return the organized JSON response
            Flight::json(["data" => $data, 'products' => $result]);
        } else {
            // Return an error response if parameters are missing
            Flight::json(['error' => 'Missing required parameters: product_id'], 400);
        }
    });



    //sa ovom rutom dobijam detalje svi produkta sa svih website zadnjom cijenom
    Flight::route('GET /all_prices_from_products', function() {
        $prices_service = Flight::get('prices_service');
        $data = $prices_service->get_all_prices_from_products();
        Flight::json(['data' => $data]);
    });

    //sa ovom rutom dobijam sve produkte sa zadnjom cijenom
    Flight::route('GET /lowest_prices', function() {
        $prices_service = Flight::get('prices_service');
        $data = $prices_service->lowest_prices();
        Flight::json(['data' => $data]);
    });

    //sa ovom rutom dobijam zadnje cijene od odredjenog produkta
    Flight::route('POST /latest_prices_by_product_id', function() {
        $prices_service = Flight::get('prices_service');
        $data = Flight::request()->data->getData();
        $product_id=$data['product_id'];
    
        if (!empty($product_id)) {
            $data = $prices_service->get_latest_prices_by_product_id($product_id);
            Flight::json(['data' => $data]);
        } else {
            // Return an error response if parameters are missing
            Flight::json(['error' => 'Missing required parameters: product_id'], 400);
        }
    });


    Flight::route('POST /filter_by_product_id', function() {
        $prices_service = Flight::get('prices_service');
        $data = Flight::request()->data->getData();
        $product_id=$data['product_id'];
    
        if (!empty($product_id)) {
            $data = $prices_service->filter_by_product_id($product_id);
            Flight::json(['data' => $data]);
        } else {
            // Return an error response if parameters are missing
            Flight::json(['error' => 'Missing required parameters: product_id'], 400);
        }
    });

    Flight::route('POST /filter_by_website_ids', function() {
        $prices_service = Flight::get('prices_service');
        $data = Flight::request()->data->getData();
        
        $website_id = isset($data['website_id']) ? (array) $data['website_id'] : [];

        if (!empty($website_id)) {
            $data = $prices_service->filter_by_website_id($website_id);
            Flight::json(['data' => $data]);
        } else {
            Flight::json(['error' => 'Missing required parameters: website_id'], 400);
        }
    });

    Flight::route('POST /filter_by_product_id_and_website_id', function() {
        $prices_service = Flight::get('prices_service');
        $data = Flight::request()->data->getData();
        $product_id=$data['product_id'];
        $website_id=$data['website_id'];
    
        if (!empty($product_id) && !empty($website_id)) {
            $data = $prices_service->filter_by_product_id_and_website_id($product_id, $website_id);
            Flight::json(['data' => $data]);
        } else {
            // Return an error response if parameters are missing
            Flight::json(['error' => 'Missing required parameters: product_id and website_id'], 400);
        }
    });

    Flight::route('GET /prices_for_comparison/@product_id', function($product_id) {
        $prices_service = Flight::get('prices_service');
        $data = $prices_service->prices_for_comparison($product_id);
        Flight::json(['data' => $data]);
    });





});


