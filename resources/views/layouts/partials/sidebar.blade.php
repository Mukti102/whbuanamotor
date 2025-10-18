<x-mazer-sidebar :href="route('dashboard')" 
    logo="{{ asset('storage/' . ($settings['logo'] ?? 'assets/static/images/logo/logo.svg')) }}">

    {{-- Semua user bisa lihat Dashboard --}}
    <x-mazer-sidebar-item 
        icon="bi bi-grid-fill" 
        :active="request()->routeIs('dashboard')" 
        :link="route('dashboard')" 
        name="Dashboard" 
    />

    {{-- Hanya ADMIN --}}
    @if(auth()->user()->role === 'admin')
        <x-mazer-sidebar-item 
            icon="fa fa-user" 
            :active="request()->routeIs('users*')" 
            :link="route('users.index')" 
            name="Pengguna" 
        />

        <x-mazer-sidebar-item 
            icon="fa fa-users" 
            :active="request()->routeIs('suppliers*')" 
            :link="route('suppliers.index')" 
            name="Merk" 
        />

        <x-mazer-sidebar-item 
            icon="fa-solid fa-box" 
            :active="request()->routeIs('products*')" 
            :link="route('products.index')" 
            name="Barang" 
        />

        <x-mazer-sidebar-item 
            icon="fa-solid fa-server" 
            :active="request()->routeIs('logs*')" 
            :link="route('logs.index')" 
            name="Log" 
        />

        <x-mazer-sidebar-item 
            icon="fa fa-gears" 
            name="Setting" 
            :active="request()->routeIs('settings*') || request()->routeIs('profile*')"
        >
            <x-mazer-sidebar-subitem 
                :link="route('settings.index')" 
                name="Setting" 
                :active="request()->routeIs('settings*')" 
            />
            <x-mazer-sidebar-subitem 
                :link="route('profile.index')" 
                name="Profile" 
                :active="request()->routeIs('profile*')" 
            />
        </x-mazer-sidebar-item>
    @endif

    {{-- ADMIN & USER --}}
    @if(in_array(auth()->user()->role, ['admin', 'user']))
        <x-mazer-sidebar-item 
            icon="fa-solid fa-boxes-packing" 
            :active="request()->routeIs('stock_ins*')" 
            :link="route('stock_ins.index')" 
            name="Stock Barang Masuk" 
        />
        <x-mazer-sidebar-item 
            icon="fa-solid fa-box-open" 
            :active="request()->routeIs('stock_outs*')" 
            :link="route('stock_outs.index')" 
            name="Stock Barang Keluar" 
        />
        <x-mazer-sidebar-item 
            icon="fa-solid fa-boxes-stacked" 
            :active="request()->routeIs('stock_opnames*')" 
            :link="route('stock_opnames.index')" 
            name="Stock Opname" 
        />
    @endif

    {{-- Logout --}}
    <form action="{{ route('logout') }}" method="POST" class="text-center">
        @csrf
        <button 
            type="submit" 
            class="btn btn-danger rounded-6 w-100 mt-4" 
            formaction="{{ route('logout') }}">
            Logout
        </button>
    </form>
</x-mazer-sidebar>
