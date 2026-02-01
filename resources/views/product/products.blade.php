<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products</title>
</head>
<body class="bg-gray-100">
    <nav class="flex gap-2 underline h-[60px] p-4 bg-blue-100">
        <a class="active:decoration-pink-500" href="/category/categories">Categories</a>
        <a class="active:decoration-pink-500" href="/product/products">Products</a>
    </nav>
    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-2 rounded">
            {{ session('success') }}
        </div>
    @endif
    <section class="m-4 bg-orange-400 text-white rounded-md w-fit px-4 py-2 cursor-pointer active:text-black">
        <a href="create">
            Add New Category
        </a>
    </section>
    <section class="max-w-4xl mx-auto space-y-6 p-2">
        @foreach($products as $product)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow flex justify-between items-center">
            <div class="flex">
                <div class="w-24 border mr-12">
                    <img src="{{ asset(path: "storage/$product->image_path") }}">
                </div>
                <div>
                    <div>
                        <h2 class="text-3xl font-semibold text-gray-900 mb-3">{{ $product->name }}</h2>
                        <div class="text-gray-700 line-clamp-3 flex">
                            <p class="mb-4">CATEGORY: {{ $product->category->name ?? "No Category" }}</p>
                            <p class="mb-4 before:content-['|'] before:mr-2 before:ml-2">CREATED: {{ $product->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex gap-4 text-white">
                <form action="{{ route('product.update',$product) }}" method="post" class="bg-yellow-500 p-1 rounded">
                    @csrf
                    <button class="active:text-black ring-2 cursor-pointer" type="submit">Update</button>
                </form>
                <form action="{{ route('product.destroy',$product) }}" method="post" class="bg-red-500 p-1 rounded">
                    @csrf
                    @method('DELETE')
                    <button class="active:text-black ring-2 cursor-pointer" type="submit">Delete</button>
                </form>
            </div>
        </div>
        @endforeach
    </section>
    <footer class="mt-4 flex justify-center gap-2 h-[60px] p-4 bg-blue-100">
        <p>© 2026 TifawinSouk. All rights reserved.</p>
        <a class="underline" target="_blank" href="https://github.com/yah946/TifawinSouk">TifawinSouk is Powered by Mohamed</a>
    </footer>

</body>
</html>