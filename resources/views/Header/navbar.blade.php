
  <div class="mx-auto  px-4 sm:px-6 lg:px-8 shadow-[0px_10px_1px_rgba(221,_221,_221,_1),_0_10px_20px_rgba(204,_204,_204,_1)]">
    <div class="flex h-16 items-center justify-between">
      <div class="flex-1 md:flex md:items-center md:gap-12">
        <a class="block font-bold text-teal-600" href="#">
          <span class="sr-only">Home</span>
            Gestion employees
        </a>
      </div>

      <div class="md:flex md:items-center md:gap-12">
        <nav aria-label="Global" class="hidden md:block">
          <ul class="flex items-center gap-6 text-sm">
            <li>
              <a class="text-gray-500 transition hover:text-gray-500/75" href="/employees"> List employees </a>
            </li>

            <li>
              <a class="text-gray-500 transition hover:text-gray-500/75" href="/employees/create"> Ajouter employee </a>
            </li>

            {{-- <li>
              <a class="text-gray-500 transition hover:text-gray-500/75" href="employee"> Manage departement </a>
            </li> --}}
          </ul>
        </nav>

          <div class="block md:hidden">
            <button
              class="rounded-sm bg-gray-100 p-2 text-gray-600 transition hover:text-gray-600/75"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                class="size-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2"
              >
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

