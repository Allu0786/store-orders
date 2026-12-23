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

1.And Our scope to create order page so in customer,product created seeder and factory files

2.Once done and run php artisan db:seed to seed sample values

3.Welcome page change to Show page of Order Now and order history button.

# Creating a front end page of Order

