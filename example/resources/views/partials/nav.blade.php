<div class="ml-10 flex items-baseline space-x-4">
    <x-nav-link href="/" :active="request() -> is('/')">Home</x-nav-link>
    <x-nav-link href="/jobs" :active="request() -> is('jobs')">Jobs</x-nav-link>
    <x-nav-link href="/contact" :active="request() -> is('contact')">Contact</x-nav-link>
</div>