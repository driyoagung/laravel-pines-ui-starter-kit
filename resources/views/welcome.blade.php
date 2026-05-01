<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PinesUI - Laravel Component Library</title>
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Space Grotesk', sans-serif; }
    </style>
</head>

<body class="bg-white text-black p-8 md:p-16">

    <header class="mb-20 border-b-4 border-black pb-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <h1 class="text-5xl md:text-7xl font-bold tracking-tight uppercase">PinesUI</h1>
                <p class="text-xl mt-2 font-medium">Laravel Blade Component Library</p>
            </div>
            <div class="border-4 border-black px-4 py-2">
                <code class="text-sm font-bold uppercase">PHP + Alpine + Tailwind</code>
            </div>
        </div>
    </header>

    <section class="mb-20">
        <div class="border-l-4 border-black pl-4 mb-8">
            <h2 class="text-3xl font-bold uppercase">Button</h2>
            <p class="text-sm mt-1 opacity-60">Interactive clickable elements with multiple variants</p>
        </div>

        <div class="border-4 border-black p-6 mb-4">
            <h3 class="text-sm font-bold uppercase mb-4">Variants</h3>
            <div class="flex flex-wrap gap-3">
                <x-button variant="primary">Primary</x-button>
                <x-button variant="secondary">Secondary</x-button>
                <x-button variant="success">Success</x-button>
                <x-button variant="danger">Danger</x-button>
                <x-button variant="warning">Warning</x-button>
                <x-button variant="dark">Dark</x-button>
            </div>
        </div>

        <div class="border-4 border-black p-6">
            <h3 class="text-sm font-bold uppercase mb-4">Sizes</h3>
            <div class="flex flex-wrap items-center gap-3">
                <x-button size="small">Small</x-button>
                <x-button size="medium">Medium</x-button>
                <x-button size="large">Large</x-button>
            </div>
        </div>

        <div class="bg-black text-white p-4 mt-4">
            <code class="text-sm">&lt;x-button variant="primary" size="large"&gt;Click Me&lt;/x-button&gt;</code>
        </div>

        <div class="grid md:grid-cols-3 gap-4 mt-4 text-xs">
            <div class="border-2 border-black p-3">
                <code class="font-bold">variant</code>
                <span class="opacity-60"> = primary, secondary, success, danger, warning, dark</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">size</code>
                <span class="opacity-60"> = small, medium, large</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">type</code>
                <span class="opacity-60"> = button, submit, reset</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">disabled</code>
                <span class="opacity-60"> = true, false</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">class</code>
                <span class="opacity-60"> = custom CSS classes</span>
            </div>
        </div>
    </section>

    <section class="mb-20">
        <div class="border-l-4 border-black pl-4 mb-8">
            <h2 class="text-3xl font-bold uppercase">Card</h2>
            <p class="text-sm mt-1 opacity-60">Container component for displaying content</p>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div class="border-4 border-black">
                <x-card title="Basic Card" description="Simple card with title, description and button." button-text="Learn More" />
            </div>
            <div class="border-4 border-black">
                <x-card title="Premium Shoes" description="High quality footwear with modern design."
                    image="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&q=80"
                    image-alt="Product Image" button-text="Buy Now" button-variant="primary" />
            </div>
            <div class="border-4 border-black p-6">
                <h4 class="text-sm font-bold uppercase mb-3">Custom Slot Content</h4>
                <x-card>
                    <p class="mb-4">Custom content via slot instead of props.</p>
                    <div class="flex gap-2">
                        <x-button variant="primary" size="small">Save</x-button>
                        <x-button variant="secondary" size="small">Cancel</x-button>
                    </div>
                </x-card>
            </div>
        </div>

        <div class="bg-black text-white p-4 mt-6">
            <code class="text-sm">&lt;x-card title="Title" description="Description" button-text="Click" image="url.jpg" /&gt;</code>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mt-4 text-xs">
            <div class="border-2 border-black p-3">
                <code class="font-bold">title</code>
                <span class="opacity-60"> = Card heading text</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">description</code>
                <span class="opacity-60"> = Card body text</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">image</code>
                <span class="opacity-60"> = URL to image</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">buttonText</code>
                <span class="opacity-60"> = Button label text</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">buttonVariant</code>
                <span class="opacity-60"> = Button style variant</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">width</code>
                <span class="opacity-60"> = CSS width value (default: 380px)</span>
            </div>
        </div>
    </section>

    <section class="mb-20">
        <div class="border-l-4 border-black pl-4 mb-8">
            <h2 class="text-3xl font-bold uppercase">Alert</h2>
            <p class="text-sm mt-1 opacity-60">Notification messages with dismissible option</p>
        </div>

        <div class="space-y-4">
            <x-alert type="info" title="Informational" message="This is an informational alert message" />
            <x-alert type="success" title="Success!" message="Your action was completed successfully" />
            <x-alert type="warning" title="Warning" message="Please review your changes before proceeding" />
            <x-alert type="error" title="Error" message="Something went wrong with your request" />
            <x-alert type="success" title="Dismissible Alert" message="Click the X to dismiss this alert" dismissible />
        </div>

        <div class="bg-black text-white p-4 mt-6">
            <code class="text-sm">&lt;x-alert type="success" title="Title" message="Message text" dismissible /&gt;</code>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mt-4 text-xs">
            <div class="border-2 border-black p-3">
                <code class="font-bold">type</code>
                <span class="opacity-60"> = info, success, warning, error</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">title</code>
                <span class="opacity-60"> = Alert heading</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">message</code>
                <span class="opacity-60"> = Alert body text</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">dismissible</code>
                <span class="opacity-60"> = show/hide dismiss button</span>
            </div>
        </div>
    </section>

    <section class="mb-20">
        <div class="border-l-4 border-black pl-4 mb-8">
            <h2 class="text-3xl font-bold uppercase">Badge</h2>
            <p class="text-sm mt-1 opacity-60">Small status indicators and labels</p>
        </div>

        <div class="border-4 border-black p-6">
            <h3 class="text-sm font-bold uppercase mb-4">Color Variants</h3>
            <div class="flex flex-wrap gap-3">
                <x-badge variant="blue">Blue</x-badge>
                <x-badge variant="red">Red</x-badge>
                <x-badge variant="green">Green</x-badge>
                <x-badge variant="yellow">Yellow</x-badge>
                <x-badge variant="purple">Purple</x-badge>
                <x-badge variant="pink">Pink</x-badge>
                <x-badge variant="gray">Gray</x-badge>
            </div>
        </div>

        <div class="border-4 border-black p-6 mt-4">
            <h3 class="text-sm font-bold uppercase mb-4">With Dot Indicator</h3>
            <div class="flex flex-wrap gap-3">
                <x-badge variant="blue" :with-dot="true">With Dot</x-badge>
                <x-badge variant="red" :with-dot="true">Active</x-badge>
                <x-badge variant="green" :with-dot="true">Online</x-badge>
                <x-badge variant="gray" :with-dot="false">No Dot</x-badge>
            </div>
        </div>

        <div class="bg-black text-white p-4 mt-4">
            <code class="text-sm">&lt;x-badge variant="blue" :with-dot="true"&gt;Label&lt;/x-badge&gt;</code>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mt-4 text-xs">
            <div class="border-2 border-black p-3">
                <code class="font-bold">variant</code>
                <span class="opacity-60"> = blue, red, green, yellow, purple, pink, gray</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">withDot</code>
                <span class="opacity-60"> = show/hide dot indicator (default: true)</span>
            </div>
        </div>
    </section>

    <section class="mb-20">
        <div class="border-l-4 border-black pl-4 mb-8">
            <h2 class="text-3xl font-bold uppercase">Breadcrumb</h2>
            <p class="text-sm mt-1 opacity-60">Navigation path indicator</p>
        </div>

        <div class="border-4 border-black p-6">
            <x-breadcrumb :items="[['url' => '/', 'label' => 'Home'], ['url' => '/docs', 'label' => 'Documentation'], ['url' => '/docs/components', 'label' => 'Components'], ['label' => 'Breadcrumb', 'active' => true]]" />
        </div>

        <div class="bg-black text-white p-4 mt-4">
            <code class="text-sm">&lt;x-breadcrumb :items="[['url' => '/', 'label' => 'Home'], ['label' => 'Current']]" /&gt;</code>
        </div>

        <div class="border-2 border-black p-3 mt-4 text-xs">
            <code class="font-bold">items</code>
            <span class="opacity-60"> = Array of ['url', 'label', 'active'] objects</span>
        </div>
    </section>

    <section class="mb-20">
        <div class="border-l-4 border-black pl-4 mb-8">
            <h2 class="text-3xl font-bold uppercase">Accordion</h2>
            <p class="text-sm mt-1 opacity-60">Expandable content panels</p>
        </div>

        <div class="border-4 border-black p-6">
            <x-accordion width="max-w-2xl">
                <x-accordion-item title="What is PinesUI?">
                    A Laravel starter kit providing beautiful, reusable Blade components built with AlpineJS and TailwindCSS.
                </x-accordion-item>
                <x-accordion-item title="How to use components?">
                    Simply use the x-component syntax in your Blade templates, passing props as needed.
                </x-accordion-item>
                <x-accordion-item title="Is it customizable?">
                    Yes! All components accept props and support slot content for full customization.
                </x-accordion-item>
            </x-accordion>
        </div>

        <div class="bg-black text-white p-4 mt-4">
            <code class="text-sm">&lt;x-accordion&gt;&lt;x-accordion-item title="Item 1"&gt;Content here&lt;/x-accordion-item&gt;&lt;/x-accordion&gt;</code>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mt-4 text-xs">
            <div class="border-2 border-black p-3">
                <code class="font-bold">width</code>
                <span class="opacity-60"> = Accordion container width</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">title</code>
                <span class="opacity-60"> = Accordion item header text</span>
            </div>
        </div>
    </section>

    <section class="mb-20">
        <div class="border-l-4 border-black pl-4 mb-8">
            <h2 class="text-3xl font-bold uppercase">Checkbox</h2>
            <p class="text-sm mt-1 opacity-60">Selectable checkbox cards with icons</p>
        </div>

        <div class="border-4 border-black p-6">
            <p class="text-sm font-bold uppercase mb-4">Select a library</p>
            <div class="space-y-4">
                @php
                $checkboxItems = [
                    [
                        'id' => 'alpine-checkbox',
                        'title' => 'AlpineJS',
                        'description' => 'Your new, lightweight JavaScript framework.',
                        'icon' => '<svg class="w-16 h-auto" viewBox="0 0 200 92" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M155.556 0 200 44.25l-44.444 44.249-44.445-44.25L155.556 0Z" fill="currentColor" class="text-[#77C1D2]"></path><path fill-rule="evenodd" clip-rule="evenodd" d="m44.444 0 92.139 91.735H47.694L0 44.249 44.444 0Z" fill="currentColor" class="text-[#2D3441]"></path></svg>',
                        'checked' => true
                    ],
                    [
                        'id' => 'tailwind-checkbox',
                        'title' => 'Tailwind CSS',
                        'description' => 'The ultimate utility-first CSS framework.',
                        'icon' => '<svg class="w-16 h-auto text-[#38BDF8]" viewBox="0 0 200 120" fill="currentColor"><path d="M100 0C73.333 0 56.667 13.333 50 40c10-13.333 21.667-18.333 35-15 7.607 1.9 13.044 7.422 19.063 13.53C113.867 48.48 125.215 60 150 60c26.667 0 43.333-13.333 50-40-10 13.333-21.667 18.333-35 15-7.607-1.9-13.044-7.422-19.063-13.53C136.133 11.52 124.785 0 100 0ZM50 60C23.333 60 6.667 73.333 0 100c10-13.333 21.667-18.333 35-15 7.607 1.904 13.044 7.422 19.063 13.53C63.867 108.48 75.215 120 100 120c26.667 0 43.333-13.333 50-40-10 13.333-21.667 18.333-35 15-7.607-1.9-13.044-7.422-19.063-13.53C86.133 71.52 74.785 60 50 60Z"></path></svg>',
                        'checked' => false
                    ]
                ];
                @endphp
                <x-checkbox :items="$checkboxItems" />
            </div>
        </div>

        <div class="bg-black text-white p-4 mt-4">
            <code class="text-sm">&lt;x-checkbox :items="[['id' => 'cb1', 'title' => 'Title', 'description' => 'Desc', 'icon' => '&lt;svg&gt;...&lt;/svg&gt;']]" /&gt;</code>
        </div>

        <div class="grid md:grid-cols-3 gap-4 mt-4 text-xs">
            <div class="border-2 border-black p-3">
                <code class="font-bold">items</code>
                <span class="opacity-60"> = Array of checkbox item data</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">id</code>
                <span class="opacity-60"> = Unique input ID</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">title</code>
                <span class="opacity-60"> = Item heading text</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">description</code>
                <span class="opacity-60"> = Item description</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">icon</code>
                <span class="opacity-60"> = SVG HTML string</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">checked</code>
                <span class="opacity-60"> = Initial state</span>
            </div>
        </div>
    </section>

    <section class="mb-20">
        <div class="border-l-4 border-black pl-4 mb-8">
            <h2 class="text-3xl font-bold uppercase">Command</h2>
            <p class="text-sm mt-1 opacity-60">Command palette with search and keyboard navigation</p>
        </div>

        <div class="border-4 border-black p-6 bg-neutral-50">
            <x-command
                :suggestions="[
                    ['title' => 'Calendar', 'value' => 'calendar', 'icon' => '<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\' class=\'w-4 h-4 mr-2\'><rect width=\'18\' height=\'18\' x=\'3\' y=\'4\' rx=\'2\' ry=\'2\'></rect><line x1=\'16\' x2=\'16\' y1=\'2\' y2=\'6\'></line><line x1=\'8\' x2=\'8\' y1=\'2\' y2=\'6\'></line><line x1=\'3\' x2=\'21\' y1=\'10\' y2=\'10\'></line></svg>', 'default' => true],
                    ['title' => 'Search Emoji', 'value' => 'emoji', 'icon' => '<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\' class=\'w-4 h-4 mr-2\'><circle cx=\'12\' cy=\'12\' r=\'10\'></circle><path d=\'M8 14s1.5 2 4 2 4-2 4-2\'></path><line x1=\'9\' x2=\'9.01\' y1=\'9\' y2=\'9\'></line><line x1=\'15\' x2=\'15.01\' y1=\'9\' y2=\'9\'></line></svg>', 'default' => true],
                    ['title' => 'Calculator', 'value' => 'calculator', 'icon' => '<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\' class=\'w-4 h-4 mr-2\'><rect width=\'16\' height=\'20\' x=\'4\' y=\'2\' rx=\'2\'></rect><line x1=\'8\' x2=\'16\' y1=\'6\' y2=\'6\'></line><line x1=\'16\' x2=\'16\' y1=\'14\' y2=\'18\'></line><path d=\'M16 10h.01\'></path><path d=\'M12 10h.01\'></path><path d=\'M8 10h.01\'></path><path d=\'M12 14h.01\'></path><path d=\'M8 14h.01\'></path><path d=\'M12 18h.01\'></path><path d=\'M8 18h.01\'></path></svg>', 'default' => true]
                ]"
                :settings="[
                    ['title' => 'Profile', 'value' => 'profile', 'icon' => '<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\' class=\'w-4 h-4 mr-2\'><path d=\'M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2\'></path><circle cx=\'12\' cy=\'7\' r=\'4\'></circle></svg>', 'right' => '⌘P', 'default' => true],
                    ['title' => 'Settings', 'value' => 'settings', 'icon' => '<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\' class=\'w-4 h-4 mr-2\'><path d=\'M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z\'></path><circle cx=\'12\' cy=\'12\' r=\'3\'></circle></svg>', 'right' => '⌘S', 'default' => true]
                ]"
            />
        </div>

        <div class="bg-black text-white p-4 mt-4">
            <code class="text-sm">&lt;x-command :suggestions="$suggestions" :settings="$settings" placeholder="Search..." /&gt;</code>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mt-4 text-xs">
            <div class="border-2 border-black p-3">
                <code class="font-bold">suggestions</code>
                <span class="opacity-60"> = Array of suggestion items with title, value, icon, default</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">settings</code>
                <span class="opacity-60"> = Array of settings items with title, value, icon, right, default</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">placeholder</code>
                <span class="opacity-60"> = Input placeholder text</span>
            </div>
        </div>
    </section>

    <section class="mb-20">
        <div class="border-l-4 border-black pl-4 mb-8">
            <h2 class="text-3xl font-bold uppercase">Context Menu</h2>
            <p class="text-sm mt-1 opacity-60">Right-click triggered menu with submenus</p>
        </div>

        <div class="border-4 border-black p-6">
            <x-context-menu>
                <x-context-menu-item label="Back" shortcut="⌘[" />
                <x-context-menu-item label="Forward" shortcut="⌘]" :disabled="true" />
                <x-context-menu-item label="Reload" shortcut="⌘R" />
                <x-context-menu-item label="More Tools" :has-submenu="true" />
                <x-context-menu-item label="Show Bookmarks Bar" shortcut="⌘⇧B" />
                <x-context-menu-item label="Show Full URLs" />
            </x-context-menu>
        </div>

        <div class="bg-black text-white p-4 mt-4">
            <code class="text-sm">&lt;x-context-menu&gt;&lt;x-context-menu-item label="Back" shortcut="⌘[" /&gt;&lt;/x-context-menu&gt;</code>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mt-4 text-xs">
            <div class="border-2 border-black p-3">
                <code class="font-bold">label</code>
                <span class="opacity-60"> = Menu item text</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">shortcut</code>
                <span class="opacity-60"> = Keyboard shortcut display</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">disabled</code>
                <span class="opacity-60"> = Disable item interaction</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">hasSubmenu</code>
                <span class="opacity-60"> = Show submenu arrow</span>
            </div>
        </div>
    </section>

    <section class="mb-20">
        <div class="border-l-4 border-black pl-4 mb-8">
            <h2 class="text-3xl font-bold uppercase">Copy To Clipboard</h2>
            <p class="text-sm mt-1 opacity-60">One-click text copying with visual feedback</p>
        </div>

        <div class="border-4 border-black p-6">
            <div class="flex items-center gap-6">
                <x-copy-to-clipboard text="Hello, PinesUI!" />
                <div class="border-l-2 border-black pl-6">
                    <p class="text-sm opacity-60">Click the button to copy the text</p>
                    <code class="text-xs mt-1 block">text="Hello, PinesUI!"</code>
                </div>
            </div>
        </div>

        <div class="bg-black text-white p-4 mt-4">
            <code class="text-sm">&lt;x-copy-to-clipboard text="Text to copy" label="Copy" copied-text="Copied!" :duration="3000" /&gt;</code>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mt-4 text-xs">
            <div class="border-2 border-black p-3">
                <code class="font-bold">text</code>
                <span class="opacity-60"> = Text to copy to clipboard</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">label</code>
                <span class="opacity-60"> = Button label (default: "Copy")</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">copiedText</code>
                <span class="opacity-60"> = Feedback text after copy</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">duration</code>
                <span class="opacity-60"> = Notification display time in ms</span>
            </div>
        </div>
    </section>

    <section class="mb-20">
        <div class="border-l-4 border-black pl-4 mb-8">
            <h2 class="text-3xl font-bold uppercase">Banner</h2>
            <p class="text-sm mt-1 opacity-60">Cookie/notification banner with delay trigger</p>
        </div>

        <div class="border-4 border-black p-6">
            <p class="text-sm mb-4">Banner appears automatically after delay. Try refreshing the page.</p>
            <x-banner type="notification" title="We use cookies!" message="This website uses cookies to improve your experience." accept-text="Accept" deny-text="Decline" :show-after="2000" />
        </div>

        <div class="bg-black text-white p-4 mt-4">
            <code class="text-sm">&lt;x-banner type="notification" title="Title" message="Message" accept-text="Accept" deny-text="Decline" :show-after="2000" /&gt;</code>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mt-4 text-xs">
            <div class="border-2 border-black p-3">
                <code class="font-bold">type</code>
                <span class="opacity-60"> = notification, cookie, info</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">title</code>
                <span class="opacity-60"> = Banner heading</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">message</code>
                <span class="opacity-60"> = Banner body text</span>
            </div>
            <div class="border-2 border-black p-3">
                <code class="font-bold">showAfter</code>
                <span class="opacity-60"> = Delay before showing in ms</span>
            </div>
        </div>
    </section>

    <footer class="border-t-4 border-black pt-8 mt-20">
        <div class="flex flex-col md:flex-row md:justify-between gap-4">
            <div>
                <h3 class="text-xl font-bold uppercase">PinesUI</h3>
                <p class="text-sm opacity-60 mt-1">Laravel Blade Component Library</p>
            </div>
            <div class="text-sm opacity-60">
                <p>Built with Alpine.js + Tailwind CSS</p>
            </div>
        </div>
    </footer>

</body>

</html>