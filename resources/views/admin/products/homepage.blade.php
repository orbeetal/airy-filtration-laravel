<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between gap-2 items-center">
            <a
                href="{{ route('dashboard.products.index') }}"
                class="cursor-pointer text-gray-600 hover:text-gray-900"
            >
                &larr; Back to Products
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Homepage Products') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if(session('message'))
            <div
                id="session_message"
                class="text-center mb-6 md:text-xl text-green-600"
            >
                {{ session('message') }}
                <script>
                    setTimeout(() => {
                        document.getElementById('session_message')?.remove();
                    }, 3000);
                </script>
            </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 md:p-6">
                <p class="text-gray-600 mb-4">
                    Select which products appear in the homepage
                    <b>Best products order here</b> section.
                    Use order numbers to control the slide sequence.
                    If none are selected, every product will slide on the homepage.
                </p>

                <form method="POST" action="{{ route('dashboard.products.homepage.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="overflow-x-auto">
                        <table class="w-full table table-auto min-w-max">
                            <thead>
                                <tr class="*:px-3 *:py-2 bg-gray-200">
                                    <th class="text-center">Show</th>
                                    <th class="text-left">Product</th>
                                    <th class="text-left">Category</th>
                                    <th class="text-center">Order</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                <tr class="*:px-3 *:py-3 hover:bg-gray-100">
                                    <td class="text-center">
                                        <input
                                            type="checkbox"
                                            name="featured_ids[]"
                                            value="{{ $product->id }}"
                                            class="rounded border-gray-300"
                                            @checked(old('featured_ids') ? in_array($product->id, old('featured_ids', [])) : $product->is_featured)
                                        >
                                    </td>
                                    <td class="text-left">{{ $product->name }}</td>
                                    <td class="text-left">{{ $product->category->name ?? '' }}</td>
                                    <td class="text-center">
                                        <input
                                            type="number"
                                            min="0"
                                            name="featured_order[{{ $product->id }}]"
                                            value="{{ old('featured_order.' . $product->id, $product->featured_order) }}"
                                            class="w-20 p-1 border border-gray-300 rounded-md text-center"
                                        >
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-red-600 py-8">
                                        No products found.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button
                            type="submit"
                            class="px-4 py-1 border rounded-md cursor-pointer border-green-600 text-green-600 bg-white hover:text-white hover:bg-green-600"
                        >
                            Save homepage products
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
