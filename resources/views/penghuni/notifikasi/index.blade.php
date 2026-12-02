@extends('layouts.penghuni')

@section('page-title', 'Notifikasi')
@section('page-subtitle', 'Informasi terbaru mengenai kamar dan aktivitas akun kamu')

@section('content')
<style>
    .notice-page{max-width:1100px;margin:0 auto}.notice-toolbar{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:20px;flex-wrap:wrap}.notice-summary{display:flex;align-items:center;gap:12px}.notice-summary-icon{width:48px;height:48px;display:grid;place-items:center;border-radius:15px;background:#EAF1EB;color:#24483D;font-size:21px}.notice-summary strong{display:block;color:#24332D;font-size:15px}.notice-summary span{display:block;color:#75817A;font-size:12px;margin-top:3px}.notice-action{border:1px solid #DDE7DE;background:#fff;color:#24483D;border-radius:10px;padding:10px 14px;font-size:12px;font-weight:700;cursor:pointer}.notice-action:hover{background:#EAF1EB}.notice-list{display:grid;gap:12px}.notice-card{display:flex;align-items:flex-start;gap:14px;padding:18px;background:#fff;border:1px solid #E5E9E3;border-radius:16px;box-shadow:0 8px 24px rgba(28,55,44,.045);text-decoration:none;color:inherit}.notice-card.unread{border-left:4px solid #C69B62;background:#FFFEFA}.notice-icon{width:42px;height:42px;flex:none;display:grid;place-items:center;border-radius:13px;background:#EAF1EB;color:#24483D;font-size:18px}.notice-copy{min-width:0;flex:1}.notice-copy strong{display:block;font-size:14px;color:#24332D}.notice-copy p{margin:6px 0;color:#65736B;font-size:13px;line-height:1.65;overflow-wrap:anywhere}.notice-copy small{color:#8A958E;font-size:11px}.notice-state{align-self:center;flex:none;color:#B18A52;font-size:10px;font-weight:800;letter-spacing:.5px;text-transform:uppercase}.notice-empty{padding:48px 20px;text-align:center;background:#fff;border:1px dashed #DDE5DC;border-radius:16px;color:#75817A}.notice-empty i{display:block;font-size:32px;color:#9AAA9F;margin-bottom:12px}.notice-empty strong{display:block;color:#24332D;font-size:15px;margin-bottom:5px}.notice-empty span{font-size:12px}.notice-pagination{margin-top:20px}.notice-alert{margin-bottom:16px;padding:12px 15px;border-radius:10px;background:#EAF1EB;color:#24483D;font-size:13px}
    @media(max-width:600px){.notice-card{padding:14px;gap:10px}.notice-icon{width:36px;height:36px}.notice-state{font-size:9px}.notice-toolbar{align-items:flex-start}.notice-action{width:100%}}
</style>
<div class="notice-page">
    @if(session('success'))<div class="notice-alert" role="status"><i class="bi bi-check-circle me-1"></i>{{ session('success') }}</div>@endif
    <div class="notice-toolbar">
        <div class="notice-summary">
            <div class="notice-summary-icon"><i class="bi bi-bell-fill"></i></div>
            <div><strong>{{ $unreadCount }} notifikasi belum dibaca</strong><span>Menampilkan notifikasi terbaru untuk akun kamu</span></div>
        </div>
        @if($unreadCount > 0)
            <form method="POST" action="{{ route('penghuni.notifications.read-all-page') }}">@csrf<button type="submit" class="notice-action"><i class="bi bi-check2-all me-1"></i>Tandai semua dibaca</button></form>
        @endif
    </div>

    @if($notifications->count())
        <div class="notice-list">
            @foreach($notifications as $notification)
                @php
                    $data = $notification->data ?? [];
                    $targetUrl = $data['url'] ?? route('penghuni.dashboard');
                    $icon = $data['icon'] ?? 'bi-bell';
                    if (!preg_match('/^bi-[a-z0-9-]+$/', $icon)) $icon = 'bi-bell';
                @endphp
                <div class="notice-card {{ $notification->read_at ? '' : 'unread' }}">
                    <div class="notice-icon"><i class="bi {{ $icon }}"></i></div>
                    <div class="notice-copy">
                        <strong>{{ $data['title'] ?? 'Informasi KosHaven' }}</strong>
                        <p>{{ $data['message'] ?? 'Ada informasi terbaru untuk akun kamu.' }}</p>
                        <small><i class="bi bi-clock me-1"></i>{{ $notification->created_at?->locale('id')->diffForHumans() }}</small>
                    </div>
                    @if(!$notification->read_at)
                        <form method="POST" action="{{ route('penghuni.notifications.read-page', $notification->id) }}">@csrf<button type="submit" class="notice-action">Lihat</button></form>
                    @else
                        <a href="{{ $targetUrl }}" class="notice-state">Dibaca</a>
                    @endif
                </div>
            @endforeach
        </div>
        <div class="notice-pagination">{{ $notifications->links() }}</div>
    @else
        <div class="notice-empty"><i class="bi bi-bell-slash"></i><strong>Belum ada notifikasi</strong><span>Informasi booking, pembayaran, dan tagihan akan muncul di sini.</span></div>
    @endif
</div>
@endsection
