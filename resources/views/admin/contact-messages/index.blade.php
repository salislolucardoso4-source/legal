@extends('admin.layouts.app')

@section('title', 'Consultation Inquiries')
@section('page_title', 'Client Consultations & Case Intake')

@section('breadcrumb')
    <li class="breadcrumb-item active">Consultations</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-inbox-fill text-success me-2"></i> Client Consultation Inquiries</h5>
                <span class="text-muted small">Review incoming corporate legal inquiries, assign status, and maintain confidential matter logs.</span>
            </div>
            @if($unreadCount > 0)
                <span class="badge bg-warning text-dark px-3 py-2 fw-bold">
                    <i class="bi bi-bell-fill me-1"></i> {{ $unreadCount }} Unread Inquiries
                </span>
            @endif
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 140px;">Status</th>
                            <th>Inquirer Name & Contact</th>
                            <th>Practice Area</th>
                            <th>Case Subject</th>
                            <th>Received At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $msg)
                            <tr>
                                <td>
                                    @if($msg->status === 'unread')
                                        <span class="badge bg-danger-subtle text-danger px-2 py-1"><i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> New / Unread</span>
                                    @elseif($msg->status === 'read')
                                        <span class="badge bg-warning-subtle text-warning px-2 py-1"><i class="bi bi-clock-history me-1"></i> Under Review</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success px-2 py-1"><i class="bi bi-check-circle me-1"></i> Replied</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $msg->name }}</div>
                                    <div class="small text-muted"><i class="bi bi-envelope me-1"></i> {{ $msg->email }}</div>
                                    @if($msg->phone)
                                        <div class="small text-muted"><i class="bi bi-telephone me-1"></i> {{ $msg->phone }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($msg->practiceArea)
                                        <span class="badge bg-light text-success border border-success-subtle small">{{ $msg->practiceArea->trans('title') }}</span>
                                    @else
                                        <span class="text-muted small">General Corporate Inquiry</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ Str::limit($msg->subject, 35) }}</div>
                                    <div class="text-muted small">{{ Str::limit($msg->message, 50) }}</div>
                                </td>
                                <td class="small text-muted">
                                    {{ $msg->created_at->format('M d, Y H:i') }}
                                    <div style="font-size: 0.75rem;">({{ $msg->created_at->diffForHumans() }})</div>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.contact-messages.show', $msg->id) }}" class="btn btn-sm btn-outline-primary" title="Open Case File">
                                            <i class="bi bi-folder2-open"></i> Review
                                        </a>
                                        <form action="{{ route('admin.contact-messages.destroy', $msg->id) }}" method="POST" onsubmit="return confirm('Delete this consultation inquiry permanently?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    No consultation messages recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($messages->hasPages())
            <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
@endsection
