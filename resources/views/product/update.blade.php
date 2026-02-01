<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Update a Product</title>
</head>
<body class="bg-gray-100">
        @if ($errors->any())
        @foreach ($errors->all() as $error)
        <div class="bg-red-400 text-white p-4 m-2 animate-pulse duration-700">{{ $error }}</div>
        @endforeach
        @endif
    <form 
    action="{{ route('product.update', $product) }}"
    method="post"
    enctype="multipart/form-data"
    class="flex flex-col justify-center m-auto gap-4 h-screen w-[400px] overflow-auto"
    >
        @csrf
        @method('PATCH')
        <input class="border bg-gray-300 h-8 pl-2" type="text" name="name" placeholder="Name" value="{{ $product->name }}">
        <select class="border bg-gray-300 h-8 pl-2" type="text" name="category_id">
            @foreach($categories as $category)
            <option value={{ $category->id }}>{{ $category->name }}</option>
            @endforeach
        </select>
        <textarea class="border bg-gray-300 h-22 pl-2" name="description" placeholder="Description">{{$product->description}}</textarea>
        <input class="border bg-gray-300 h-8 pl-2" type="number" name="stock" placeholder="Stock" value="{{ $product->stock }}">
        <input class="border bg-gray-300 h-8 pl-2" type="number" name="price" placeholder="Price" value="{{ $product->price }}">
        <input class="border bg-gray-300 h-8 pl-2 cursor-not-allowed" type="text" name="reference" placeholder="Reference" disabled value="{{ $product->reference }}">
        <img class="w-12" src="{{ asset(path: "storage/$product->image_path") }}" alt="current image">
        <label class="bg-orange-400 active:text-black text-white rounded-md w-fit px-4 py-2 cursor-pointer" for="image">Upload image</label>
        <input id="image" type="file" name="image_path" accept="image/*" hidden>
        <input type="text" name="current_image" value="{{ $product->image_path }}" hidden>
        <div class="flex justify-around p-2 gap-4 text-white">
            <input class="bg-[#7D9B9F] cursor-pointer h-8 w-full ring-2 active:ring-black-900" type="submit" value="Previous">
            <input class="bg-[#55a1d5] cursor-pointer h-8 w-full ring-2 active:ring-black-900" type="submit" value="Update">
        </div>
    </form>
</body>
</html>