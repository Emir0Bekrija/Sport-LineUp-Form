<?php

require_once __DIR__ . "/BaseDao.class.php";

class PricesDao extends BaseDao {

    public function __construct() {
        parent::__construct("prices");
    }

    public function last_id(){
        return $this->connection->lastInsertId();
    }

    public function test_connection() {
        return $this->query("SELECT 1", []);
    }


    public function get_all_prices() {
        return $this->query("SELECT * FROM prices", []);
    }

    public function product_data($product_id, $website_id){
        return $this->query_unique(
            "SELECT 
                prdet.Name, 
                pri.Price, 
                pri.PriceNumeric,
                pri.Currency,
                web.Name AS WebsiteName, 
                prdet.Specification, 
                pri.ScrapedDate, 
                prod.Picture,
				prdet.ProductURL
            FROM 
                productdetails prdet
            JOIN 
                prices pri ON prdet.ProductID = pri.ProductID
            JOIN 
                websites web ON pri.WebsiteID = web.WebsiteID -- Corrected join condition
            JOIN 
                products prod ON prdet.ProductID = prod.ProductID
            WHERE 
                prdet.ProductID = :product_id AND pri.WebsiteID = :website_id AND prdet.WebsiteID = :website_id
            ORDER BY 
                pri.ScrapedDate DESC
            LIMIT 1;",
            ["product_id" => $product_id, "website_id" => $website_id]
        );
    }

    public function get_last_price_by_id($id) {
        return $this->query_unique(
            "SELECT * FROM products WHERE ProductID = :id", 
            ["id" => $id]);
    }

    public function get_properties_by_ids($property_ids) {
        // Convert array of property IDs to a comma-separated string for the query
        $ids_placeholder = implode(',', array_fill(0, count($property_ids), '?'));

        // Create the SQL query with placeholders
        $sql = "SELECT * FROM properties WHERE idproperties IN ($ids_placeholder)";

        // Execute the query with the array of property IDs
        return $this->query($sql, $property_ids);
    }


    public function get_prices_by_website_id($website_id){
        return $this->query(
            "SELECT pri.WebsiteID, pri.ProductID, prdet.Name, pri.Price, prdet.Specification, pri.ScrapedDate
            FROM productdetails prdet
            JOIN prices pri ON prdet.ProductID = pri.ProductID and prdet.WebsiteID = pri.WebsiteID
            WHERE pri.WebsiteID = :website_id
            AND pri.ScrapedDate = (
                SELECT MAX(p.ScrapedDate)
                FROM prices p
                WHERE p.ProductID = pri.ProductID AND p.WebsiteID = pri.WebsiteID
            )
            ORDER BY ProductID;",
            ["website_id" => $website_id]
        );
    }

    //NE KORISTIM NIGDJE
    public function get_latest_prices_by_product_id($productID) {
        return $this->query(
            "SELECT DISTINCT
                prdet.Name AS ProductName,
                pri.Price,

                web.Name AS WebsiteName,
                prdet.ProductID,
                prdet.WebsiteID,
                pri.ScrapedDate,
                pr.Picture
            FROM 
                productdetails prdet
            JOIN 
                (
                    SELECT 
                        p.ProductID, 
                        p.WebsiteID, 
                        MAX(p.ScrapedDate) AS LatestScrapedDate
                    FROM 
                        prices p
                    WHERE 
                        p.ProductID = :product_id
                    GROUP BY 
                        p.ProductID, p.WebsiteID
                ) latest_prices 
                ON prdet.ProductID = latest_prices.ProductID 
                AND prdet.WebsiteID = latest_prices.WebsiteID
            JOIN 
                prices pri 
                ON pri.ProductID = latest_prices.ProductID 
                AND pri.WebsiteID = latest_prices.WebsiteID 
                AND pri.ScrapedDate = latest_prices.LatestScrapedDate
            JOIN 
                websites web 
                ON prdet.WebsiteID = web.WebsiteID
            JOIN
                products pr 
                ON prdet.ProductID = pr.ProductID
            WHERE 
                prdet.ProductID = :product_id
            ORDER BY 
                prdet.WebsiteID ASC;",
            ["product_id" => $productID]
        );
    }

    public function get_all_prices_by_product_id($product_id, $website_id){
        return $this->query(
            "SELECT 
                pri.PriceNumeric,
                pri.Currency,
                pri.ScrapedDate,
                pri.WebsiteID,
                web.Name
            FROM 
                prices pri
            JOIN 
                productdetails prdet ON pri.ProductID = prdet.ProductID AND pri.WebsiteID = prdet.WebsiteID
            JOIN 
                websites web ON pri.WebsiteID = web.WebsiteID
            JOIN
                products pr ON pri.ProductID = pr.ProductID
            WHERE 
                pri.ProductID = ? AND pri.WebsiteID = ?
            ORDER BY 
                pri.ScrapedDate ASC",
            [$product_id, $website_id]
        );
    }

    public function get_website_for_product_id($product_id, $website_id){
        return $this->query(
            "SELECT pr.WebsiteID, web.Name 
             FROM productdetails pr
             JOIN websites web ON web.WebsiteID = pr.WebsiteID
             WHERE pr.ProductID = :product_id AND pr.WebsiteID != :website_id;",
            ["product_id"=>$product_id, "website_id"=>$website_id]
        );
    }


    public function get_all_prices_from_products(){
        return $this->query(
            "SELECT 
    pr.ProductID, 
    pr.ProductName, 
    pr.Picture, 
    web.WebsiteID, 
    web.Name AS WebsiteName, 
    pri.Price, 
    pri.PriceNumeric, 
    pri.ScrapedDate
FROM prices pri
JOIN (
    -- Get the latest scraped date for each product AND website
    SELECT ProductID, WebsiteID, MAX(ScrapedDate) AS LatestScrapeDate
    FROM prices
    GROUP BY ProductID, WebsiteID
) latest_prices 
ON pri.ProductID = latest_prices.ProductID 
AND pri.WebsiteID = latest_prices.WebsiteID 
AND pri.ScrapedDate = latest_prices.LatestScrapeDate
JOIN products pr ON pri.ProductID = pr.ProductID
JOIN websites web ON pri.WebsiteID = web.WebsiteID
ORDER BY pri.ScrapedDate DESC, web.WebsiteID ASC;",[]
        );
    }



    public function lowest_prices(){
        return $this->query(
            "SELECT 
				DISTINCT(prdet.ProductID),
                prdet.WebsiteId,
                prdet.Name AS ProductName,
                pri.Price,
                web.Name,
                pri.ScrapedDate,
                pr.Picture
            FROM 
                productdetails prdet
            JOIN 
                prices pri ON prdet.ProductID = pri.ProductID
            JOIN 
                websites web ON prdet.WebsiteID = web.WebsiteID
            JOIN
                products pr on prdet.ProductID = pr.ProductID
            WHERE 
                pri.ScrapedDate = (
                    SELECT MAX(p.ScrapedDate)
                    FROM prices p
                    WHERE p.ProductID = pri.ProductID
                )
                and
                pri.PriceNumeric = (
					SELECT MIN(p.PriceNumeric)
                    FROM prices p
                    WHERE p.ProductID = pri.ProductID and p.ScrapedDate = pri.ScrapedDate
                )
			GROUP BY
				prdet.ProductID
            ORDER BY 
                pri.ScrapedDate DESC, 
                prdet.WebsiteID ASC;",[]
        );

        

        
    }

    public function filter_by_product_id($product_id) {
    $query = "SELECT 
                prdet.Name AS ProductName,
                pri.Price,
                web.Name AS WebsiteName,
                prdet.ProductID,
                prdet.WebsiteID,
                pri.ScrapedDate,
                pr.Picture
            FROM 
                productdetails prdet
            JOIN 
                prices pri ON prdet.ProductID = pri.ProductID AND prdet.WebsiteID = pri.WebsiteID
            JOIN 
                websites web ON prdet.WebsiteID = web.WebsiteID
            JOIN
                products pr ON prdet.ProductID = pr.ProductID
            WHERE 
                pri.ScrapedDate = (
                    SELECT MAX(p.ScrapedDate)
                    FROM prices p
                    WHERE p.ProductID = pri.ProductID AND p.WebsiteID = pri.WebsiteID
                )
                AND pri.ProductID = ? 
            ORDER BY 
                pri.ScrapedDate DESC, 
                prdet.WebsiteID ASC;";

    $statement = $this->connection->prepare($query);
    $statement->execute([$product_id]);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}


    public function filter_by_website_id($website_id) {
        // Generate placeholders for the IN clause
        $placeholders = implode(", ", array_fill(0, count($website_id), "?"));

        $query = "SELECT 
                    prdet.Name AS ProductName,
                    pri.Price,
                    web.Name AS WebsiteName,
                    prdet.ProductID,
                    prdet.WebsiteID,
                    pri.ScrapedDate,
                    pr.Picture
                FROM 
                    productdetails prdet
                JOIN 
                    prices pri ON prdet.ProductID = pri.ProductID AND prdet.WebsiteID = pri.WebsiteID
                JOIN 
                    websites web ON prdet.WebsiteID = web.WebsiteID
                JOIN
                    products pr ON prdet.ProductID = pr.ProductID
                WHERE 
                    pri.ScrapedDate = (
                        SELECT MAX(p.ScrapedDate)
                        FROM prices p
                        WHERE p.ProductID = pri.ProductID AND p.WebsiteID = pri.WebsiteID
                    )
                    AND pri.WebsiteID IN ($placeholders) 
                ORDER BY 
                    pri.ScrapedDate DESC, 
                    prdet.WebsiteID ASC;";

        $statement = $this->connection->prepare($query);

        $statement->execute($website_id);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function filter_by_product_id_and_website_id($product_id, $website_id) {
        // Generate named placeholders for the IN clause
        $placeholders = implode(", ", array_map(fn($key) => ":website_id$key", array_keys($website_id)));

        $query = "SELECT 
                    prdet.Name AS ProductName,
                    pri.Price,
                    web.Name AS WebsiteName,
                    prdet.ProductID,
                    prdet.WebsiteID,
                    pri.ScrapedDate,
                    pr.Picture
                FROM 
                    productdetails prdet
                JOIN 
                    prices pri ON prdet.ProductID = pri.ProductID AND prdet.WebsiteID = pri.WebsiteID
                JOIN 
                    websites web ON prdet.WebsiteID = web.WebsiteID
                JOIN
                    products pr ON prdet.ProductID = pr.ProductID
                WHERE 
                    pri.ScrapedDate = (
                        SELECT MAX(p.ScrapedDate)
                        FROM prices p
                        WHERE p.ProductID = pri.ProductID AND p.WebsiteID = pri.WebsiteID
                    )
                    AND pri.ProductID = :product_id
                    AND pri.WebsiteID IN ($placeholders) 
                ORDER BY 
                    pri.ScrapedDate DESC, 
                    prdet.WebsiteID ASC;";

        // Prepare the statement
        $statement = $this->connection->prepare($query);

        // Bind parameters correctly
        $params = [":product_id" => $product_id];
        foreach ($website_id as $key => $id) {
            $params[":website_id$key"] = $id; // Assigning dynamic placeholders
        }

        // Execute with all parameters
        $statement->execute($params);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function prices_for_comparison($product_id){
        return $this->query(
            "SELECT 
                pri.PriceID, 
                pri.ProductID, 
                pri.WebsiteID, 
                pri.Price, 
                pri.ScrapedDate, 
                pri.PriceNumeric, 
                pri.Currency, 
                web.Name 
            FROM prices pri
            JOIN websites web ON pri.WebsiteID = web.WebsiteID
            JOIN (
                SELECT ProductID, WebsiteID, MAX(ScrapedDate) AS LatestScrapedDate
                FROM prices
                WHERE ProductID = :product_id
                GROUP BY ProductID, WebsiteID
            ) latest_prices 
            ON pri.ProductID = latest_prices.ProductID 
            AND pri.WebsiteID = latest_prices.WebsiteID 
            AND pri.ScrapedDate = latest_prices.LatestScrapedDate
            WHERE pri.ProductID = :product_id;",
            ["product_id" => $product_id]
        );
    }




}
