<x-layout>

    @include('partials._search')
    @include('partials._hero')


    <div class="lg:grid lg:grid-cols-2 gap-4 space-y-4 md:space-y-0 mx-4">
        @foreach ($tickets as $ticket)
            {{-- {{ dd($ticket->ss) }}; --}}
            <!-- Item 1 -->
            <div class="bg-gray-50 border border-gray-200 rounded p-6">
                <div class="flex">
                    <img class="hidden w-48 mr-6 md:block"
                        src="{{ $ticket->ss ? asset('storage/' . $ticket->ss) : 'images/noImage.png' }}" alt="" />
                    <div>
                        <h3 class="text-2xl font-bold">
                            <a href="/showTicket/{{ $ticket->id }}">Ticket ID : {{ $ticket->id }}</a>
                        </h3>
                        <h3 class="text-2xl font-bold">
                            <a href="/showTicket/{{ $ticket->id }}">{{ $ticket->title }}</a>
                        </h3>
                        <div class="text-xl  mb-4">{{ $ticket->description }}</div>

                        <div class="text mt-4">
                            <i class="fa-solid fa-flag"> {{ $ticket->priority }}</i>
                        </div>

                        <div class="text mt-4">
                            <i class="fa-solid fa-circle-info"> {{ $ticket->status }}</i>
                        </div>
                        <div class="text mt-4">
                            <i class="fa-solid fa-user"> {{ optional($ticket->user)->name ?? 'NA' }}</i>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    @endforeach
    <div class="mt-6 p-6">
        {{ $tickets->links() }}
    </div>
</x-layout>
