<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create a New Category</title>
</head>
<body class="bg-gray-100">
    <form 
    action="store"
    method="post"
    class="flex flex-col justify-center m-auto gap-4 h-screen w-[400px]"
    >
        @csrf
        <input class="border bg-gray-300 h-8 pl-2" type="text" name="name" placeholder="Name">
        <input class="border bg-gray-100 h-8 pl-2 cursor-not-allowed" disabled type="text" name="slug" placeholder="Slug">
        <textarea class="border bg-gray-300 h-22 pl-2" name="description" placeholder="Description"></textarea>
        <input class="cursor-pointer bg-[#55a1d5] ring-2 active:ring-black-900 text-white h-8" type="submit" value="Add Category">
    </form>
</body>
</html>