<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create a New Product</title>
</head>
<body class="bg-gray-100">
        @if ($errors->any())
        @foreach ($errors->all() as $error)
        <div class="bg-red-400 text-white p-4 m-2 animate-pulse duration-700">{{ $error }}</div>
        @endforeach
        @endif
    <form 
    action="store"
    method="post"
    enctype="multipart/form-data"
    class="flex flex-col justify-center mx-auto gap-4 h-screen w-[400px]"
    >
        @csrf
        <input class="border bg-gray-300 h-8 pl-2" type="text" name="name" placeholder="Name">
        <select class="border bg-gray-300 h-8 pl-2" type="text" name="category_id">
            @foreach($categories as $category)
            <option value={{ $category->id }}>{{ $category->name }}</option>
            @endforeach
        </select>
        <textarea class="border bg-gray-300 h-22 pl-2" name="description" placeholder="Description"></textarea>
        <input class="border bg-gray-300 h-8 pl-2" type="number" name="stock" placeholder="Stock">
        <input class="border bg-gray-300 h-8 pl-2" type="number" name="price" placeholder="Price">
        <input class="border bg-gray-100 h-8 pl-2 cursor-not-allowed" type="text" name="reference" placeholder="Reference" disabled>
        <label class="bg-orange-400 active:text-black text-white rounded-md w-fit px-4 py-2 cursor-pointer" for="image_path">Upload image</label>
        <input id="image_path" type="file" name="image" accept="image/*" hidden>
        <input class="cursor-pointer bg-[#55a1d5] ring-2 active:ring-black-900 text-white h-8" type="submit" value="Publish">
    </form>
</body>
</html>