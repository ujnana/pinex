<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinex Table Component Demo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-50 p-8">
    <div class="max-w-7xl mx-auto space-y-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Pinex Table Component</h1>
            <p class="text-gray-600">shadcn/ui inspired table designs for Laravel Livewire</p>
        </div>

        {{-- Basic Table --}}
        <div class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900">Basic Table</h2>
            <livewire:pinex.table caption="List of Users">
                <x-slot:header>
                    <tr>
                        <x-pinex::table-head>Name</x-pinex::table-head>
                        <x-pinex::table-head>Email</x-pinex::table-head>
                        <x-pinex::table-head>Role</x-pinex::table-head>
                        <x-pinex::table-head>Status</x-pinex::table-head>
                    </tr>
                </x-slot:header>

                <x-pinex::table-row>
                    <x-pinex::table-cell>John Doe</x-pinex::table-cell>
                    <x-pinex::table-cell>john@example.com</x-pinex::table-cell>
                    <x-pinex::table-cell>Admin</x-pinex::table-cell>
                    <x-pinex::table-cell>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Active
                        </span>
                    </x-pinex::table-cell>
                </x-pinex::table-row>

                <x-pinex::table-row>
                    <x-pinex::table-cell>Jane Smith</x-pinex::table-cell>
                    <x-pinex::table-cell>jane@example.com</x-pinex::table-cell>
                    <x-pinex::table-cell>User</x-pinex::table-cell>
                    <x-pinex::table-cell>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Active
                        </span>
                    </x-pinex::table-cell>
                </x-pinex::table-row>

                <x-pinex::table-row>
                    <x-pinex::table-cell>Bob Johnson</x-pinex::table-cell>
                    <x-pinex::table-cell>bob@example.com</x-pinex::table-cell>
                    <x-pinex::table-cell>User</x-pinex::table-cell>
                    <x-pinex::table-cell>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            Inactive
                        </span>
                    </x-pinex::table-cell>
                </x-pinex::table-row>
            </livewire:pinex.table>
        </div>

        {{-- Bordered Table --}}
        <div class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900">Bordered Table</h2>
            <livewire:pinex.table :bordered="true">
                <x-slot:header>
                    <tr>
                        <x-pinex::table-head>Product</x-pinex::table-head>
                        <x-pinex::table-head>Price</x-pinex::table-head>
                        <x-pinex::table-head>Stock</x-pinex::table-head>
                        <x-pinex::table-head>Actions</x-pinex::table-head>
                    </tr>
                </x-slot:header>

                <x-pinex::table-row>
                    <x-pinex::table-cell class="font-medium">Laptop Pro</x-pinex::table-cell>
                    <x-pinex::table-cell>$1,299</x-pinex::table-cell>
                    <x-pinex::table-cell>45</x-pinex::table-cell>
                    <x-pinex::table-cell>
                        <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</button>
                    </x-pinex::table-cell>
                </x-pinex::table-row>

                <x-pinex::table-row>
                    <x-pinex::table-cell class="font-medium">Wireless Mouse</x-pinex::table-cell>
                    <x-pinex::table-cell>$29</x-pinex::table-cell>
                    <x-pinex::table-cell>120</x-pinex::table-cell>
                    <x-pinex::table-cell>
                        <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</button>
                    </x-pinex::table-cell>
                </x-pinex::table-row>
            </livewire:pinex.table>
        </div>

        {{-- Table with Footer --}}
        <div class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900">Table with Footer</h2>
            <livewire:pinex.table>
                <x-slot:header>
                    <tr>
                        <x-pinex::table-head>Item</x-pinex::table-head>
                        <x-pinex::table-head>Quantity</x-pinex::table-head>
                        <x-pinex::table-head class="text-right">Price</x-pinex::table-head>
                        <x-pinex::table-head class="text-right">Total</x-pinex::table-head>
                    </tr>
                </x-slot:header>

                <x-pinex::table-row>
                    <x-pinex::table-cell>Product A</x-pinex::table-cell>
                    <x-pinex::table-cell>2</x-pinex::table-cell>
                    <x-pinex::table-cell class="text-right">$50.00</x-pinex::table-cell>
                    <x-pinex::table-cell class="text-right">$100.00</x-pinex::table-cell>
                </x-pinex::table-row>

                <x-pinex::table-row>
                    <x-pinex::table-cell>Product B</x-pinex::table-cell>
                    <x-pinex::table-cell>1</x-pinex::table-cell>
                    <x-pinex::table-cell class="text-right">$75.00</x-pinex::table-cell>
                    <x-pinex::table-cell class="text-right">$75.00</x-pinex::table-cell>
                </x-pinex::table-row>

                <x-slot:footer>
                    <tr>
                        <th colspan="3" class="px-4 py-3 text-right text-sm font-semibold text-gray-900">Subtotal</th>
                        <td class="px-4 py-3 text-right text-sm font-semibold text-gray-900">$175.00</td>
                    </tr>
                    <tr>
                        <th colspan="3" class="px-4 py-3 text-right text-sm font-semibold text-gray-900">Tax (10%)</th>
                        <td class="px-4 py-3 text-right text-sm font-semibold text-gray-900">$17.50</td>
                    </tr>
                    <tr>
                        <th colspan="3" class="px-4 py-3 text-right text-base font-bold text-gray-900">Total</th>
                        <td class="px-4 py-3 text-right text-base font-bold text-gray-900">$192.50</td>
                    </tr>
                </x-slot:footer>
            </livewire:pinex.table>
        </div>

        {{-- Compact Table --}}
        <div class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900">Compact Table (Small Size)</h2>
            <livewire:pinex.table size="sm">
                <x-slot:header>
                    <tr>
                        <x-pinex::table-head class="px-3 py-2">ID</x-pinex::table-head>
                        <x-pinex::table-head class="px-3 py-2">Name</x-pinex::table-head>
                        <x-pinex::table-head class="px-3 py-2">Department</x-pinex::table-head>
                        <x-pinex::table-head class="px-3 py-2">Salary</x-pinex::table-head>
                    </tr>
                </x-slot:header>

                <x-pinex::table-row>
                    <x-pinex::table-cell class="px-3 py-2">001</x-pinex::table-cell>
                    <x-pinex::table-cell class="px-3 py-2">Alice Brown</x-pinex::table-cell>
                    <x-pinex::table-cell class="px-3 py-2">Engineering</x-pinex::table-cell>
                    <x-pinex::table-cell class="px-3 py-2">$95,000</x-pinex::table-cell>
                </x-pinex::table-row>

                <x-pinex::table-row>
                    <x-pinex::table-cell class="px-3 py-2">002</x-pinex::table-cell>
                    <x-pinex::table-cell class="px-3 py-2">Charlie Davis</x-pinex::table-cell>
                    <x-pinex::table-cell class="px-3 py-2">Marketing</x-pinex::table-cell>
                    <x-pinex::table-cell class="px-3 py-2">$75,000</x-pinex::table-cell>
                </x-pinex::table-row>
            </livewire:pinex.table>
        </div>
    </div>

    @livewireScripts
</body>
</html>
