@extends('layouts.main')

@section('header')
@include('header.navbar')
@endsection

@section('main')


<div class=" w-full h-[92vh] flex justify-center flex-col items-center">
  
  @if ($status == 'create')
  <h4 class="m-3 text-3xl text-blue-500 font-bold">Ajouter employee</h4>
  <form class="w-[30%] shadow-[0px_10px_1px_rgba(221,_221,_221,_1),_0_10px_20px_rgba(204,_204,_204,_1)] p-6 m-4" action="{{ url('employees') }}" method="POST">
  @else
  <h4 class="m-4 text-3xl text-blue-500 font-bold">Modiffer employee</h4>
  <form class="w-[30%]" action="{{ url('employees/' .$employee->id) }}" method="POST">
  @csrf
  @method("PUT")
  @endif
      @csrf
      <div class="relative z-0 w-full mb-5 group">
          <input type="email" name="email" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none  dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " value="{{ $status == 'update' ? $employee->email :'' }}"/>
          <label for="floating_email" class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6" >Email adderss</label>
          @error('email')
            <p class="text-white bg-red-300 rounded-lg p-3 mt-2">{{ $message }}</p>
          @enderror
      </div>
      
      <div class="relative z-0 w-full mb-5 group">
            <input type="text" name="first_name" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none  dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " value="{{ $status == 'update' ? $employee->first_name :'' }}"/>
            <label for="floating_last_name" class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6" >First name</label>
            @error('first_name')
            <p class="text-white bg-red-300 rounded-lg p-3 mt-2">{{ $message }}</p>
          @enderror
      </div>
      <div class="relative z-0 w-full mb-5 group">
            <input type="text" name="last_name" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none  dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" " value="{{ $status == 'update' ? $employee->last_name : '' }}"/>
            <label for="floating_last_name" class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6" >Last name</label>
            @error('last_name')
            <p class="text-white bg-red-300 rounded-lg p-3 mt-2">{{ $message }}</p>
          @enderror
      </div>
        <div class="relative z-0 w-full mb-5 group">
            <input type="text" name="poste" class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none  dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer" placeholder=" "  value="{{ $status == 'update' ? $employee->poste :'' }}"/>
            <label for="floating_last_name" class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6" >Poste</label>
            @error('poste')
            <p class="text-white bg-red-300 rounded-lg p-3 mt-2">{{ $message }}</p>
          @enderror
      </div>
      <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
    </form>
</div>

@endsection