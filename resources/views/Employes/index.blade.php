@extends('layouts.main')
@section('header')
@include('header.navbar')
@endsection
@section('main')

  
  <div class="overflow-x-auto flex mx-auto max-w-[1300px] mt-22 rounded border border-gray-300 shadow-sm mb-44">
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
      @if (!empty($employe))
        @foreach ($employe as $item)
          <tr class="*:text-gray-900 *:first:font-medium">
          <td class="px-3 py-2 whitespace-nowrap">{{ $item->first_name }}</td>
          <td class="px-3 py-2 whitespace-nowrap">{{ $item->email}}</td>
          <td class="px-3 py-2 whitespace-nowrap">{{ $item->poste }}</td>
          <td class="px-3 py-2 whitespace-nowrap flex">
          <button type="button" class="bg-blue-300 p-2 m-2 rounded-lg cursor-pointer"><a href="employees/{{ $item->id }}/edit"><i class="fa-regular fa-pen-to-square text-white"></i></a></button>
          <button type="button" class="bg-green-400 p-2 m-2 rounded-lg cursor-pointer"><a href="employees/{{ $item->id }}/show"><i class="fa-regular fa-eye text-white"></i></a></button>
          <form method="POST" action="/employees/{{ $item->id }}">    
            @csrf 
            @method('DELETE')
            <button type="submit" class="bg-red-400 p-2 m-2 rounded-lg cursor-pointer"><i class="fa-solid fa-trash text-white"></i></button>
          </form>
        </td>
      </tr>
      @endforeach
      @else <p class="">Table Vide</p>
      @endif

    </tbody>
  </table>
</div>

@endsection