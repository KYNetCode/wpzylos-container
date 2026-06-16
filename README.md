# WPZylos Container

[![PHP Version](https://img.shields.io/badge/php-%5E8.0-blue)](https://php.net)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)
[![GitHub](https://img.shields.io/badge/GitHub-KYNetCode-181717?logo=github)](https://github.com/KYNetCode/wpzylos-container)

PSR-11 compatible dependency injection container with auto-wiring for WordPress plugins.

📖 **[Full Documentation](https://wpzylos.com)** | 🐛 **[Report Issues](https://github.com/KYNetCode/wpzylos-container/issues)**

---

## ✨ Features

- **PSR-11 Compatible** — Implements `ContainerInterface`
- **Auto-wiring** — Automatic constructor injection via reflection
- **Singletons** — Shared instances across resolves
- **Factories** — New instances per resolution
- **Aliases** — Map alternative names to services
- **Tagged Services** — Group related services
- **Circular Dependency Detection** — Prevents infinite loops
- **Definition API** — Fluent service configuration

---

## 📋 Requirements

| Requirement | Version |
| ----------- | ------- |
| PHP         | ^8.0    |

---

## 🚀 Installation

```bash
composer require KYNetCode/wpzylos-container
```

---

## 📖 Quick Start

```php
use WPZylos\Framework\Container\Container;

$container = new Container();

// Bind a singleton (shared instance)
$container->singleton(DatabaseConnection::class, fn() => new DatabaseConnection());

// Bind a factory (new instance each time)
$container->bind(Logger::class, fn() => new Logger());

// Auto-wiring (automatic dependency resolution)
$container->bind(UserService::class);

// Resolve
$db = $container->get(DatabaseConnection::class);
$logger = $container->get(Logger::class);
$userService = $container->get(UserService::class);
```

---

## 🏗️ Core Features

### Singleton Binding

```php
// Registered once, shared everywhere
$container->singleton(Config::class, fn() => new Config('config.php'));

$config1 = $container->get(Config::class);
$config2 = $container->get(Config::class);
// $config1 === $config2
```

### Factory Binding

```php
// New instance every time
$container->bind(Request::class, fn() => new Request());

$req1 = $container->get(Request::class);
$req2 = $container->get(Request::class);
// $req1 !== $req2
```

### Auto-wiring

```php
class UserService {
    public function __construct(
        private DatabaseConnection $db,
        private Logger $logger
    ) {}
}

// Container automatically resolves dependencies
$container->bind(UserService::class);
$userService = $container->get(UserService::class);
```

### Interface Binding

```php
$container->bind(CacheInterface::class, RedisCache::class);
$container->singleton(LoggerInterface::class, FileLogger::class);
```

### Tagged Services

```php
$container->tag([EmailNotifier::class, SlackNotifier::class], 'notifiers');

$notifiers = $container->tagged('notifiers');
foreach ($notifiers as $notifier) {
    $notifier->send($message);
}
```

### Aliases

```php
$container->singleton(Connection::class, fn() => new Connection());
$container->alias('db', Connection::class);

$db = $container->get('db'); // Same as get(Connection::class)
```

### Managing Services

```php
// Check if bound
$container->has(Logger::class); // true

// Remove a service
$container->forget(Logger::class);

// List all registered keys
$keys = $container->keys();
```

---

## 📦 Related Packages

| Package                                                                | Description              |
| ---------------------------------------------------------------------- | ------------------------ |
| [wpzylos-core](https://github.com/KYNetCode/wpzylos-core)         | Application foundation   |
| [wpzylos-config](https://github.com/KYNetCode/wpzylos-config)     | Configuration management |
| [wpzylos-scaffold](https://github.com/KYNetCode/wpzylos-scaffold) | Plugin template          |

---

## 📖 Documentation

For comprehensive documentation, tutorials, and API reference, visit **[wpzylos.com](https://wpzylos.com)**.

---

## ☕ Support the Project

- [GitHub Sponsors](https://github.com/sponsors/KYNetCode)
- [PayPal Donate](https://www.paypal.com/donate/?hosted_button_id=66U4L3HG4TLCC)

---

## 📄 License

MIT License. See [LICENSE](LICENSE) for details.

---

## 🤝 Contributing

Contributions are welcome! Please see [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines.

---

**Made with ❤️ by [KYNetCode](https://github.com/KYNetCode)**
