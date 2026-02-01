<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Categories</title>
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
    <table class="w-[90%] border-collapse border border-black-800 mx-auto">
        <thead>
            <th class="border border-black-600 bg-blue-100">id</th>
            <th class="border border-black-600 bg-blue-100">slug</th>
            <th class="border border-black-600 bg-blue-100">category</th>
            <th class="border border-black-600 bg-blue-100">description</th>
            <th class="border border-black-600 bg-blue-100 truncate">created at</th>
            <th class="border border-black-600 bg-blue-100">action</th>
        </thead>
        <tbody>
            @foreach($categories as $category)
                <tr class="border border-black-600 bg-blue-50">
                    <td class="border border-black-600 bg-blue-50 px-4 py-2">{{ $category->id }}</td>
                    <td class="border border-black-600 bg-blue-50 px-4 py-2">{{ $category->slug }}</td>
                    <td class="border border-black-600 bg-blue-50 px-4 py-2">{{ $category->name }}</td>
                    <td class="border border-black-600 bg-blue-50 px-4 py-2">{{ $category->description }}</td>
                    <td class="border border-black-600 bg-blue-50 px-4 py-2">{{ $category->created_at }}</td>
                    <td class="px-4 py-2 flex gap-4">
                        <form action="{{ route('category.update',$category) }}" method="post" class="bg-yellow-500 p-1 rounded">
                            @csrf
                            <button class="active:text-black text-white cursor-pointer" type="submit">Update</button>
                        </form>
                        <form action="{{ route('category.destroy',$category) }}" method="post" class="bg-red-500 p-1 rounded">
                            @csrf
                            @method('DELETE')
                            <button class="active:text-black text-white cursor-pointer" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <footer class="mt-4 flex justify-center gap-2 h-[60px] p-4 bg-blue-100">
        <p>© 2026 TifawinSouk. All rights reserved.</p>
        <a class="underline" target="_blank" href="https://github.com/yah946/TifawinSouk">TifawinSouk is Powered by Mohamed</a>
    </footer>
</body>
</html>