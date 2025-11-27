@extends('ortu.layout.ortumain')
@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-comments"></i> Pesan dengan Guru</h1>
    </div>

    <!-- Content Row -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Pesan dengan Guru</h6>
        </div>
        <div class="card-body p-0">
            <div class="row no-gutters" style="height: 600px;">
                <!-- Daftar Kontak -->
                <div class="col-md-4 border-right" style="overflow-y: auto;">
                    <div class="p-3 border-bottom bg-light">
                        <h6 class="mb-0"><i class="fas fa-chalkboard-teacher"></i> Daftar Guru</h6>
                    </div>
                    @forelse($contacts as $contact)
                        <a href="/ortu/messages?contact={{ $contact->user_id }}" 
                           class="d-block p-3 border-bottom text-decoration-none {{ $activeContact && $activeContact->user_id == $contact->user_id ? 'bg-primary text-white' : 'text-dark' }}" 
                           style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $contact->nama_lengkap }}</strong>
                                    <br><small class="{{ $activeContact && $activeContact->user_id == $contact->user_id ? 'text-white-50' : 'text-muted' }}">{{ ucfirst($contact->level) }}@if($contact->guru) - {{ $contact->guru->bidang_studi }}@endif</small>
                                    @if($contact->last_message)
                                        <br><small class="{{ $activeContact && $activeContact->user_id == $contact->user_id ? 'text-white-50' : 'text-muted' }}">{{ Str::limit($contact->last_message->message, 30) }}</small>
                                    @endif
                                </div>
                                @if($contact->unread_count > 0)
                                    <span class="badge badge-danger rounded-circle">{{ $contact->unread_count }}</span>
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="p-3 text-center text-muted">
                            <i class="fas fa-inbox fa-3x mb-2"></i>
                            <p>Belum ada kontak guru</p>
                        </div>
                    @endforelse
                </div>
                
                <!-- Area Chat -->
                <div class="col-md-8 d-flex flex-column">
                    @if($activeContact)
                        <!-- Header Chat -->
                        <div class="p-3 border-bottom bg-light">
                            <strong>{{ $activeContact->nama_lengkap }}</strong>
                            <br><small class="text-muted">{{ ucfirst($activeContact->level) }}@if($activeContact->guru) - {{ $activeContact->guru->bidang_studi }}@endif</small>
                        </div>
                        
                        <!-- Messages -->
                        <div class="flex-grow-1 p-3" style="overflow-y: auto; background-color: #f8f9fa; max-height: 400px;">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif
                            
                            @forelse($messages as $message)
                                <div class="mb-3 d-flex {{ $message->sender_id == auth()->user()->user_id ? 'justify-content-end' : 'justify-content-start' }}">
                                    <div class="{{ $message->sender_id == auth()->user()->user_id ? 'bg-primary text-white' : 'bg-white' }} p-3 rounded" style="max-width: 70%;">
                                        <p class="mb-1">{{ $message->message }}</p>
                                        <small class="{{ $message->sender_id == auth()->user()->user_id ? 'text-white-50' : 'text-muted' }}">{{ $message->created_at->format('H:i') }}</small>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted mt-5">
                                    <i class="fas fa-comments fa-3x mb-2"></i>
                                    <p>Belum ada percakapan</p>
                                </div>
                            @endforelse
                        </div>
                        
                        <!-- Input Pesan -->
                        <div class="p-3 border-top">
                            <form method="POST" action="/ortu/messages/send">
                                @csrf
                                <input type="hidden" name="receiver_id" value="{{ $activeContact->user_id }}">
                                <div class="input-group">
                                    <textarea name="message" class="form-control" rows="2" placeholder="Ketik pesan..." required></textarea>
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-paper-plane"></i> Kirim
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="text-center text-muted">
                                <i class="fas fa-comment-dots fa-4x mb-3"></i>
                                <h5>Pilih kontak untuk memulai percakapan</h5>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
