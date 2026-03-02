<x-layout>
    <div class="bg-gray-50 border border-gray-200 p-10 rounded max-w-lg mx-auto mt-24">
        <header class="text-center">
            <h2 class="text-2xl font-bold uppercase mb-1">
                Raise a ticket
            </h2>
            <p class="mb-4">Raise a ticket to solve issue</p>
        </header>

        <form action="/storeTicket" method="POST" enctype="multipart/form-data">
          @csrf
            <div class="mb-6">
                <label for="title" class="inline-block text-lg mb-2">Title</label>
                <input type="text" class="border border-gray-200 rounded p-2 w-full" name="title" />
                 @error('title')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
              @enderror
              </div>

            <div class="mb-6">
                <label for="description" class="inline-block text-lg mb-2">
                    Description
                </label>
                <textarea class="border border-gray-200 rounded p-2 w-full" name="description" rows="10"
                    placeholder="Include tasks, requirements, salary, etc"></textarea>
                  @error('description')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
              @enderror
                  </div>

            <div class="mb-6">
                <label for="ss" class="inline-block text-lg mb-2">
                    Screenshot
                </label>
                <input type="file" class="border border-gray-200 rounded p-2 w-full" name="ss" />
            </div>



            <div class="mb-6">
                <button class="bg-laravel text-white rounded py-2 px-4 hover:bg-black" type="submit">
                    Create Ticket
                </button>

                <a href="/" class="text-black ml-4"> Back </a>
            </div>
        </form>
    </div>
</x-layout>
