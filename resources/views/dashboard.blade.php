<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You want to:") }}
                </div>
                <div class="p-6 text-white">
                    <a class="m-4 bg-orange-400 rounded-md w-fit px-4 py-2 cursor-pointer active:text-black" href="/product/products">See Product</a>
                    <a class="m-4 bg-orange-400 rounded-md w-fit px-4 py-2 cursor-pointer active:text-black" href="/category/categories">See Category</a>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
