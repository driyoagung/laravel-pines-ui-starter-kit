<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
  </a>
</p>

<h1 align="center">Laravel PinesUI Starter Kit</h1>

<p align="center">
  <a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel PinesUI Starter Kit

Laravel PinesUI Starter Kit is a collection of dynamic Blade components inspired by [Pines UI](https://devdojo.com/pines), specifically packaged for the Laravel framework. These components are built with a more dynamic approach using props and slots, making development more efficient and maintainable.

Unlike the original Pines UI which uses static hardcoded data, this starter kit transforms all components into reusable, prop-driven Laravel Blade components with proper PHP backing classes where needed. This allows for better integration with Laravel's ecosystem, type safety, and easier customization.

### Why This Starter Kit?

-   **Production Ready** - Components are tested and optimized for real-world applications
-   **Laravel Native** - Built specifically for Laravel, following best practices
-   **Dynamic & Flexible** - All components accept props and can be easily customized
-   **Type Safe** - Component classes with proper type hinting for better IDE support
-   **Developer Friendly** - Clear documentation and consistent API across all components

## Features

-   ✨ **40+ Dynamic UI Components** - Buttons, forms, modals, dropdowns, cards, and more
-   🎨 **PinesUI Design Language** - Modern, clean, and beautiful design inspired by Pines UI
-   🔒 **Type Safe Components** - PHP component classes with type hinting and validation
-   🌓 **Dark Mode Support** - Built-in dark mode support using Alpine.js
-   📱 **Fully Responsive** - Mobile-first design approach for all components
-   ⚡ **Alpine.js Integration** - Smooth interactions and animations
-   🎯 **Highly Customizable** - Easy to modify and extend components
-   📦 **Zero Dependencies** - Only requires Laravel, Tailwind CSS, and Alpine.js
-   🧩 **Livewire Compatible** - Works seamlessly with Laravel Livewire
-   📚 **Comprehensive Documentation** - Detailed usage examples for each component

## Tech Stack

-   **Laravel** 10.x or 11.x
-   **Tailwind CSS** 3.x
-   **Alpine.js** 3.x
-   **Blade Components** with PHP backing classes

## Installation

### Prerequisites

Before you begin, ensure you have the following installed:

-   PHP 8.1 or higher
-   Composer
-   Node.js 16.x or higher
-   NPM or Yarn
-   Laravel 10.x or 11.x

### Step 1: Clone or Use This Repository

**Option A: Clone the repository**

```bash
git clone https://github.com/driyoagung/laravel-pines-ui-starter-kit.git
cd laravel-pinesui-starter
```

**Option B: Use as a new Laravel project**

```bash
composer create-project laravel/laravel your-project-name
cd your-project-name
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Environment Setup

Copy the `.env.example` file and configure your environment:

```bash
cp .env.example .env
php artisan key:generate
```

Configure your database in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Step 4: Install Tailwind CSS & Alpine.js

Install Node dependencies:

```bash
npm install
```

If you're starting fresh, install Tailwind CSS:

```bash
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p
```

Update your `tailwind.config.js`:

```javascript
/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./app/View/Components/**/*.php",
    ],
    darkMode: "class",
    theme: {
        extend: {},
    },
    plugins: [],
};
```

### Step 5: Setup Alpine.js

Add Alpine.js to your `resources/js/app.js`:

```javascript
import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();
```

Install Alpine.js if not already installed:

```bash
npm install alpinejs
```

### Step 6: Compile Assets

```bash
npm run dev
```

For production:

```bash
npm run build
```

### Step 7: Run Database Migrations

```bash
php artisan migrate
```

### Step 8: Start the Development Server

```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Quick Start

### Basic Usage Example

After installation, you can start using components immediately:

```blade
{{-- Button Component --}}
<x-button variant="primary" size="md">
    Click Me
</x-button>

{{-- Card Component --}}
<x-card title="Welcome">
    This is a dynamic card component with PinesUI styling.
</x-card>

{{-- Modal Component --}}
<x-modal name="example-modal" title="Example Modal">
    <p>This is a modal content.</p>
</x-modal>

{{-- Input Component --}}
<x-forms.input
    name="email"
    label="Email Address"
    type="email"
    placeholder="Enter your email"
    required
/>
```

### Available Components

#### UI Components

-   `<x-button>` - Buttons with multiple variants
-   `<x-card>` - Card containers
-   `<x-badge>` - Status badges
-   `<x-alert>` - Alert messages
-   `<x-tooltip>` - Tooltips
-   `<x-modal>` - Modal dialogs
-   `<x-dropdown>` - Dropdown menus
-   `<x-tabs>` - Tab navigation

#### Form Components

-   `<x-forms.input>` - Text inputs
-   `<x-forms.textarea>` - Text areas
-   `<x-forms.select>` - Select dropdowns
-   `<x-forms.checkbox>` - Checkboxes
-   `<x-forms.radio>` - Radio buttons
-   `<x-forms.toggle>` - Toggle switches

#### Layout Components

-   `<x-layouts.app>` - Main app layout
-   `<x-layouts.guest>` - Guest layout
-   `<x-sidebar>` - Sidebar navigation
-   `<x-navbar>` - Navigation bar

## Component Documentation

### Button Component

```blade
<x-button
    variant="primary|secondary|danger|success|warning"
    size="sm|md|lg"
    type="button|submit|reset"
    :disabled="false"
>
    Button Text
</x-button>
```

**Props:**

-   `variant` - Button style variant (default: 'primary')
-   `size` - Button size (default: 'md')
-   `type` - Button type (default: 'button')
-   `disabled` - Disable the button (default: false)

**Examples:**

```blade
{{-- Primary Button --}}
<x-button variant="primary">Save Changes</x-button>

{{-- Danger Button with Icon --}}
<x-button variant="danger" size="lg">
    <svg class="w-5 h-5 mr-2">...</svg>
    Delete Account
</x-button>

{{-- Disabled Button --}}
<x-button :disabled="true">Disabled</x-button>
```

### Card Component

```blade
<x-card
    title="Card Title"
    :padding="true"
    :shadow="true"
>
    Card content goes here
</x-card>
```

**Props:**

-   `title` - Card header title (optional)
-   `padding` - Add padding to content (default: true)
-   `shadow` - Add shadow to card (default: true)

### Modal Component

```blade
<x-modal
    name="unique-modal-name"
    title="Modal Title"
    size="sm|md|lg|xl"
    :closeable="true"
>
    Modal content goes here
</x-modal>

{{-- Trigger the modal --}}
<x-button x-data @click="$dispatch('open-modal', 'unique-modal-name')">
    Open Modal
</x-button>
```

### Form Input Component

```blade
<x-forms.input
    name="field_name"
    label="Field Label"
    type="text|email|password|number"
    placeholder="Placeholder text"
    :required="false"
    :disabled="false"
    error="Error message"
/>
```

For more detailed documentation on each component, see the `/docs` directory.

## Customization

### Modifying Components

All components are located in:

-   **Views:** `resources/views/components/`
-   **Classes:** `app/View/Components/`

To customize a component, simply edit the corresponding files.

### Creating New Components

Use Laravel's Artisan command:

```bash
# With backing class
php artisan make:component MyComponent

# Anonymous component
php artisan make:component my-component --view
```

### Extending Color Palette

Update your `tailwind.config.js`:

```javascript
theme: {
  extend: {
    colors: {
      primary: {
        50: '#eff6ff',
        500: '#3b82f6',
        900: '#1e3a8a',
      },
    },
  },
},
```

## Project Structure

```
├── app/
│   └── View/
│       └── Components/          # PHP Component Classes
│           ├── Button.php
│           ├── Card.php
│           ├── Modal.php
│           └── Forms/
│               ├── Input.php
│               └── Select.php
├── resources/
│   ├── views/
│   │   ├── components/          # Blade Component Views
│   │   │   ├── button.blade.php
│   │   │   ├── card.blade.php
│   │   │   ├── modal.blade.php
│   │   │   └── forms/
│   │   │       ├── input.blade.php
│   │   │       └── select.blade.php
│   │   └── layouts/
│   │       ├── app.blade.php
│   │       └── guest.blade.php
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
└── docs/                        # Component Documentation
    ├── components/
    └── examples/
```

## Dark Mode

Dark mode is supported out of the box. Toggle dark mode:

```blade
<button x-data @click="document.documentElement.classList.toggle('dark')">
    Toggle Dark Mode
</button>
```

Or use Alpine.js store:

```javascript
// In app.js
Alpine.store("darkMode", {
    on: false,
    toggle() {
        this.on = !this.on;
        document.documentElement.classList.toggle("dark");
    },
});
```

## Testing

Run the test suite:

```bash
php artisan test
```

## Deployment

### Building for Production

```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Environment Configuration

Ensure your production `.env` is properly configured:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for details about changes in each version.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Credits

-   Built with [Laravel](https://laravel.com)
-   Inspired by [Pines UI](https://devdojo.com/pines)
-   Styled with [Tailwind CSS](https://tailwindcss.com)
-   Powered by [Alpine.js](https://alpinejs.dev)

## Support

If you discover any issues or have questions:

-   Open an issue on [GitHub Issues](https://github.com/driyoagung/laravel-pines-ui-starter-kit/issues)
-   Contact: driyo.agung@gmail.com

## Acknowledgments

Special thanks to:

-   The Laravel community
-   Pines UI creators for the design inspiration
-   All contributors to this project

---

<p align="center">Made with ❤️ for the Laravel community</p>
