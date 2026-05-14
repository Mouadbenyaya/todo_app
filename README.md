# Todo App

A simple, modern PHP-based Todo application with user authentication. Manage your tasks efficiently with priorities, due dates, and completion tracking.

## Features

- User registration and login
- Create, update, delete todos
- Priority levels (low, medium, high)
- Due date scheduling
- Mark tasks as completed
- Responsive design

## Requirements

- PHP 8.0 or higher
- MySQL 5.7 or higher
- PDO extension enabled

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/yourusername/todo-app.git
   cd todo-app
   ```

2. Copy the configuration file:
   ```bash
   cp data.example.php data.php
   ```

3. Edit `data.php` with your database credentials:
   ```php
   <?php
   return [
       'host' => 'localhost',
       'username' => 'your_db_user',
       'password' => 'your_db_password',
       'database' => 'todo_app',
       'port' => 3306
   ];
   ```

4. Set up the database:
   - Create a MySQL database named `todo_app`
   - Run the setup script:
     ```bash
     php setup.php
     ```

5. Start your web server (e.g., Apache, Nginx) and point it to the project root.

6. Access the application at `http://localhost/todo-app/`

## Usage

- Register a new account or login with existing credentials
- Add new todos with title, description, priority, and due date
- View your todos in a clean, organized list
- Update or delete todos as needed
- Mark todos as completed

## Project Structure

```
todo-app/
├── controller/          # Controllers for handling logic
├── database/            # Database connection and query classes
├── middleware/          # Authentication middleware
├── views/               # HTML templates and CSS
│   ├── css/
│   └── js/
├── data.example.php     # Database configuration template
├── index.php            # Main entry point
├── setup.php            # Database setup script
└── README.md
```

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Acknowledgments

- Built with plain PHP and MySQL
- Modern CSS for responsive design
- Inspired by simple task management apps