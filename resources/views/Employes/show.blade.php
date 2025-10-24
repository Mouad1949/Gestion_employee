@extends('layouts.main')
@section('header')
@include('header.navbar')
@endsection
@section('main')
<div class="w-full h-[92vh] flex justify-center items-center">
  <div class="w-[30%] shadow-[0px_10px_1px_rgba(221,_221,_221,_1),_0_10px_20px_rgba(204,_204,_204,_1)] p-6 m-4">
    <h4 class="my-4 text-3xl text-blue-500 font-bold">Details employee</h4>
    <p class="text-2xl text-gray-800 font-medium m-3 ">First Name: <span class=" text-gray-900 font-normal">{{ $employee->first_name }}</span></p>
    <p class="text-2xl text-gray-800 font-medium m-3 ">Last Name: <span class=" text-gray-900 font-normal">{{ $employee->last_name }}</span></p>
    <p class="text-2xl text-gray-800 font-medium m-3 ">Email: <span class=" text-gray-900 font-normal">{{ $employee->email }}</span></p>
    <p class="text-2xl text-gray-800 font-medium m-3 ">Poste: <span class=" text-gray-900 font-normal">{{ $employee->poste }}</span></p>
  </div>
</div>
@endsection