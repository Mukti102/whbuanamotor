<x-mazer-sidebar :href="route('dashboard')" logo="asset('static/images/logo/logo.png')">
    <x-mazer-sidebar-item icon="bi bi-grid-fill"  :active="request()->routeIs('dashboard')"   :link="route('dashboard')" name="Dashboard" />
    <x-mazer-sidebar-item icon="bi bi-grid-fill"  :active="request()->routeIs('users*')"   :link="route('users.index')" name="Pengguna" />
    <x-mazer-sidebar-item icon="bi bi-grid-fill"  :active="request()->routeIs('suppliers*')"   :link="route('suppliers.index')" name="Supplier" />
    <x-mazer-sidebar-item icon="bi bi-grid-fill"  :active="request()->routeIs('categories*')"   :link="route('categories.index')" name="Category" />
    <x-mazer-sidebar-item icon="bi bi-grid-fill"  :active="request()->routeIs('products*')"   :link="route('products.index')" name="Product" />
    <x-mazer-sidebar-item icon="bi bi-stack" :link="route('dashboard')" name="Components">
        <x-mazer-sidebar-subitem :link="route('component.accordion')" name="Accordion" :active="false" />
    </x-mazer-sidebar-item>
</x-mazer-sidebar>
