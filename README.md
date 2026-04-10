# App Development Services Website

A professional web application for showcasing and managing web development services. Built with PHP, MySQL, and Bootstrap 5.

## Features

- **Homepage**: Hero section with featured services and testimonials
- **Services Page**: Complete list of all available services with descriptions and pricing
- **User Authentication**: Registration and login system with secure password hashing
- **User Dashboard**: View profile and order history
- **Order Management**: Place orders for services
- **Contact Form**: Send inquiries and messages
- **Responsive Design**: Works on desktop, tablet, and mobile devices
- **Professional Branding**: Blue (#0066cc) and green (#00cc66) color scheme

## Project Structure

```
/
├── database.sql          # Database schema and sample data
├── db.php                # Database connection file
├── header.php            # Navigation bar component
├── footer.php            # Footer component
├── index.php             # Homepage
├── services.php          # Services listing page
├── register.php          # User registration
├── login.php             # User login
├── logout.php            # User logout
├── dashboard.php         # User dashboard
├── edit_profile.php      # Edit user profile
├── contact.php           # Contact form page
├── order_process.php     # Process service orders
├── order_confirmation.php # Order confirmation page
└── README.md             # This file
```

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache, Nginx, etc.)

### Setup Steps

1. **Create Database**
   - Open your MySQL client (phpMyAdmin or command line)
   - Import the `database.sql` file to create the database and tables

2. **Configure Database Connection**
   - Edit `db.php` and update the database credentials if needed:
     - `$db_host`: Your database host (default: localhost)
     - `$db_user`: Your database username (default: root)
     - `$db_password`: Your database password (default: empty)
     - `$db_name`: Database name (default: app_dev_services)

3. **Upload Files**
   - Upload all PHP files to your web server's public directory

4. **Access the Website**
   - Open your browser and navigate to your website URL

## Usage

### For Customers
1. Visit the homepage to see featured services
2. Browse all services on the Services page
3. Register for an account
4. Login to place orders
5. View your order history in the dashboard
6. Use the Contact page to send inquiries

### For Administrators
- Access the database directly to:
  - Add new services
  - Update service prices and descriptions
  - View contact messages
  - Manage user accounts
  - Update order statuses

## Database Tables

### users
- `id`: User ID
- `name`: Full name
- `email`: Email address
- `password`: Hashed password
- `phone`: Phone number
- `company`: Company name
- `created_at`: Registration date

### services
- `id`: Service ID
- `name`: Service name
- `description`: Service description
- `price`: Service price
- `duration`: Project duration
- `features`: List of features

### orders
- `id`: Order ID
- `user_id`: Customer ID
- `service_id`: Service ID
- `status`: Order status (pending, in_progress, completed, cancelled)
- `order_date`: Order date
- `due_date`: Expected completion date
- `notes`: Additional notes

### contact_messages
- `id`: Message ID
- `name`: Sender name
- `email`: Sender email
- `subject`: Message subject
- `message`: Message content
- `sent_at`: Sent date

## Security Features

- Password hashing using PHP's `password_hash()` function
- Session-based authentication
- Input validation and sanitization
- SQL injection prevention through proper database queries
- CSRF protection through session management

## Customization

### Colors
Edit the CSS in `header.php` to change the color scheme:
- Primary Blue: `#0066cc`
- Secondary Green: `#00cc66`

### Services
Add new services by inserting records into the `services` table in your database.

### Contact Information
Update the contact details in `footer.php` and `contact.php`

## Troubleshooting

### Database Connection Error
- Check if MySQL is running
- Verify database credentials in `db.php`
- Ensure the database exists

### Login Issues
- Clear browser cookies and cache
- Check if the user email exists in the database
- Verify the password is correct

### Missing Pages
- Ensure all PHP files are uploaded to the server
- Check file permissions (should be readable)
- Verify the web server supports PHP

## Project Team

This project is a collaborative effort by IT Students Group, developed as part of the academic curriculum in Information Technology.

**Team Members:**
- Raghad Al-Arifi
- Mieaad Al-Hatami
- Banan Al-Hatami
- Arjuana Bajouda
- Afnan Al-Sulami

## License

This project is created for educational purposes as part of the IT Students Group curriculum.
