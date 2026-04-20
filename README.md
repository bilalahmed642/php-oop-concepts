# PHP Object-Oriented Programming (OOP) 🐘

A comprehensive collection of PHP OOP concepts with practical examples, covering everything from basic classes to advanced features like traits, interfaces, and namespaces.

---

## 📁 Project Structure

```
PHP_OOP/
├── oop.php                  # Introduction to OOP concepts
├── classAndobj.php          # Classes and Objects
├── constructor.php          # Constructors
├── destructor.php           # Destructors
├── AccessModifiers.php      # Access Modifiers (public, protected, private)
├── constants.php            # Class Constants
├── Abstract.php             # Abstract Classes
├── inheritance.php          # Inheritance
├── Interfaces.php           # Interfaces
├── Traits.php               # Traits
├── static_methods.php       # Static Methods
├── static_properties.php    # Static Properties
├── Iterables.php            # Iterables
├── exmple.php               # Practical Examples
└── namespace/
    ├── Namespace.php        # Namespace basics
    ├── SchoolA.php          # Namespace example - School A
    ├── SchoolB.php          # Namespace example - School B
    └── main.php             # Namespace usage entry point
```

---

## 📚 Topics Covered

| Topic | File | Description |
|-------|------|-------------|
| OOP Basics | `oop.php` | Introduction to object-oriented thinking in PHP |
| Classes & Objects | `classAndobj.php` | Defining classes, creating objects, properties and methods |
| Constructor | `constructor.php` | `__construct()` method for object initialization |
| Destructor | `destructor.php` | `__destruct()` method for cleanup on object destruction |
| Access Modifiers | `AccessModifiers.php` | `public`, `protected`, `private` visibility |
| Constants | `constants.php` | Defining and using class constants with `const` |
| Abstract Classes | `Abstract.php` | Abstract classes and methods, enforcing structure |
| Inheritance | `inheritance.php` | Extending classes, method overriding, `parent::` |
| Interfaces | `Interfaces.php` | Defining and implementing interfaces |
| Traits | `Traits.php` | Reusable code blocks with `trait` |
| Static Methods | `static_methods.php` | Calling methods without instantiation |
| Static Properties | `static_properties.php` | Shared properties across all instances |
| Iterables | `Iterables.php` | Using iterables and the `iterable` type hint |
| Namespaces | `namespace/` | Organizing code and avoiding name conflicts |

---

## 🚀 Getting Started

### Prerequisites

- PHP **7.4** or higher (PHP 8.x recommended)
- A local server (e.g., [XAMPP](https://www.apachefriends.org/), [WAMP](https://www.wampserver.com/), or PHP CLI)

### Running the Examples

**Using PHP CLI (recommended):**

```bash
# Clone the repository
git clone https://github.com/your-username/PHP_OOP.git
cd PHP_OOP

# Run any file directly
php oop.php
php classAndobj.php
php inheritance.php

# Run namespace example
php namespace/main.php
```

**Using a local server:**

Place the project folder inside your server's root directory (e.g., `htdocs` for XAMPP) and access via browser:

```
http://localhost/PHP_OOP/oop.php
```

---

## 🧠 Key Concepts Explained

### Classes & Objects
A class is a blueprint; an object is an instance of that blueprint.

```php
class Car {
    public string $brand;
    public function __construct(string $brand) {
        $this->brand = $brand;
    }
}
$myCar = new Car("Toyota");
```

### Inheritance
Child classes inherit properties and methods from parent classes.

```php
class ElectricCar extends Car {
    public int $range;
}
```

### Interfaces
Interfaces define a contract that implementing classes must follow.

```php
interface Drivable {
    public function drive(): void;
}
```

### Traits
Traits allow code reuse across classes without inheritance.

```php
trait Logger {
    public function log(string $msg): void {
        echo $msg;
    }
}
```

### Namespaces
Namespaces prevent naming conflicts between classes.

```php
namespace SchoolA;
class Student { ... }
```

---

## 🛠️ Requirements

- PHP >= 7.4
- No external dependencies or Composer packages required

---

## 📖 Learning Resources

- [PHP Official Docs – OOP](https://www.php.net/manual/en/language.oop5.php)
- [PHP The Right Way](https://phptherightway.com/)
- [W3Schools PHP OOP](https://www.w3schools.com/php/php_oop_what_is.php)

---

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!

1. Fork the project
2. Create your feature branch (`git checkout -b feature/new-topic`)
3. Commit your changes (`git commit -m 'Add new OOP topic'`)
4. Push to the branch (`git push origin feature/new-topic`)
5. Open a Pull Request

---

## 📝 License

This project is open source and available

---

> Made with ❤️ to learn and practice PHP OOP concepts.