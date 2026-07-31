# CLICON E-commerce Website

## Project Description

CLICON is a modern responsive e-commerce website developed using the Laravel framework.

The website allows customers to browse products, view detailed product information, add products to their shopping cart, manage cart items, complete checkout, place orders, and contact the store.

The system also includes an administrator dashboard where administrators can manage products, customer orders, users, and customer messages.

The project demonstrates the practical use of Laravel MVC architecture, Blade templating, Eloquent ORM, database relationships, session management, authentication, CRUD operations, and responsive web design.

---

# Screenshots

## Home Page

![Home Page](public/images/screenshots/homepage1.png)

![Continued](public/images/screenshots/homepage2.png)

![Continued](public/images/screenshots/homepage3.png)


## Product Details Page

![Product Details](public/images/screenshots/productDetails.png)

## Shop Page

![Product Details](public/images/screenshots/shop.png)


## Shopping Cart

![Shopping Cart](public/images/screenshots/shoppingCart.png)


## Checkout Page

![Checkout](public/images/screenshots/checkout.png)


## Order Complete Page

![Order Complete](public/images/screenshots/orderComplete.png)


## Contact Page

![Contact](public/images/screenshots/contact.png)


## Blog Page

![Blog](public/images/screenshots/blog.png)


## Admin Dashboard

![Admin Dashboard](public/images/screenshots/AdminDashboard.png)


## Live Demo

Hosted Website:
https://my-ecommerce.infinityfree.me


# Objectives

The main objectives of this project are:

- Develop a complete e-commerce platform using Laravel.
- Create a responsive and user-friendly shopping experience.
- Implement product browsing and ordering functionality.
- Apply Laravel MVC architecture.
- Manage products and orders through an admin dashboard.
- Implement database relationships using Eloquent ORM.
- Demonstrate CRUD operations.



---

# Features

## Customer Features

### Product Browsing

- Responsive homepage displaying products.
- Product categories.
- Product listing page.
- Product details page.
- Product image gallery.
- Product information display including:
  - Name
  - Category
  - Price
  - Description
  - Reviews


### Shopping Cart

- Add products to cart.
- Increase product quantity.
- Decrease product quantity.
- Remove products from cart.
- Dynamic cart count.
- Cart total calculation.


### Checkout System

- Customer checkout form.
- Customer information collection.
- Order summary.
- Order placement.
- Order confirmation page.
- Order details display.


### User Account

- User registration.
- User login.
- User logout.
- Account management.
- Update personal information.
- Change password.
- View order history.


### Additional Features

- Contact form.
- Blog section.
- Wishlist functionality.
- Newsletter Subscriber
- Responsive design for mobile, tablet, and desktop devices.


---

# Administrator Features

## Dashboard

- Admin authentication.
- Dashboard overview.
- View website statistics.


## Product Management

- View all products.
- Add new products.
- Edit existing products.
- Delete products.
- Manage product images.


## Order Management

- View customer orders.
- View order details.
- View ordered products.
- Update order status.
- Delete orders.


## Contact Management

- View customer messages.
- Delete contact messages.


---

# Technologies Used

- Laravel 12 (PHP Framework)
- PHP 8.2
- MySQL Database
- HTML5
- CSS3
- Tailwind CSS
- JavaScript
- Alpine.js
- Blade Template Engine
- Eloquent ORM
- XAMPP



---

# System Architecture

The website follows Laravel's Model-View-Controller (MVC) architecture.


## Models

Models handle database operations and relationships.

Main models include:

- User
- Product
- Category
- Brand
- Order
- Order Item
- Blog
- Contact Message


## Views

Views are responsible for displaying the website interface using Blade templates.

Main pages include:

- Homepage
- Shop page
- Product details
- Cart page
- Checkout page
- Order completion page
- Account page
- Blog pages
- Contact Us page
- Admin dashboard pages


## Controllers

Controllers process application logic and handle requests.

Examples:

- Frontend Controller
- Account Controller
- Product Controller
- Order Controller
- Contact Message Controller
- Blog Controller
- Dashboard Controller
- Newsletter Controller
- User Controller


## Routes

Laravel routes define the application URLs and connect requests with controllers or functions.

Examples:

- Product routes
- Cart routes
- Authentication routes
- Order routes
- Admin routes

## Future Improvements

Possible improvements include:

- Online payment gateway integration.
- Product reviews and ratings.
- Advanced wishlist system.
- Email order notifications.
- Product stock management.
- Sales analytics.
- Customer order tracking.
- Discount and coupon system.


---

# Installation Guide

## Prerequisites

Required software:

- PHP 8.x
- Composer
- MySQL
- Laravel Framework
- XAMPP
- Visual Studio Code


---

## Installation Steps


### 1. Clone the Project

Download or clone the project repository.

```bash
git clone repository-url