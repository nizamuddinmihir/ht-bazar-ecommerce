

@foreach($notifications as $notification)
    <li class="media dropdown-item {{ $notification->read_at ? 'text-muted' : 'font-bold' }}">
        <span class="success"> <i class="fa-solid fa-bell"></i> </span>
        <div class="media-body notification-body">
            <a href="#" 
            onclick="markAsRead('{{ $notification->id }}')">
                {{ $notification->data['message'] }}
            </a>
        </div>
        <span class="notify-time">{{ $notification->created_at->diffForHumans() }}</span>
    </li>
@endforeach