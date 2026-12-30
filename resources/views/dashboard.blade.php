
<x-app-layout>

    <div class="min-h-screen bg-red-900 dark:bg-slate-950">

        <div class="flex">

            <!-- Sidebar -->
           <aside class="w-64 min-h-screen bg-red-950 text-white block shrink-0">

                <div class="p-6 border-b border-slate-700">
                    <h1 class="text-2xl font-bold text-cyan-400">
                        Product<span class="text-white"><br>Management</span>
                    </h1>
                    <p class="text-xs text-slate-400 mt-1">
                         
                    </p>
                </div>

                <nav class="p-4 space-y-2">

                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 p-3 rounded-lg bg-cyan-500 text-white">
                        <span>▦</span> Dashboard
                    </a>

                    <a href="{{ route('products.index') }}"
                       class="flex items-center gap-3 p-3 mt-10 rounded-lg hover:bg-slate-800">
                        <span>📦</span> Products
                    </a>

                    <a href="#" class="flex items-center gap-3 p-3 mt-10 rounded-lg hover:bg-slate-800">
                        <span>📁</span> Categories
                    </a>

                    <a href="#" class="flex items-center gap-3 p-3 mt-10 rounded-lg hover:bg-slate-800">
                        <span>🏢</span> Suppliers
                    </a>

                    <a href="#" class="flex items-center gap-3 p-3 mt-10 rounded-lg hover:bg-slate-800">
                        <span>👥</span> Customers
                    </a>

                    <a href="#" class="flex items-center gap-3 p-3 mt-10 rounded-lg hover:bg-slate-800">
                        <span>📊</span> Reports
                    </a>

                </nav>

                <div class="absolute bottom-5 px-6 text-xs text-slate-500">
                    © 2026 ProductPro
                </div>

            </aside>

            <!-- Main Content -->
            <main class="flex-1 min-w-0">

                <!-- Header -->
                <header class="bg-white dark:bg-slate-900 border-b dark:border-slate-800 px-6 py-5 flex justify-between items-center">

                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-white">
                            Dashboard
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Welcome back, {{ Auth::user()->name }}!
                        </p>
                    </div>

                    <div class="text-sm text-slate-600 dark:text-slate-300">
                        {{ now()->format('d M, Y') }}
                    </div>

                </header>

                <div class="p-6">

                    <!-- Welcome -->
                    <div class="bg-gradient-to-r from-cyan-600 to-blue-700 rounded-xl p-7 text-white mb-8">

                        <h2 class="text-2xl font-bold">
                            Welcome to ProductPro!
                        </h2>

                        <p class="mt-2 text-cyan-100">
                            Manage your products and monitor your inventory easily.
                        </p>

                        <a href="{{ route('products.index') }}"
                           class="inline-block mt-5 bg-white text-blue-700 px-5 py-2 rounded-lg font-semibold hover:bg-slate-100">
                            Manage Products →
                        </a>

                    </div>

                    <!-- Statistics -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

                        <div class="bg-white dark:bg-slate-900 p-6 rounded-xl shadow-sm border dark:border-slate-800">
                            <p class="text-slate-500 text-sm">Total Products</p>
                            <h3 class="text-3xl font-bold text-slate-800 dark:text-white mt-3">
                                {{ $totalProducts ?? 0 }}
                            </h3>
                            <p class="text-cyan-500 text-sm mt-2">Products registered</p>
                        </div>

                        <div class="bg-white dark:bg-slate-900 p-6 rounded-xl shadow-sm border dark:border-slate-800">
                            <p class="text-slate-500 text-sm">Total Stock</p>
                            <h3 class="text-3xl font-bold text-slate-800 dark:text-white mt-3">
                                {{ $totalStock ?? 0 }}
                            </h3>
                            <p class="text-blue-500 text-sm mt-2">Available units</p>
                        </div>

                        <div class="bg-white dark:bg-slate-900 p-6 rounded-xl shadow-sm border dark:border-slate-800">
                            <p class="text-slate-500 text-sm">Low Stock</p>
                            <h3 class="text-3xl font-bold text-slate-800 dark:text-white mt-3">
                                {{ $lowStock ?? 0 }}
                            </h3>
                            <p class="text-orange-500 text-sm mt-2">Need attention</p>
                        </div>

                        <div class="bg-white dark:bg-slate-900 p-6 rounded-xl shadow-sm border dark:border-slate-800">
                            <p class="text-slate-500 text-sm">Inventory Value</p>
                            <h3 class="text-3xl font-bold text-slate-800 dark:text-white mt-3">
                                ${{ number_format($inventoryValue ?? 0, 2) }}
                            </h3>
                            <p class="text-green-500 text-sm mt-2">Total stock value</p>
                        </div>

                    </div>

                    <!-- Recent Products -->
                    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border dark:border-slate-800">

                        <div class="p-6 flex justify-between items-center border-b dark:border-slate-800">

                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                                Recent Products
                            </h3>

                            <a href="{{ route('products.index') }}"
                               class="text-cyan-600 hover:text-cyan-700 text-sm font-semibold">
                                View All →
                            </a>

                        </div>

                        <div class="p-6 overflow-x-auto">

                            @if(isset($recentProducts) && $recentProducts->count())

                                <table class="w-full text-left">

                                    <thead>
                                        <tr class="text-slate-500 text-sm border-b dark:border-slate-700">
                                            <th class="pb-4">Product Name</th>
                                            <th class="pb-4">Price</th>
                                            <th class="pb-4">Stock</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @foreach($recentProducts as $product)

                                            <tr class="border-b dark:border-slate-800 text-slate-700 dark:text-slate-300">
                                                <td class="py-4">{{ $product->name }}</td>
                                                <td class="py-4">${{ number_format($product->price, 2) }}</td>
                                                <td class="py-4">{{ $product->stock }}</td>
                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            @else

                                <div class="text-center py-10">

                                    <div class="text-4xl mb-3">📦</div>

                                    <h4 class="text-slate-700 dark:text-white font-semibold">
                                        No Products Yet
                                    </h4>

                                    <p class="text-slate-500 text-sm mt-2">
                                        Your recent products will appear here.
                                    </p>

                                    <a href="{{ route('products.index') }}"
                                       class="inline-block mt-5 bg-cyan-600 text-white px-5 py-2 rounded-lg hover:bg-cyan-700">
                                        View Products
                                    </a>

                                </div>

                            @endif

                        </div>

                    </div>

                </div>

            </main>

        </div>

    </div>

</x-app-layout>
