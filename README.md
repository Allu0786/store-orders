# store-orders
Store Billing

# Git Repository 

Create empty repository and clone it VS code "store-orders"


# Composer Store-orders

1.Using composer I created this project 

composer create-project laravel/laravel store-orders-temp

2.Once done ,copy the files and paste  in the empty reposioty which we cloned 

3.And commit the Initial generated files.

4.And In command prompt 

*****php artisan make:model Products -m

*****php artisan make:model Customers -m

*****php artisan make:model Orders -m

*****php artisan make:model OrdersItem -m

5.And run php artisan migrate and tables created based on my .env db name


# Seeder and Factories

***php artisan migrate:fresh

***php artisan db:seed

1.And Our scope to create order page so in customer,product created seeder and factory files

2.Once done and run php artisan db:seed to seed sample values

3.Welcome page change to Show page of Order Now and order history button.


# Creating a front end page of Order

1.Create a front end order page with the help of claude AI assitant 

2.And it stores value in orders tables while submit the order

3.And calling the low-stock using stop php page which we configured as 10 Quantity.

# Order Report by using Customer Email


1.Using Claude OrderReport was done by email filtering part and initail all datas will come 

2.Add Reset for refresh the things and back button goback Order page

3.Print button in last column to print the bill


# api calling 

****php artisan install:api

Method	        URL	                                        Purpose
GET   	         /	                                      Create order
GET	          /OrderReport	                              Order history
POST	      /api/orders	                              Place an order
GET	          /api/orders/history?email=	              Orders, all or by email
GET	          /api/products/low-stock?threshold=	      Low-stock products


Create Order inital  '/' ,/api/Orders

OrderReprt by using customer email we fetch all datas of order that respective customer ordered. '/api/orders/history?email='

shop.php create in config file and using thershold value (i given 10) less 10 quantity of any product is in low stock 


# Order Fake Mail and PHP Test

1.Fake Mail confirmation page created in jobs and using OrderService we add the confirmation in laravel log.

****php artisan make:job SendOrderConfirmation

***php artisan queue:work

2.PHP test using claude we get using Sqllite but i changed to Mysql and run the test case

php artisan make:test OrderStockTest
***php artisan  test

# ui

1.Adjust UI and initial page to open Create order and Order history Button and align the page

2.OrderReport add some alignments
