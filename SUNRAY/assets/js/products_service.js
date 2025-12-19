const ProductService = {
  getProducts: function () {
    $.ajax({
      url: "http://localhost/diplomski/backend/products/all",
      type: "GET",
      dataType: "json",
      success: function (response) {
        let filterHtml = "";
        let products = response.data; // Access the 'data' property from the response

        if (products.length !== 0) {
          filterHtml += `<select class="form-control" id="productSelect">
                          <option value="">Select a product</option>`; // Adding default option

          for (let i = 0; i < products.length; i++) {
            let product = products[i];
            // Optionally handle the case when 'Picture' is null
            let pictureUrl = product.Picture
              ? product.Picture
              : "path/to/default-image.png";

            // Create an option for each product
            filterHtml += `
              <option value="${product.ProductID}">${product.ProductName}</option>
            `;
          }

          filterHtml += `</select>`; // Closing the select tag
        }

        $.ajax({
          url: "http://localhost/diplomski/backend/websites/all",
          type: "GET",
          dataType: "json",
          success: function (response) {
            let websiteFilterHtml = "";
            let websites = response.data;

            if (websites.length !== 0) {
              for (let i = 0; i < websites.length; i++) {
                let website = websites[i];
                websiteFilterHtml += `
                        <div class="checkbox">
                          <label>
                            <input type="checkbox" class="website-checkbox" value="${website.WebsiteID}"> 
                            ${website.Name}
                          </label>
                        </div>
                      `;
              }
            }

            $(".websites").html(websiteFilterHtml); // Update the websites section
          },
          error: function (xhr, status, error) {
            console.error("Error fetching websites:", error);
          },
        });

        $(".products").html(filterHtml); // Add the generated HTML to the '.websites' div
      },
      error: function (xhr, status, error) {
        console.error("Error fetching data from file:", error);
      },
    });
  },

  filterProducts: function () {
    // Get selected product ID
    let selectedProductID = $("#productSelect").val();

    // Get selected website IDs
    let selectedWebsiteIDs = [];
    $(".website-checkbox:checked").each(function () {
      selectedWebsiteIDs.push($(this).val());
    });

    let data;
    let ending;

    if (!selectedProductID && selectedWebsiteIDs.length === 0) {
      ProductService.getAllProductsDetails();
    } else if (selectedProductID != "" && selectedWebsiteIDs.length === 0) {
      data = {
        product_id: selectedProductID,
      };
      ending = "filter_by_product_id";
    } else if (selectedProductID === "" && selectedWebsiteIDs.length !== 0) {
      data = {
        website_id: selectedWebsiteIDs,
      };
      ending = "filter_by_website_ids";
    } else {
      data = {
        product_id: selectedProductID,
        website_id: selectedWebsiteIDs,
      };
      ending = "filter_by_product_id_and_website_id";
    }

    if (ending) {
      $.ajax({
        url: "http://localhost/diplomski/backend/prices/" + ending,
        type: "POST",
        dataType: "json",
        data: data,
        success: function (response) {
          let products = response.data;
          let productHtml = ``;
          if (products.length !== 0) {
            for (let i = 0; i < products.length; i++) {
              let product = products[i];
              let pictureUrl = product.Picture
                ? product.Picture
                : "path/to/default-image.png";

              productHtml += `<a href="product.html" onclick="ProductService.saveIDs(${product.ProductID}, ${product.WebsiteID})">`;

              if (product.WebsiteID == 2) {
                productHtml += `<div class="item-panel panel panel-primary">`;
              } else if (product.WebsiteID == 1) {
                productHtml += `<div class="item-panel panel panel-danger">`;
              } else if (product.WebsiteID == 3) {
                productHtml += `<div class="item-panel panel panel-success">`;
              } else if (product.WebsiteID == 4) {
                productHtml += `<div class="item-panel panel panel-warning">`;
              } else if (product.WebsiteID == 5) {
                productHtml += `<div class="item-panel panel panel-info">`;
              } else {
                productHtml += `<div class="item-panel panel panel-default">`;
              }
              productHtml += `
              <div class="panel-heading">${product.ProductName}</div>
                <div class="panel-body">
                  <img
                                            src="${pictureUrl}"
                                            class="img-responsive"
                                            alt="${product.ProductName}"
                                        />
                </div>
                <div class="panel-footer">Cijena:  ${product.Price}</div>
                <div class="panel-footer">Website:  ${product.WebsiteName}</div>
              </div></a>
            `;
            }
          }
          $(".content-section").html(productHtml);
        },
      });
    }
  },

  getAllProductsDetails: function () {
    $.ajax({
      url: "http://localhost/diplomski/backend/prices/all_prices_from_products",
      type: "GET",
      dataType: "json",
      success: function (response) {
        console.log(response);
        let products = response.data; // Access the 'data' property from the response
        let productHtml = ``;
        if (products.length !== 0) {
          for (let i = 0; i < products.length; i++) {
            let product = products[i];

            // Optionally handle the case when 'Picture' is null
            let pictureUrl = product.Picture
              ? product.Picture
              : "path/to/default-image.png";

            productHtml += `<a href="product.html" onclick="ProductService.saveIDs(${product.ProductID}, ${product.WebsiteID})">`;

            // Create an option for each product
            if (product.WebsiteID == 2) {
              productHtml += `<div class="item-panel panel panel-primary">`;
            } else if (product.WebsiteID == 1) {
              productHtml += `<div class="item-panel panel panel-danger">`;
            } else if (product.WebsiteID == 3) {
              productHtml += `<div class="item-panel panel panel-success">`;
            } else if (product.WebsiteID == 4) {
              productHtml += `<div class="item-panel panel panel-warning">`;
            } else if (product.WebsiteID == 5) {
              productHtml += `<div class="item-panel panel panel-info">`;
            } else {
              productHtml += `<div class="item-panel panel panel-default">`;
            }
            productHtml += `
              <div class="panel-heading">${product.ProductName}</div>
                <div class="panel-body">
                  <img
                                            src="${pictureUrl}"
                                            class="img-responsive"
                                            alt="${product.ProductName}"
                                        />
                </div>
                <div class="panel-footer">Cijena:  ${product.Price}</div>
                <div class="panel-footer">Website:  ${product.WebsiteName}</div>
              </div></a>
            `;
          }
        }
        $(".content-section").html(productHtml);
      },
    });
  },

  saveIDs: function (productid, websiteid) {
    localStorage.clear("product_id", "website_id");
    localStorage.setItem("product_id", JSON.stringify(productid));
    localStorage.setItem("website_id", JSON.stringify(websiteid));
  },

  timeAgo: function (timestamp) {
    const now = new Date();
    const past = new Date(timestamp);
    const diffInSeconds = Math.floor((now - past) / 1000);

    const timeUnits = [
      { unit: "year", seconds: 31536000 },
      { unit: "month", seconds: 2592000 },
      { unit: "week", seconds: 604800 },
      { unit: "day", seconds: 86400 },
      { unit: "hour", seconds: 3600 },
      { unit: "minute", seconds: 60 },
      { unit: "second", seconds: 1 },
    ];

    for (let { unit, seconds } of timeUnits) {
      const interval = Math.floor(diffInSeconds / seconds);
      if (interval >= 1) {
        return `${interval} ${unit}${interval !== 1 ? "s" : ""} ago`;
      }
    }
    return "Just now";
  },

  GetProductsDetailsByProductID: function (productID, websiteID) {
    $.ajax({
      url:
        "http://localhost/diplomski/backend/prices/prices_for_comparison/" +
        productID,
      type: "GET",
      dataType: "json",
      success: function (response) {
        console.log("Cijene: ", response.data);
        const products = response.data;

        if (products.length === 0) return;

        let lowestPrice = Math.min(
          ...products.map((p) => parseFloat(p.PriceNumeric))
        );
        console.log("🔍 Lowest Price Found:", lowestPrice);

        let comparisonList = $("#price-comparison-list");
        comparisonList.empty();

        products.forEach((product) => {
          let currentPrice = parseFloat(product.PriceNumeric);
          let difference = currentPrice - lowestPrice;
          let percentageDifference = ((difference / lowestPrice) * 100).toFixed(
            2
          );

          let row = `<tr>
        <td><b>${product.Name}</b></td>
        <td>${currentPrice} KM</td>`;

          if (difference > 0) {
            row += `<td class="expensive"><span>+${difference.toFixed(
              2
            )} KM (${percentageDifference}%)</span></td>`;
          } else {
            row += `<td class="cheapest">✅ Cheapest</td>`;
          }

          row += `</tr>`;
          comparisonList.append(row);
        });
      },
      error: function (xhr, status, error) {
        console.error("Error fetching product details:", error);
      },
    });

    $.ajax({
      url: "http://localhost/diplomski/backend/prices/get_all_prices_by_product_id",
      type: "POST",
      dataType: "json",
      data: {
        product_id: productID,
        website_id: websiteID,
      },
      success: function (response) {
        console.log(response);
        const products = response.data;
        const otherWebsites = response.products;

        // Collect all unique dates for the x-axis
        let allDates = new Set();

        // Add dates from the main website
        products.forEach((product) => {
          const date = new Date(product.ScrapedDate)
            .toLocaleDateString("en-GB")
            .replace(/\//g, ".");
          allDates.add(date);
        });

        // Add dates from other websites
        otherWebsites.forEach((website) => {
          website.prices.forEach((priceData) => {
            const date = new Date(priceData.ScrapedDate)
              .toLocaleDateString("en-GB")
              .replace(/\//g, ".");
            allDates.add(date);
          });
        });

        // Convert allDates set to a sorted array for the x-axis
        const sortedDates = Array.from(allDates).sort((a, b) => {
          const [dayA, monthA, yearA] = a.split(".").map(Number);
          const [dayB, monthB, yearB] = b.split(".").map(Number);
          return (
            new Date(yearA, monthA - 1, dayA) -
            new Date(yearB, monthB - 1, dayB)
          );
        });

        // Prepare series data
        let seriesData = [];

        // Add the main product price trend (current website)
        const mainPrices = sortedDates.map((date) => {
          const product = products.find((p) => {
            const pDate = new Date(p.ScrapedDate)
              .toLocaleDateString("en-GB")
              .replace(/\//g, ".");
            return pDate === date;
          });
          return product ? parseFloat(product.PriceNumeric) : null; // Use null for missing dates
        });

        const currency = products[0]?.Currency || "N/A";
        seriesData.push({
          name: `Main Website (${products[0]?.Name || "N/A"})`,
          data: mainPrices,
          color: "#FF5733",
        });

        // Add the price trends for other websites
        otherWebsites.forEach((website) => {
          const websitePrices = sortedDates.map((date) => {
            const priceData = website.prices.find((p) => {
              const pDate = new Date(p.ScrapedDate)
                .toLocaleDateString("en-GB")
                .replace(/\//g, ".");
              return pDate === date;
            });
            return priceData ? parseFloat(priceData.PriceNumeric) : null; // Use null for missing dates
          });

          seriesData.push({
            name: `Website (${website.website_name})`,
            data: websitePrices,
          });
        });

        // Initialize the Highcharts chart
        Highcharts.chart("container", {
          title: {
            text: "Product Price Trends Across Websites",
            align: "left",
          },
          subtitle: {
            text: "Scraped prices over time in currency: " + currency,
            align: "left",
          },
          yAxis: {
            title: {
              text: "Price (" + currency + ")",
            },
          },
          xAxis: {
            categories: sortedDates, // Use all unique dates as x-axis categories
            title: {
              text: "Date",
            },
          },
          legend: {
            layout: "vertical",
            align: "right",
            verticalAlign: "middle",
          },
          plotOptions: {
            series: {
              label: {
                connectorAllowed: false,
              },
              pointStart: 0,
            },
          },
          series: seriesData,
          responsive: {
            rules: [
              {
                condition: {
                  maxWidth: 500,
                },
                chartOptions: {
                  legend: {
                    layout: "horizontal",
                    align: "center",
                    verticalAlign: "bottom",
                  },
                },
              },
            ],
          },
        });
      },
      error: function (xhr, status, error) {
        console.error("Error fetching product details:", error);
      },
    });

    $.ajax({
      url: "http://localhost/diplomski/backend/prices/product_from_website",
      type: "POST",
      dataType: "json",
      data: {
        // Include ProductID and WebsiteID in the request
        product_id: productID,
        website_id: websiteID,
      },
      success: function (response) {
        let product = response.data; // Access the 'data' property from the response
        console.log("Product details:", product);
        $(".product-section").empty();
        let productHtml = ``;
        let pictureUrl = product.Picture || "path/to/default-image.png";
        let panelClass = "panel-default";
        switch (websiteID) {
          case 2:
            panelClass = "panel-primary";
            break;
          case 1:
            panelClass = "panel-danger";
            break;
          case 3:
            panelClass = "panel-success";
            break;
          case 4:
            panelClass = "panel-warning";
            break;
          case 5:
            panelClass = "panel-info";
            break;
        }
        localStorage.setItem("Price", product.PriceNumeric);
        const date = ProductService.timeAgo(product.ScrapedDate);
        console.log("When was it: ", date);
        productHtml += `
                        <div class="col-sm-4">
                                <div class="item-panel panel ${panelClass}">
                                    <div class="panel-heading" title="${product.Name}">
                                        ${product.Name}
                                    </div>
                                    <div class="panel-body
                                    ">
                                        <img
                                            src="${pictureUrl}"
                                            class="img-responsive"
                                            alt="${product.Name}"
                                        />
                                    </div>
                                    <div class="panel-footer">Price: ${product.PriceNumeric} ${product.Currency}<br> Last update scan: ${date}</div>
                                    <div class="panel-footer">Website: ${product.WebsiteName}</div>
                                    <div class="panel-footer">Specification: ${product.Specification}</div>
                                    <div class="panel-footer">Link to Website: <a href="${product.ProductURL}" target="_blank" onclick="ProductService.record_product_click(${productID}, ${websiteID})">link</a></div>
                                    <div class="panel-footer"><!-- Add Notify Button -->
                        <button class="btn btn-primary notify-btn" data-product-id="${productID}" 
                                data-website-id="${websiteID}" 
                                data-product-price="${product.Price}">
                            Notify Me
                        </button></div>
                                </div>
                            
                        </div>`;
        $(".product-section").html(productHtml);
      },
      error: function (xhr, status, error) {
        console.error("Error fetching product details:", error);
      },
    });

    $.ajax({
      url: "http://localhost/diplomski/backend/prices/latest_prices_by_product_id",
      type: "POST",
      dataType: "json",
      data: { product_id: productID },
      success: function (response) {
        let products = response.data;
        let productHtml = ``;

        if (products.length !== 0) {
          let count = 0;
          products.forEach((product) => {
            if (count >= 3) return; // ✅ Limit to 3 products
            if (product.WebsiteID == websiteID) return; // ✅ Skip the current website

            let pictureUrl = product.Picture || "path/to/default-image.png";
            let panelClass = "panel-default";

            switch (product.WebsiteID) {
              case 2:
                panelClass = "panel-primary";
                break;
              case 1:
                panelClass = "panel-danger";
                break;
              case 3:
                panelClass = "panel-success";
                break;
              case 4:
                panelClass = "panel-warning";
                break;
              case 5:
                panelClass = "panel-info";
                break;
            }

            productHtml += `
          <div class="item-panel-2 panel ${panelClass}">
            <a href="product.html" onclick="ProductService.saveIDs(${product.ProductID}, ${product.WebsiteID})">
              <div class="panel-heading">${product.ProductName}</div>
              <div class="panel-body">
                <img src="${pictureUrl}" class="img-responsive" alt="${product.ProductName}" />
              </div>
              <div class="panel-footer">Cijena: ${product.Price}</div>
              <div class="panel-footer">Website: ${product.WebsiteName}</div>
            </a>
          </div>
        `;
            count++; // ✅ Ensure only 3 products are displayed
          });
        }
        $(".content-section").html(productHtml);
      },
      error: function (xhr, status, error) {
        console.error("Error fetching product details:", error);
      },
    });
  },

  HomePageDetails: function () {
    $.ajax({
      url: "http://localhost/diplomski/backend/prices/all_prices_from_products",
      type: "GET",
      dataType: "json",
      success: function (response) {
        console.log(response);
        let allProducts = response.data; // Get all products with latest prices

        let filteredProducts = ProductService.filterLowestPrice(allProducts);
        console.log(filteredProducts);

        let productHtml = ``;

        if (filteredProducts.length !== 0) {
          filteredProducts.forEach((product) => {
            let pictureUrl = product.Picture || "path/to/default-image.png";
            let panelClass = "panel-default";

            productHtml += `<div class="col-sm-4"><a href="product.html" onclick="ProductService.saveIDs(${product.ProductID}, ${product.WebsiteID})">`;

            switch (product.WebsiteID) {
              case 2:
                panelClass = "panel-primary";
                break;
              case 1:
                panelClass = "panel-danger";
                break;
              case 3:
                panelClass = "panel-success";
                break;
              case 4:
                panelClass = "panel-warning";
                break;
              case 5:
                panelClass = "panel-info";
                break;
            }

            productHtml += `
              <div class="item-panel panel ${panelClass}">
                  <div class="panel-heading" title="${product.ProductName}">
                      ${product.ProductName}
                  </div>
                  <div class="panel-body">
                      <img
                          src="${pictureUrl}"
                          class="img-responsive"
                          alt="${product.ProductName}"
                      />
                  </div>
                  <div class="panel-footer">Price: ${product.Price}</div>
                  <div class="panel-footer">Website: ${product.WebsiteName}</div>
              </div>
          </a></div>`;
          });
        }

        $(".content-section").html(productHtml);
      },
    });
  },

  filterLowestPrice: function (products) {
    const lowestPriceMap = {};
    const productLogs = {}; // To store logs for each product

    products.forEach((product) => {
      const productId = product.ProductID;
      const productName = product.ProductName;
      const website = product.WebsiteName;
      const price = parseFloat(product.PriceNumeric); // 🔥 Ensure numeric comparison

      // Initialize log storage if first time encountering product
      if (!productLogs[productId]) {
        productLogs[productId] = {
          name: productName,
          prices: [],
        };
      }

      // Store the price details for logging later
      productLogs[productId].prices.push({ website, price });

      // Compare as numbers to avoid string comparison issues
      if (
        !lowestPriceMap[productId] ||
        price < parseFloat(lowestPriceMap[productId].PriceNumeric) // 🔥 Convert for proper comparison
      ) {
        lowestPriceMap[productId] = product;
      }
    });

    // Now log all products with their competing prices and the lowest one
    console.log("🔍 Lowest Prices for Each Product:\n");
    Object.keys(productLogs).forEach((productId) => {
      const product = productLogs[productId];
      console.log(`📌 Product ${productId}: ${product.name}`);

      product.prices.forEach((entry) => {
        console.log(`   - ${entry.website}: ${entry.price} KM`);
      });

      const lowestProduct = lowestPriceMap[productId];
      console.log(
        `✅ Lowest: ${lowestProduct.WebsiteName} at ${parseFloat(
          lowestProduct.PriceNumeric
        )} KM\n`
      );
    });

    return Object.values(lowestPriceMap);
  },

  record_product_click: function ($product_id, $website_id) {
    $.ajax({
      url: "http://localhost/diplomski/backend/products/record_click",
      type: "POST",
      dataType: "json",
      data: {
        product_id: $product_id,
        website_id: $website_id,
      },
      beforeSend: function (xhr) {
        // Attach the IP address (get it dynamically if needed)
        xhr.setRequestHeader("X-User-IP", "127.0.0.1"); // Replace with a dynamic IP if needed
      },
      success: function (response) {
        console.log("Product click recorded successfully");
      },
      error: function (xhr, status, error) {
        console.error("Error recording product click:", error);
      },
    });
  },
};
