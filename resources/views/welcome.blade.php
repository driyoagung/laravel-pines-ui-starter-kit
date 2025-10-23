<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Pines UI Starter Kit</title>
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="p-8 bg-gray-50">
    <div class="container mx-auto">
        <h1 class="text-3xl font-bold mb-8">Laravel Pines UI Starter Kit</h1>

        {{-- Button Examples --}}
        <section class="mb-12">
            <h2 class="text-2xl font-semibold mb-6">Button Components</h2>
            <div class="flex flex-wrap gap-4">
                <x-button variant="secondary">Secondary</x-button>
                <x-button variant="dark">Dark</x-button>
                <x-button variant="primary">Primary</x-button>
                <x-button variant="success">Success</x-button>
                <x-button variant="danger">Danger</x-button>
                <x-button variant="warning">Warning</x-button>
            </div>

            <div class="flex flex-wrap gap-4 mt-4">
                <x-button size="small">Small</x-button>
                <x-button size="medium">Medium</x-button>
                <x-button size="large">Large</x-button>
            </div>
        </section>

        {{-- Card Examples --}}
        <section>
            <h2 class="text-2xl font-semibold mb-6">Card Components</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {{-- Basic Card --}}
                <x-card title="Basic Product" description="Simple card with basic information."
                    button-text="Learn More" />

                {{-- Card with Image --}}
                <x-card title="Premium Shoes" description="High quality shoes with modern design."
                    image="https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2370&q=80"
                    image-alt="Premium Shoes" button-text="Buy Now" button-variant="primary" />

                {{-- Custom Card --}}
                <x-card title="Custom Content Card">
                    <p class="text-neutral-600 mb-4">This card uses custom slot content instead of props.</p>
                    <div class="flex space-x-2">
                        <x-button variant="primary" size="small">Save</x-button>
                        <x-button variant="secondary" size="small">Cancel</x-button>
                    </div>
                </x-card>
            </div>
        </section>

    </div>
    <div class="container mx-auto max-w-4xl">
        <h1 class="text-3xl font-bold mb-8">Laravel Pines UI - More Components</h1>

        {{-- Breadcrumb --}}
        <section class="mb-8">
            <x-breadcrumb :items="[
                ['url' => '/', 'label' => 'Home'],
                ['url' => '/docs', 'label' => 'Documentation'],
                ['url' => '/docs/components', 'label' => 'Components'],
                ['label' => 'Accordion', 'active' => true],
            ]" />
        </section>

        {{-- Alerts --}}
        <section class="mb-8">
            <h2 class="text-2xl font-semibold mb-4">Alert Components</h2>
            <div class="space-y-4">
                <x-alert type="info" title="Info Alert" message="This is an informational message" />
                <x-alert type="success" title="Success!" message="Your action was completed successfully" dismissible />
                <x-alert type="warning" title="Warning" message="Please review your changes" />
                <x-alert type="error" title="Error" message="Something went wrong with your request" />
            </div>
        </section>

        {{-- Badges --}}
        <section class="mb-8">
            <h2 class="text-2xl font-semibold mb-4">Badge Components</h2>
            <div class="flex flex-wrap gap-2">
                <x-badge variant="blue">Blue</x-badge>
                <x-badge variant="red">Red</x-badge>
                <x-badge variant="green">Green</x-badge>
                <x-badge variant="yellow">Yellow</x-badge>
                <x-badge variant="purple">Purple</x-badge>
                <x-badge variant="pink">Pink</x-badge>
                <x-badge variant="gray" :with-dot="false">No Dot</x-badge>
            </div>
        </section>

        {{-- Accordion --}}
        <section class="mb-8">
            <h2 class="text-2xl font-semibold mb-4">Accordion Component</h2>
            <x-accordion width="max-w-2xl">
                <x-accordion-item title="What is Laravel Pines UI?">
                    A starter kit for Laravel that provides beautiful, reusable components built with AlpineJS and
                    TailwindCSS.
                </x-accordion-item>
                <x-accordion-item title="How to install?">
                    Simply run the artisan commands to create the components and start using them in your views.
                </x-accordion-item>
                <x-accordion-item title="Is it customizable?">
                    Yes! All components are fully customizable through props and slots.
                </x-accordion-item>
            </x-accordion>
        </section>

        {{-- Banner (akan muncul setelah 500ms) --}}
        <x-banner type="notification" title="Welcome to Pines UI!"
            message="Thank you for trying out our component library." accept-text="Get Started" deny-text="Maybe Later"
            :show-after="500" />
    </div>
</body>

</html>
