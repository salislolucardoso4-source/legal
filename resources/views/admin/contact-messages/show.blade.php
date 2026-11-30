@extends('admin.layouts.app')

@section('title', 'Consultation Matter #' . $message->id)
@section('page_title', 'Consultation Inquiry File #' . $message->id)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.contact-messages.index') }}" class="text-success text-decoration-none">Consultations</a></li>
    <li class="breadcrumb-item active">Matter #{{ $message->id }}</li>
@endsection

@section('content')
    <div class="row g-4">
        <!-- Message Details -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0 fw-bold text-dark">{{ $message->subject }}</h5>
                        <span class="text-muted small">Received on {{ $message->created_at->format('l, F d, Y - H:i:s T') }}</span>
                    </div>
                    <div>
                        @if($message->status === 'unread')
                            <span class="badge bg-danger">New Intake</span>
                        @elseif($message->status === 'read')
                            <span class="badge bg-warning text-dark">Under Review</span>
                        @else
                            <span class="badge bg-success">Replied</span>
                        @endif
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="bg-light p-3 rounded-3 mb-4 border">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="text-muted small">Inquirer Name:</div>
                                <div class="fw-bold text-dark fs-6">{{ $message->name }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-muted small">Email Address:</div>
                                <div><a href="mailto:{{ $message->email }}?subject=RE: {{ rawurlencode($message->subject) }}" class="fw-bold text-success">{{ $message->email }}</a></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-muted small">Phone / WhatsApp:</div>
                                <div class="fw-semibold text-dark">{{ $message->phone ?? 'Not provided' }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-muted small">Associated Practice Area:</div>
                                <div class="fw-semibold text-dark">{{ $message->practiceArea ? $message->practiceArea->trans('title') : 'General Consultation' }}</div>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mb-2">Matter Description & Initial Documentation Summary:</h6>
                    <div class="p-4 rounded-3 border bg-white" style="line-height: 1.8; font-size: 1.05rem; white-space: pre-line;">
                        {{ $message->message }}
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <a href="mailto:{{ $message->email }}?subject=RE: {{ rawurlencode($message->subject) }} - Genny Legal Office" class="btn btn-success fw-bold">
                            <i class="bi bi-reply-fill me-1"></i> Reply via Direct Email
                        </a>
                        @if($message->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $message->phone) }}" target="_blank" class="btn btn-outline-success">
                                <i class="bi bi-whatsapp me-1"></i> Contact via WhatsApp
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Management & Internal Notes -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-pencil-square text-success me-2"></i> Update Status & Case Notes</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.contact-messages.status', $message->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Matter Status</label>
                            <select name="status" class="form-select">
                                <option value="unread" {{ $message->status === 'unread' ? 'selected' : '' }}>New / Unread</option>
                                <option value="read" {{ $message->status === 'read' ? 'selected' : '' }}>Under Review by Partner</option>
                                <option value="replied" {{ $message->status === 'replied' ? 'selected' : '' }}>Replied / Retainer Issued</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Internal Legal Team Notes</label>
                            <textarea name="admin_notes" class="form-control" rows="5" placeholder="Confidential internal notes regarding retainer quotation, preliminary risk assessment, or lead advocate assignment...">{{ old('admin_notes', $message->admin_notes) }}</textarea>
                            <span class="text-muted small">Notes are strictly visible to firm administrators.</span>
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-bold">
                            <i class="bi bi-save me-1"></i> Save Status & Notes
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-body p-3 small text-muted">
                    <div><strong>IP Address:</strong> {{ $message->ip_address ?? '127.0.0.1' }}</div>
                    <div><strong>First Logged:</strong> {{ $message->created_at }}</div>
                    <div><strong>Last Updated:</strong> {{ $message->updated_at }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
