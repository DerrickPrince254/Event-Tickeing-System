# 🎟️ Tickify - Event Ticketing Platform

A modern, full-stack event ticketing system built with PHP, MySQL, and vanilla JavaScript. Tickify enables users to discover events, purchase tickets, and manage their bookings, while providing organizers with tools to create and manage events.

---

## 📋 Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Installation](#installation)
- [Configuration](#configuration)
- [Database Setup](#database-setup)
- [Usage](#usage)
- [API Endpoints](#api-endpoints)
- [M-Pesa Integration](#m-pesa-integration)
- [Troubleshooting](#troubleshooting)
- [Contributing](#contributing)

---

## ✨ Features

### User Features
- 🔐 **User Authentication**: Secure registration and login system
- 🎫 **Event Discovery**: Browse and search for events by category
- 💳 **Ticket Booking**: Purchase tickets with M-Pesa integration
- 📧 **Email Notifications**: Receive ticket confirmations via email
- 🔄 **Password Recovery**: Forgot password and reset functionality
- 📱 **QR Code Tickets**: Dynamic QR codes for ticket validation
- 👤 **User Dashboard**: View purchased tickets and booking history

### Organizer Features
- 📊 **Event Management**: Create, edit, and delete events
- 📈 **Analytics Dashboard**: Real-time event statistics
- 👥 **Attendee Management**: View and manage ticket holders
- 🎨 **Event Customization**: Upload images, set pricing, and manage details

### Technical Features
- 🎨 **Modern Dark Theme UI**: Sleek, responsive design with Tailwind CSS
- 🔒 **Secure Authentication**: Password hashing and session management
- 💰 **Payment Integration**: M-Pesa STK Push for seamless payments
- 📱 **Responsive Design**: Mobile-first approach
- ⚡ **Fast Performance**: Optimized database queries and caching

---

## 🛠️ Tech Stack

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Custom styles with Tailwind CSS
- **JavaScript (ES6+)** - Vanilla JS for interactivity
- **Tailwind CSS** - Utility-first CSS framework
- **Google Fonts (Inter)** - Modern typography

### Backend
- **PHP 7.4+** - Server-side logic
- **MySQL** - Relational database
- **PDO** - Database abstraction layer

### Third-Party Services
- **Safaricom Daraja API** - M-Pesa payment integration
- **Email Service** - Ticket delivery (configurable)

---

## 📁 Project Structure

```
ticko/
├── api/                          # Backend API endpoints
│   ├── organizer/               # Organizer-specific endpoints
│   │   ├── create_event.php
│   │   ├── delete_event.php
│   │   ├── events.php
│   │   └── update_event.php
│   ├── services/                # Shared services
│   │   └── email_service.php
│   ├── book_ticket.php          # Ticket booking logic
│   ├── config.php               # API configuration
│   ├── get_event.php            # Fetch single event
│   ├── mpesa_callback.php       # M-Pesa payment callback
│   ├── mpesa_stk_push.php       # Initiate M-Pesa payment
│   ├── mpesa_token.php          # M-Pesa authentication
│   ├── public_events.php        # Fetch all events
│   ├── resend_email.php         # Resend ticket email
│   └── tickets.php              # User tickets endpoint
├── logs/                         # Application logs
├── uploads/                      # Event images and assets
├── checkout.html                 # Ticket checkout page
├── client.html                   # Client dashboard
├── database.sql                  # Database schema and seed data
├── db_connect.php                # Database connection
├── events.html                   # Events listing page
├── forgot-password.html          # Password recovery page
├── forgot_password.php           # Password recovery backend
├── homepage.html                 # Landing page
├── index.html                    # Entry point
├── login.html                    # User login page
├── login.php                     # Login backend
├── main.js                       # Main JavaScript logic
├── organizer.html                # Organizer entry
├── organizer_dashboard.html      # Organizer dashboard
├── payment-success.html          # Payment confirmation page
├── register.php                  # Registration backend
├── registration.html             # User registration page
├── reset-password.html           # Password reset page
├── reset_password.php            # Password reset backend
├── setup_organizer.php           # Organizer setup
├── ticket-manager.js             # Ticket management logic
└── README.md                     # This file
```

---

## 🚀 Installation

### Prerequisites
- **XAMPP/WAMP/MAMP** or any local server with:
  - PHP 7.4 or higher
  - MySQL 5.7 or higher
  - Apache web server
- **Modern web browser** (Chrome, Firefox, Safari, Edge)
- **M-Pesa Developer Account** (for payment integration)

### Step-by-Step Setup

1. **Clone or Download the Project**
   ```bash
   # Place the project in your htdocs folder
   cd C:\xampp\htdocs
   # Or copy the ticko folder directly
   ```

2. **Start Your Local Server**
   - Open XAMPP Control Panel
   - Start **Apache** and **MySQL** services

3. **Create the Database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Click "New" to create a database
   - Import the `database.sql` file:
     - Select the database
     - Click "Import" tab
     - Choose `database.sql` file
     - Click "Go"

4. **Configure Database Connection**
   - Open [`db_connect.php`](file:///c:/Users/GRAND%20UNCLE/Desktop/new/htdocs/ticko/db_connect.php)
   - Update credentials if needed:
     ```php
     $host = 'localhost';
     $db   = 'tickify_db';
     $user = 'root';
     $pass = '';  // Your MySQL password
     ```

5. **Access the Application**
   - Open browser and navigate to: `http://localhost/ticko/`

---

## ⚙️ Configuration

### Database Configuration

Edit [`db_connect.php`](file:///c:/Users/GRAND%20UNCLE/Desktop/new/htdocs/ticko/db_connect.php):

```php
$host = 'localhost';      // Database host
$db   = 'tickify_db';     // Database name
$user = 'root';           // Database username
$pass = '';               // Database password
```

### M-Pesa Configuration

Edit [`api/config.php`](file:///c:/Users/GRAND%20UNCLE/Desktop/new/htdocs/ticko/api/config.php):

```php
define('MPESA_CONSUMER_KEY', 'your_consumer_key');
define('MPESA_CONSUMER_SECRET', 'your_consumer_secret');
define('MPESA_SHORTCODE', 'your_shortcode');
define('MPESA_PASSKEY', 'your_passkey');
define('MPESA_CALLBACK_URL', 'https://yourdomain.com/api/mpesa_callback.php');
```

> **Note**: Get your M-Pesa credentials from [Safaricom Daraja Portal](https://developer.safaricom.co.ke/)

---

## 💾 Database Setup

### Database Schema

The application uses three main tables:

#### **Users Table**
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### **Events Table**
```sql
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    date DATETIME NOT NULL,
    venue VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255),
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### **Tickets Table**
```sql
CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    ticket_code VARCHAR(50) NOT NULL UNIQUE,
    status ENUM('active', 'used', 'cancelled') DEFAULT 'active',
    seat_label VARCHAR(50),
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (event_id) REFERENCES events(id)
);
```

### Seed Data

The `database.sql` file includes sample events. You can add more events through the organizer dashboard or directly via SQL.

---

## 📖 Usage

### For Users

1. **Registration**
   - Navigate to [`registration.html`](file:///c:/Users/GRAND%20UNCLE/Desktop/new/htdocs/ticko/registration.html)
   - Fill in your details (name, email, phone, password)
   - Click "Create Account"

2. **Login**
   - Go to [`login.html`](file:///c:/Users/GRAND%20UNCLE/Desktop/new/htdocs/ticko/login.html)
   - Enter email and password
   - Click "Login"

3. **Browse Events**
   - View available events on [`events.html`](file:///c:/Users/GRAND%20UNCLE/Desktop/new/htdocs/ticko/events.html)
   - Filter by category or search

4. **Book Tickets**
   - Click on an event
   - Select quantity
   - Proceed to [`checkout.html`](file:///c:/Users/GRAND%20UNCLE/Desktop/new/htdocs/ticko/checkout.html)
   - Complete M-Pesa payment

5. **View Tickets**
   - Access your dashboard at [`client.html`](file:///c:/Users/GRAND%20UNCLE/Desktop/new/htdocs/ticko/client.html)
   - View QR codes and ticket details

### For Organizers

1. **Access Dashboard**
   - Navigate to [`organizer_dashboard.html`](file:///c:/Users/GRAND%20UNCLE/Desktop/new/htdocs/ticko/organizer_dashboard.html)

2. **Create Event**
   - Click "Create New Event"
   - Fill in event details
   - Upload event image
   - Set pricing and category

3. **Manage Events**
   - View all your events
   - Edit event details
   - Delete events
   - View attendee lists

4. **Analytics**
   - View ticket sales
   - Track revenue
   - Monitor event performance

---

## 🔌 API Endpoints

### Authentication

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/register.php` | POST | Register new user |
| `/login.php` | POST | User login |
| `/forgot_password.php` | POST | Request password reset |
| `/reset_password.php` | POST | Reset password with token |

### Events

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/public_events.php` | GET | Fetch all events |
| `/api/get_event.php?id={id}` | GET | Fetch single event |
| `/api/organizer/events.php` | GET | Fetch organizer's events |
| `/api/organizer/create_event.php` | POST | Create new event |
| `/api/organizer/update_event.php` | PUT | Update event |
| `/api/organizer/delete_event.php` | DELETE | Delete event |

### Tickets

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/book_ticket.php` | POST | Book a ticket |
| `/api/tickets.php` | GET | Fetch user tickets |
| `/api/resend_email.php` | POST | Resend ticket email |

### Payments

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/mpesa_stk_push.php` | POST | Initiate M-Pesa payment |
| `/api/mpesa_callback.php` | POST | M-Pesa payment callback |

---

## 💰 M-Pesa Integration

### Setup Steps

1. **Register on Daraja Portal**
   - Visit [Safaricom Daraja](https://developer.safaricom.co.ke/)
   - Create an account
   - Create a new app

2. **Get Credentials**
   - Consumer Key
   - Consumer Secret
   - Shortcode (Paybill/Till Number)
   - Passkey

3. **Configure Callback URL**
   - Set your callback URL in Daraja Portal
   - Update `MPESA_CALLBACK_URL` in [`api/config.php`](file:///c:/Users/GRAND%20UNCLE/Desktop/new/htdocs/ticko/api/config.php)

4. **Test Payment**
   - Use Safaricom test credentials for development
   - Test phone: `254708374149`
   - Test amount: Any amount

### Payment Flow

1. User initiates payment at checkout
2. Frontend calls [`api/mpesa_stk_push.php`](file:///c:/Users/GRAND%20UNCLE/Desktop/new/htdocs/ticko/api/mpesa_stk_push.php)
3. STK Push sent to user's phone
4. User enters M-Pesa PIN
5. Callback received at [`api/mpesa_callback.php`](file:///c:/Users/GRAND%20UNCLE/Desktop/new/htdocs/ticko/api/mpesa_callback.php)
6. Ticket generated and emailed

---

## 🐛 Troubleshooting

### Common Issues

#### Database Connection Error
```
Error: SQLSTATE[HY000] [1049] Unknown database 'tickify_db'
```
**Solution**: 
- Ensure database is created
- Import `database.sql` file
- Check credentials in `db_connect.php`

#### M-Pesa Payment Fails
```
Error: Invalid Access Token
```
**Solution**:
- Verify Consumer Key and Secret
- Check if credentials are for correct environment (sandbox/production)
- Ensure callback URL is publicly accessible

#### Session Not Working
```
User not logged in after successful login
```
**Solution**:
- Ensure `session_start()` is called
- Check browser cookies are enabled
- Verify session data is being set correctly

#### Images Not Displaying
```
Event images showing broken links
```
**Solution**:
- Check `uploads/` folder permissions (755)
- Verify image paths in database
- Ensure images are uploaded correctly

### Debug Mode

Enable error reporting in PHP files:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

Check M-Pesa logs:
```
/api/mpesa_debug.log
```

---

## 🔒 Security Considerations

- ✅ **Password Hashing**: Uses `password_hash()` with bcrypt
- ✅ **SQL Injection Prevention**: PDO prepared statements
- ✅ **XSS Protection**: Input sanitization
- ✅ **CSRF Protection**: Consider adding tokens for forms
- ✅ **Session Security**: Secure session configuration
- ⚠️ **HTTPS**: Use SSL/TLS in production
- ⚠️ **Environment Variables**: Store sensitive data in `.env` files

---

## 🚀 Deployment

### Production Checklist

- [ ] Update database credentials
- [ ] Set M-Pesa to production mode
- [ ] Enable HTTPS
- [ ] Configure email service
- [ ] Set up backup system
- [ ] Enable error logging (disable display_errors)
- [ ] Optimize database indexes
- [ ] Set up monitoring
- [ ] Configure firewall rules
- [ ] Test all payment flows

---

## 📝 License

This project is open-source and available for educational and commercial use.

---

## 👥 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📧 Support

For issues, questions, or suggestions:
- Create an issue in the repository
- Contact the development team

---

## 🎯 Roadmap

### Planned Features
- [ ] SMS notifications via Africa's Talking
- [ ] Advanced analytics dashboard
- [ ] Multi-currency support
- [ ] Event categories and tags
- [ ] Social media integration
- [ ] Mobile app (React Native)
- [ ] Ticket transfer functionality
- [ ] Refund management
- [ ] Event reviews and ratings
- [ ] Waitlist for sold-out events

---

## 📊 Version History

### v1.0.0 (Current)
- Initial release
- User authentication
- Event management
- Ticket booking
- M-Pesa integration
- Email notifications
- QR code generation

---

**Built with ❤️ for event organizers and attendees**
