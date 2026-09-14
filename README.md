# E-Commerce Website

A full-featured e-commerce web app that lets users browse products, add them to a cart, and complete purchases online.
Live Website: https://ecommerce-website-green-three.vercel.app/

## Features

- 🛍️ Browse products by category with search and filters
- 🛒 Add to cart and manage quantities
- 👤 User authentication (sign up, login, profile management)
- 📦 Order history and tracking
- ⭐ Product reviews and ratings
- 🔐 Admin dashboard for managing products, orders, and users

## Tech Stack

- **Frontend:** HTML, CSS
- **Backend:** PHP (or your server-side language)
- **Database:** MySQL
- **Authentication:** [e.g. session-based / JWT]

![Loading Screen](screenshots/glamour_gallery_loading_screen.png)
![Home](screenshots/glamour_gallery_home_hero.png)
![Featured Products](screenshots/glamour_gallery_featured_products.png)
![Perfumes](screenshots/glamour_gallery_perfumes.png)
![Shoes](screenshots/glamour_gallery_shoes.png)
![Inventory](screenshots/glamour_gallery_inventory.png)


## Installation

1. Clone the repository
   ```bash
   git clone https://github.com/your-username/ecommerce-website.git
   cd ecommerce-website
   ```

2. Set up the database
   - Create a MySQL database
   - Import the schema:
     ```bash
     mysql -u your_username -p your_database_name < database/schema.sql
     ```

3. Configure database connection
   - Update the credentials in `config/db.php` (or your config file) with your database name, username, and password

4. Run the app
   - Place the project folder in your local server directory (e.g. `htdocs` for XAMPP)
   - Start Apache and MySQL via XAMPP/WAMP
   - Open `http://localhost/ecommerce-website` in your browser

## Project Structure

```
ecommerce-website/
├── css/                   # Stylesheets
├── js/                    # Client-side scripts
├── images/                # Product images and other static assets
├── pages/                 # HTML pages (product listing, cart, checkout, etc.)
├── includes/              # Reusable backend components (header, footer, db connection)
├── database/
│   └── schema.sql         # MySQL database schema
├── config/                # Database and app configuration
└── README.md
```

## Usage

1. Sign up or log in to your account.
2. Browse products, filter by category, and search for specific items.
3. Add items to your cart and adjust quantities as needed.
4. Proceed to checkout and complete payment securely.
5. Track your order status from your profile/order history page.

## Future Improvements

- [ ] Wishlist / save for later feature
- [ ] Personalized product recommendations
- [ ] Multi-vendor support
- [ ] Discount codes and coupon system


