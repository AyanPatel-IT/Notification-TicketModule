<x-layout>
  {{-- @if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif --}}
    <div class="bg-gray-50 border border-gray-200 p-10 rounded max-w-lg mx-auto mt-24">
        <header class="text-center">
            <h2 class="text-2xl font-bold uppercase mb-1">
                Update Ticket
            </h2>
            <p class="mb-4">Edit: {{ $tickets->title }}</p>
        </header>

        <form method="POST" action="/update/{{ $tickets->id }}">
            @csrf
            @method('PUT')
            <div class="mb-6">
                <label for="company" class="inline-block text-lg mb-2">Title:</label>
                <p class="border border-gray-200 rounded p-2 w-full">{{ $tickets->title }}
                </p>
            </div>

            <div class="mb-6">
                <label for="description" class="inline-block text-lg mb-2">
                    Description:
                </label>
                <textarea class="border border-gray-200 rounded p-2 w-full" name="description" rows="10"
                    placeholder="Include tasks, requirements, salary, etc" readonly>  {{ $tickets->description }}
            </textarea>
            </div>


            <div class="mb-6">
                <label for="logo" class="inline-block text-lg mb-2">
                    Screenshot:
                </label>
                <img src="{{ $tickets->ss ? asset('storage/' . $tickets->ss) : 'images/noImage.png' }}" alt="">
                {{-- <input type="file" class="border border-gray-200 rounded p-2 w-full" name="logo" /> --}}
            </div>

            <div class="mb-6">
                <label for="title" class="inline-block text-lg mb-2">Priority:</label>
                <select name="priority" id="" class="border border-gray-200 rounded p-2 w-full">
                    <option value="High" {{ $tickets->priority=='High' ? 'selected' : '' }}> High</option>
                    <option value="Medium" {{ $tickets->priority=='Medium' ? 'selected' : '' }}> Medium</option>
                    <option value="Low" {{ $tickets->priority=='Low' ? 'selected' : '' }}> Low</option>
                </select>
                @error('priority')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="title" class="inline-block text-lg mb-2">Status:</label>
                <select name="status" id="" class="border border-gray-200 rounded p-2 w-full">
                    <option value="Open" {{ $tickets->status=='Open' ? 'selected' : '' }}> Open</option>
                    <option value="Closed" {{ $tickets->status=='Closed' ? 'selected' : '' }}> Closed</option>
                    <option value="Solved" {{ $tickets->status=='Solved' ? 'selected' : '' }}> Solved</option>
                </select>
            </div>

            <div class="mb-6">
                <label for="title" class="inline-block text-lg mb-2">Assign To:</label>
                <select name="user_id" id="" class="border border-gray-200 rounded p-2 w-full">
                  <option value="" disabled selected hidden>Assign User</option>
                    @foreach ($users as $user)
                    
                  <option value="{{ $user->id }}"  {{ $tickets->user_id==$user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                  @endforeach 
                </select>
            </div>

            <div class="mb-6">
                <button type= "submit" class="bg-laravel text-white rounded py-2 px-4 hover:bg-black text-lg">
                    Save
                </button>

                <a href="dashboard.html" class="text-black ml-4">
                    Back
                </a>
            </div>
        </form>
    </div>
</x-layout>
