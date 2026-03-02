<x-layout>
    <div class="d-flex align-items-center mb-4">
        <h2 class="mb-0 fw-bold ms-5"><b>Notification Panel</b></h2>
        {{-- <span class="badge bg-primary ms-3">3 Unread</span> --}}
    </div>

    <div class="row g-3">
         <form action="/notification/markAllRead" method="post">
                            @csrf
                            @method('PUT')
                            {{-- <a href="/delete/{{ $noti->id }}" class="btn btn-danger float-right me-2">Delete</a> --}}
                            <button class="btn btn-warning float-right me-2 ">Mark All As Read</button>
                        </form>
        {{-- Single Notification Card --}}
        <div class="col-12">
        
            @forelse ($notis as $noti)
                <div class="card border-start  border-4 shadow-sm mx-5 my-5 {{ $noti->is_read ? 'border-secondary opacity-50' : 'border-primary' }}"
                    >
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2 ">
                            <span class="  {{ $noti->is_read ? 'badge bg-secondary' : 'badge bg-primary' }}">Assigned User: {{ $noti->user->name }}</span>
                            {{-- <small class="text-muted">2 mins ago</small> --}}
                        </div>
                        <h5 class="card-title fw-semibold">{{ $noti->title }}</h5>
                        <p class="card-text text-muted mb-0">{{ $noti->message }}</p>
                        <form action="/notification/markRead/{{ $noti->id }}" method="post">
                            @csrf
                            @method('PUT')
                            {{-- <a href="/delete/{{ $noti->id }}" class="btn btn-danger float-right me-2">Delete</a> --}}
                            <button class="btn btn-warning float-right me-2 ">Mark as read</button>
                        </form>
                        {{-- <a href="/notification/markRead/{{ $noti->id }}" class="btn btn-warning float-right ">Mark as read</a> --}}
                        <form action="/notification/delete/{{ $noti->id }}" method="post">
                            @csrf
                            @method('DELETE')
                            {{-- <a href="/delete/{{ $noti->id }}" class="btn btn-danger float-right me-2">Delete</a> --}}
                            <button class="btn btn-danger float-right me-2">Delete</button>
                        </form>
                    </div>
                </div>
                @empty
                <p class="text-center text-muted mt-5 ">No notifications</p>
            @endforelse
        </div>
    </div>
</x-layout>
