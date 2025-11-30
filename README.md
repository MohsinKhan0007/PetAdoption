# Paws & Hearts - Pet Adoption Platform

A comprehensive web platform for pet adoption, featuring user management, pet listings, adoption requests, and admin controls.

## Features

- 🐾 User-friendly pet browsing and search
- 🔐 Secure user authentication (login/register)
- 👤 Admin dashboard for pet management
- 📝 Adoption request system
- 🎯 Pet matching quiz
- 💰 Donation system
- 🌙 Dark mode support
- 📱 Responsive design

## File Structure

### Core Files
- `index.html` - Main landing page
- `pets.html` - Browse all pets
- `quiz.html` - Pet matching quiz
- `config.php` - Database configuration

### Authentication
- `login.php` - User login
- `register.php` - User registration
- `admin-login.php` - Admin login
- `logout.php` - Logout handler
- `create_admin.php` - Initial admin setup

### Pet Management
- `admin.php` - Admin dashboard
- `edit-pet.php` - Edit pet details
- `pet-details.php` - Pet information page
- `get_pets.php` - Pet data API

### Adoption System
- `process_adoption.php` - Adoption form handler
- `adoption-success.php` - Adoption success page
- `adoption-requests.php` - Admin adoption requests view

### Database
- `database.sql` - Database schema
- `update_db.php` - Database updates

### Donation System
- `donate.php` - Donation processing
- `success.html` - Success page

### Directories
- `uploads/` - Pet images
- `img/` - Static images

## Setup Instructions

1. **Database Setup**
   ```bash
   # Import database schema
   mysql -u your_username -p your_database < database.sql
   
   # Run database updates
   php update_db.php
   
   # Create admin account
   php create_admin.php
   ```

2. **Configuration**
   - Update `config.php` with your database credentials
   - Ensure `uploads/` directory has write permissions

3. **Server Requirements**
   - PHP 7.4 or higher
   - MySQL 5.7 or higher
   - Apache/Nginx web server
   - mod_rewrite enabled (for clean URLs)

4. **Dependencies**
   - Tailwind CSS
   - Font Awesome
   - Google Fonts (Inter)

## Security Features

- Password hashing
- Prepared statements for SQL queries
- Session management
- Input validation
- File upload restrictions
- Admin access control

## Contributing

1. Fork the repository
2. Create your feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Contact

For any queries or support, please contact:
- Email: yugshrimali82@gmail.com
- Phone: 7976650215 