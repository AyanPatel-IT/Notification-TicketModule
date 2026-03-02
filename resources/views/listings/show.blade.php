<x-layout>
    <div class="bg-gray-50 border border-gray-200 p-10 rounded">
        <div class="flex flex-col items-center justify-center text-center">
            <img class="w-48 mr-6 mb-6" src="{{ $ticket->ss ? asset('storage/' . $ticket->ss) : 'images/noImage.png' }}"
                alt="" />
            <h3 class=" text-2xl font-bold mb-4"> Ticket ID : {{ $ticket->id }}</h3>
            <h3 class=" text-2xl font-bold mb-4"> Title: {{ $ticket->title }}</h3>
            <div class="text-xl mb-2">
                <p>
                    Description: {{ $ticket->description }}
                </p>
            </div>
            {{-- <ul class="flex">
                <li class="bg-black text-white rounded-xl px-3 py-1 mr-2">
                    <a href="#">Laravel</a>
                </li>
                <li class="bg-black text-white rounded-xl px-3 py-1 mr-2">
                    <a href="#">API</a>
                </li>
                <li class="bg-black text-white rounded-xl px-3 py-1 mr-2">
                    <a href="#">Backend</a>
                </li>
                <li class="bg-black text-white rounded-xl px-3 py-1 mr-2">
                    <a href="#">Vue</a>
                </li>
            </ul> --}}
            <div class="text mt-4">
                <i class="fa-solid fa-flag"> Priority - {{ $ticket->priority }}</i>
            </div>

            <div class="text mt-4">
                <i class="fa-solid fa-circle-info"> Status - {{ $ticket->status }}</i>
            </div>
            <div class="text mt-4">
                <i class="fa-solid fa-user"> Assign To - {{ optional($ticket->user)->name ?? 'NA' }}</i>
            </div>
            <div class="border border-gray-200 w-full mb-6"></div>
            <div>
                <h3 class="text-3xl font-bold mb-4">
                    Actions
                </h3>
                <div class="text-lg space-y-6">


                    <a href="/ticket/{{ $ticket->id }}/edit"
                        class="block bg-laravel text-white mt-6 py-3 rounded-xl hover:opacity-80"><i
                            class="fa-solid fa-pencil"></i>
                        Edit</a>
                    <form action="/ticket/delete/{{ $ticket->id }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="block bg-black text-white mt-6 py-3 rounded-xl hover:opacity-80">
                            <i class="fa-solid fa-trash"></i> Delete
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-layout>
