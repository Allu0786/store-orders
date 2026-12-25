***store-orders

Store billing application built with Laravel and MySQL.

Features
1.Create an order by selecting a customer and one or more products
2.Customer email, price and available quantity are filled in automatically
3.Subtotal, tax and grand total are calculated on screen
4.Shows the balance to return, or the amount still short, based on the amount paid
5.Generate and print a bill
6.Order history with a customer email filter
7.Low-stock panel for products with a quantity below 10
8.Order confirmation job (simulated email written to the Laravel log)
9.Project Creation
10.Create an empty repository named store-orders and clone it in VS Code.
11.Create the Laravel project using Composer:

bash or I use command prompt

1.composer create-project laravel/laravel store-orders-temp
2.Copy the generated files into the cloned repository.
3.Commit the initial files.
4.Create the models and migrations:

bash / command prompt
1.php artisan make:model Products -m
2.php artisan make:model Customers -m
3.php artisan make:model Orders -m
4.php artisan make:model OrdersItem -m
5.Set the database details in the .env file, then create the tables:

bash / commnd prompt

1.php artisan migrate
2.Running the Project

After cloning the repository:

bash / commnd prompt
1.composer install
2.copy .env.example .env
3.php artisan key:generate

Set your MySQL database details in .env, then run:

bash / commnd prompt
1.php artisan migrate:fresh
2.php artisan db:seed
3.php artisan serve

Open http://127.0.0.1:8000 in the browser.

Note: migrate:fresh drops all tables and deletes existing data.

# Seeders and Factories

Seeders and factories were created for customers and products to provide sample data for the order page.

bash / commnd prompt
1.php artisan db:seed
2,Front End

# The front end was created with the help of the Claude AI assistant.

The welcome page has Order Now and Order History buttons.
Create Order page: submitting with Generate Bill saves the order and opens the print dialog.
Order History page: shows all orders by default and can be filtered by customer email.
Search applies the filter.
Reset clears the filter.
Back returns to the Create Order page.
Print (last column) prints the bill for that order.
Low Stock

# The threshold is set to 10 in config/shop.php. Any product with a quantity below 10 is listed in the Low Stock panel.

# API Routes

# API support was installed with:

bash / commnd prompt
1.php artisan install:api
Method	URL        	                            Purpose
GET	    /	                                Welcome page
GET	    /order	                            Create Order page
GET	    /orderReport	                    Order History page
POST	/api/orders	                        Place an order
GET	    /api/orders/history?email=	        All orders, or orders for one email
GET	    /api/products/low-stock?threshold=	Low-stock products
Order Confirmation (Simulated Email)

# A job sends a simulated order confirmation, which is written to storage/logs/laravel.log.

# The job was created with:

bash / commnd prompt

1.php artisan make:job SendOrderConfirmation

To process queued jobs, run this in a separate terminal:

bash / commnd prompt
php artisan queue:work
Testing

The test was generated with Claude's help. It originally used SQLite, and I changed it to MySQL.

The test file was created with:

bash / commnd prompt
php artisan make:test OrderStockTest

Run the tests with:

bash / commnd prompt
php artisan test

Note: Use a separate MySQL database for testing, because tests can erase existing data.

# UI Improvements
Added Create Order and Order History buttons to the opening page and aligned the layout.
Improved the alignment of the Order History page.