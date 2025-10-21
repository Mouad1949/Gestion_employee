<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  @vite('resources/css/app.css')
  <title>Document</title>
</head>
<body>
  <div class="overflow-x-auto flex mx-auto max-w-[1300px] mt-22 rounded border border-gray-300 shadow-sm">
  <table class="min-w-full divide-y-2 divide-gray-200">
    <thead class="ltr:text-left rtl:text-right">
      <tr class="*:font-medium *:text-gray-900">
        <th class="px-3 py-2 whitespace-nowrap">Name</th>
        <th class="px-3 py-2 whitespace-nowrap">Email</th>
        <th class="px-3 py-2 whitespace-nowrap">Poste</th>
        <th class="px-3 py-2 whitespace-nowrap">Action</th>
      </tr>
    </thead>

    <tbody class="divide-y divide-gray-200">
      @foreach ($employe as $item)
          <tr class="*:text-gray-900 *:first:font-medium">
          <td class="px-3 py-2 whitespace-nowrap">{{ $item->name }}</td>
          <td class="px-3 py-2 whitespace-nowrap">{{ $item->email}}</td>
          <td class="px-3 py-2 whitespace-nowrap">{{ $item->poste }}</td>
          <td class="px-3 py-2 whitespace-nowrap">
          <button type="button" class="bg-blue-300 p-2 m-2 rounded-lg cursor-pointer"><i class="fa-regular fa-pen-to-square text-white"></i></button>
          <button type="button" class="bg-green-400 p-2 m-2 rounded-lg cursor-pointer"><i class="fa-regular fa-eye text-white"></i></i></button>
          <button type="button" class="bg-red-400 p-2 m-2 rounded-lg cursor-pointer"><i class="fa-solid fa-trash text-white"></i></button>
        </td>
      </tr>
      @endforeach

    </tbody>
  </table>
</div>

</body>
</html>