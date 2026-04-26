# Laravel Ecommerce Project

A simple ecommerce application built with Laravel 12, featuring product management, shopping cart, and order processing.

## Features

- **Product Management**: Browse, create, and manage products with name, description, price, and stock
- **Shopping Cart**: Add products to cart, view cart items, and manage quantities
- **Order Management**: Place orders from cart items, view order history, and order details
- **User Authentication**: Built with Laravel's authentication system
- **Role-based Authorization**: Policies for cart and order access control
- **Responsive UI**: Clean and simple Blade templates with inline CSS

## Project Structure

```
├── app/
│   ├── Http/Controllers/
│   │   ├── ProductController.php    # Handle product operations
│   │   ├── CartController.php       # Handle cart management
│   │   └── OrderController.php      # Handle order processing
│   ├── Models/
│   │   ├── Product.php             # Product model
│   │   ├── Cart.php                # Cart model
│   │   ├── Order.php               # Order model
│   │   ├── OrderItem.php           # Order items model
│   │   └── User.php                # User model
│   └── Policies/
│       ├── CartPolicy.php          # Authorization for cart items
│       └── OrderPolicy.php         # Authorization for orders
├── database/
│   ├── migrations/                 # Database schemas
│   ├── factories/
│   │   └── ProductFactory.php      # Factory for seeding products
│   └── seeders/
│       └── DatabaseSeeder.php      # Database seeding
├── resources/views/
│   ├── layouts/app.blade.php       # Main layout
│   ├── products/
│   │   ├── index.blade.php         # Product listing
│   │   ├── show.blade.php          # Product detail
│   │   └── create.blade.php        # Create new product
│   ├── cart/
│   │   └── index.blade.php         # Cart view
│   └── orders/
│       ├── index.blade.php         # Order history
│       ├── show.blade.php          # Order details
│       └── checkout.blade.php      # Checkout page
└── routes/
    └── web.php                     # Web routes
```

## Database Schema

### Products Table
- id
- name
- description (nullable)
- price (decimal)
- stock (integer)
- timestamps

### Users Table
- id
- name
- email (unique)
- password
- email_verified_at (nullable)
- remember_token (nullable)
- timestamps

### Orders Table
- id
- user_id (foreign key)
- total (decimal)
- status (default: 'pending')
- timestamps

### Order Items Table
- id
- order_id (foreign key)
- product_id (foreign key)
- quantity (integer)
- price (decimal)
- timestamps

### Carts Table
- id
- user_id (foreign key)
- product_id (foreign key)
- quantity (integer)
- timestamps

## Setup Instructions

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & npm

### Installation

1. **Clone/Navigate to project**
```bash
cd c:\Users\ahmed\Herd\ecommerce
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Install Node dependencies**
```bash
npm install
```

4. **Copy environment file**
```bash
copy .env.example .env
```

5. **Generate application key**
```bash
php artisan key:generate
```

6. **Run migrations and seed database**
```bash
php artisan migrate:refresh --seed
```

This will:
- Create all necessary database tables
- Create a test user (email: test@example.com, password: password)
- Generate 20 sample products

7. **Build frontend assets**
```bash
npm run build
```

## Running the Application

### Start the development server
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

### Test User Credentials
- **Email**: test@example.com
- **Password**: password

## Usage

### As a Customer

1. **Browse Products**
   - Visit home page or /products
   - View product details by clicking "View"

2. **Shopping Cart**
   - Login to your account
   - Click "Add to Cart" on any product
   - Adjust quantity as needed
   - Go to cart to review items

3. **Place Order**
   - Click "Proceed to Checkout" from cart
   - Review order summary
   - Click "Place Order" to complete purchase

4. **View Orders**
   - Click "Orders" in navigation
   - Click "View" to see order details

### As an Admin

1. **Create Products**
   - Click "Add Product" on products page
   - Fill in product details (name, description, price, stock)
   - Submit form

## API Routes

### Products
- `GET /products` - List all products
- `GET /products/{id}` - View product details
- `GET /products/create` - Create product form
- `POST /products` - Store new product

### Cart (Authenticated)
- `GET /cart` - View shopping cart
- `POST /cart/{product}` - Add product to cart
- `DELETE /cart/{cartItem}` - Remove item from cart

### Orders (Authenticated)
- `GET /orders` - View order history
- `GET /orders/{id}` - View order details
- `GET /checkout` - Checkout page
- `POST /orders` - Create order from cart

## Key Features Explained

### Authorization
- Users can only delete their own cart items
- Users can only view their own orders
- Policies defined in `app/Policies/`

### Mass Assignment
- Models use `$fillable` property for secure mass assignment
- All user inputs validated through controllers

### Relationships
- Products have many order items and cart items
- Orders belong to users and have many items
- Cart items belong to users and products
- Users have many orders and cart items

## Testing

### Test the application manually:

1. **Register new user** or use test account
2. **Add multiple products to cart**
3. **Proceed through checkout**
4. **View completed order**
5. **Try accessing another user's order** (should fail)

## Security Considerations

- ✅ Authentication required for sensitive operations
- ✅ Authorization checks via policies
- ✅ CSRF protection enabled
- ✅ Mass assignment protection with fillable properties
- ✅ Input validation on all forms
- ✅ SQL injection protection via query builder

## Extending the Application

### Add Product Image
1. Create migration: `php artisan make:migration add_image_to_products --table=products`
2. Add `$table->string('image')->nullable();`
3. Update ProductController and views

### Add Payment Processing
1. Integrate payment gateway (Stripe, PayPal)
2. Update OrderController::store()
3. Change status to 'completed' after successful payment

### Add Email Notifications
1. Create mailable: `php artisan make:mail OrderConfirmation`
2. Send email after order creation
3. Configure SMTP in .env

### Add Order Tracking
1. Create ShippingController
2. Add status field values: pending → processing → shipped → delivered
3. Create tracking view

## Troubleshooting

### Database connection error
- Check `.env` file has correct database configuration
- Ensure SQLite file exists or MySQL is running

### Assets not loading
- Run `npm run build`
- Check public/build/manifest.json exists

### Authentication not working
- Run migrations: `php artisan migrate`
- Clear cache: `php artisan cache:clear`

## License

This project is open source and available under the MIT License.
