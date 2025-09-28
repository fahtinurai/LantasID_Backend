# 🎓 Learning Management System (LMS)

A comprehensive Learning Management System built with **Laravel 12** and **Laravel Sanctum** for API authentication.

## 📋 Features

### 🔐 Authentication & Authorization
- User registration and login
- JWT token-based authentication using Laravel Sanctum
- Role-based access control (Student, Admin)

### 🎯 Training Management
- **Trainings**: Create and manage training courses
- **Training Contents**: Video, text, and quiz content types  
- **Quizzes**: Separate quiz system with multiple questions per content
- **Levels**: Beginner, Intermediate, Advanced difficulty levels

### 📍 Location Management
- Multi-location support for training centers
- Location-based training filtering

### 👥 User Management
- Student enrollment system
- Progress tracking
- Certificate generation
- Mentor profiles and consultations

### 📊 Additional Features
- Success stories management
- Feedback system
- Progress tracking
- Certificate generation

## 🗄️ Database Schema

### Core Tables
- `users` - User accounts with roles
- `locations` - Training locations
- `trainings` - Training courses
- `training_contents` - Course content (video, text, quiz)
- `quizzes` - Quiz questions and answers
- `enrollments` - User course enrollments
- `progress` - Learning progress tracking
- `certificates` - Generated certificates
- `mentors` - Mentor profiles
- `consultations` - Mentor consultations
- `success_stories` - Student success stories
- `feedback` - Course feedback

## 🚀 Installation

### Prerequisites
- PHP 8.1+
- Composer
- MySQL/MariaDB
- Node.js & NPM

### Setup Steps

1. **Clone the repository**
```bash
git clone https://github.com/YOUR_USERNAME/lms.git
cd lms
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Install Node.js dependencies**
```bash
npm install
```

4. **Environment setup**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Database configuration**
Edit `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lms
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

6. **Run migrations**
```bash
php artisan migrate
```

7. **Seed database (optional)**
```bash
php artisan db:seed
```

8. **Start development server**
```bash
php artisan serve
```

The application will be available at `http://127.0.0.1:8000`

## 📚 API Documentation

### Authentication

#### Register
```http
POST /api/register
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com", 
    "password": "password123",
    "location_id": 1
}
```

#### Login
```http
POST /api/login
Content-Type: application/json

{
    "email": "john@example.com",
    "password": "password123"
}
```

### Training Management

#### Create Training (Simple)
```http
POST /api/trainings
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "location_id": 1,
    "title": "Advanced Laravel Development",
    "description": "Master Laravel framework with advanced concepts",
    "duration": 320,
    "level": "advanced"
}
```

#### Create Training with Full Content
```http
POST /api/trainings
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "location_id": 1,
    "title": "Advanced Laravel Development", 
    "description": "Master Laravel framework",
    "duration": 320,
    "level": "advanced",
    "contents": [
        {
            "type": "video",
            "title": "Introduction to Laravel",
            "content": "Welcome to the course",
            "video_url": "https://youtube.com/watch?v=example",
            "quizzes": [
                {
                    "question": "What is Laravel?",
                    "options": ["PHP Framework", "JavaScript Library", "Database", "Web Server"],
                    "correct_answer": "PHP Framework",
                    "explanation": "Laravel is a PHP framework for web development",
                    "points": 10
                }
            ]
        }
    ]
}
```

### Separate Content Management

#### Create Training Content
```http
POST /api/training-contents
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "training_id": 1,
    "type": "video",
    "title": "Introduction to Laravel",
    "content": "Course introduction content",
    "video_url": "https://youtube.com/watch?v=example"
}
```

#### Create Single Quiz
```http
POST /api/quizzes  
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "training_content_id": 1,
    "question": "What is Laravel primarily used for?",
    "options": ["Web development", "Mobile apps", "Desktop apps", "Games"],
    "correct_answer": "Web development",
    "explanation": "Laravel is a PHP framework for web development",
    "points": 15
}
```

#### Create Multiple Quizzes
```http
POST /api/quizzes/multiple
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "training_content_id": 1,
    "quizzes": [
        {
            "question": "What is Laravel?",
            "options": ["PHP Framework", "JS Library", "Database", "Server"],
            "correct_answer": "PHP Framework",
            "points": 10
        },
        {
            "question": "Laravel uses which pattern?",
            "options": ["MVC", "MVP", "MVVM", "Component"],
            "correct_answer": "MVC", 
            "points": 15
        }
    ]
}
```

### Read Operations

#### Get All Resources
```http
GET /api/trainings                              # All trainings
GET /api/training-contents                      # All training contents  
GET /api/training-contents?training_id=1        # Contents for specific training
GET /api/quizzes                               # All quizzes
GET /api/quizzes?training_content_id=1         # Quizzes for specific content
```

#### Get Single Resource
```http
GET /api/trainings/{id}           # Training with contents and quizzes
GET /api/training-contents/{id}   # Content with quizzes
GET /api/quizzes/{id}             # Single quiz
```

## 🏗️ Project Structure

```
app/
├── Http/Controllers/Api/
│   ├── AuthController.php          # Authentication
│   ├── TrainingController.php      # Training management
│   ├── TrainingContentController.php # Content management
│   ├── QuizController.php          # Quiz management
│   ├── EnrollmentController.php    # Enrollment management
│   └── ...
├── Models/
│   ├── User.php                   # User model with Sanctum
│   ├── Training.php               # Training courses
│   ├── TrainingContent.php        # Course content
│   ├── Quiz.php                   # Quiz questions
│   └── ...
database/
├── migrations/                    # Database migrations
└── seeders/                      # Database seeders
routes/
└── api.php                       # API routes
```

## 🔄 API Workflow Options

### Option 1: Step by Step
1. Create Training → get `training_id`
2. Create Training Content → get `training_content_id`
3. Create Quizzes for that content

### Option 2: Batch Creation
1. Create Training
2. Create multiple Training Contents
3. Create multiple Quizzes per content

### Option 3: All-in-One (Still Available)
Use the main trainings endpoint with full nested JSON

## 🛠️ Technology Stack

- **Backend**: Laravel 12, PHP 8.1+
- **Database**: MySQL/MariaDB
- **Authentication**: Laravel Sanctum
- **API**: RESTful API
- **Frontend Assets**: Vite
- **Testing**: PHPUnit

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is open-sourced software licensed under the [MIT license](LICENSE).

## 👨‍💻 Author

**Joki SEA Team**
- Email: your-email@example.com
- GitHub: [@your-username](https://github.com/your-username)

## 🙏 Acknowledgments

- Laravel Team for the amazing framework
- Laravel Sanctum for API authentication
- All contributors to this project

---

⭐ **Star this repository if you find it helpful!**

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
