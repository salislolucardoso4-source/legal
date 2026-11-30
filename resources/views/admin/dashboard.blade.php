@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')
@section('page_title', 'Administrative Overview')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
    @if(($unreadIntakeCount ?? 0) > 0)
        <!-- Urgent Case Intake Notification Banner -->
        <div class="alert bg-white border border-danger-subtle shadow-sm rounded-3 p-3 mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                    <i class="bi bi-bell-fill fs-5"></i>
                </div>
                <div>
                    <h6 class="mb-1 fw-bold text-dark d-flex align-items-center gap-2">
                        <span>New Client Consultations & Case Intake</span>
                        <span class="badge bg-danger rounded-pill">{{ $unreadIntakeCount }} Pending Review</span>
                    </h6>
                    <p class="mb-0 text-muted small">New inquiries from prospective clients have been submitted and require immediate legal review.</p>
                </div>
            </div>
            <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-sm btn-danger px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-inbox-fill"></i> Review Case Intake
            </a>
        </div>
    @endif

    <!-- 1. Stats Counter Cards -->
    <div class="row g-2 g-md-3 mb-4">
        <div class="col-xl-3 col-lg-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-2 p-sm-3 d-flex align-items-center">
                    <div class="rounded-3 bg-success-subtle text-success p-2 p-sm-3 me-2 me-sm-3 flex-shrink-0">
                        <i class="bi bi-images fs-4 fs-sm-3"></i>
                    </div>
                    <div>
                        <div class="fs-5 fs-sm-4 fw-bold text-dark">{{ $stats['sliders_count'] }}</div>
                        <div class="text-muted small fw-semibold" style="font-size: 0.75rem;">Hero Slides</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-2 p-sm-3 d-flex align-items-center">
                    <div class="rounded-3 bg-primary-subtle text-primary p-2 p-sm-3 me-2 me-sm-3 flex-shrink-0">
                        <i class="bi bi-briefcase fs-4 fs-sm-3"></i>
                    </div>
                    <div>
                        <div class="fs-5 fs-sm-4 fw-bold text-dark">{{ $stats['practice_areas_count'] }}</div>
                        <div class="text-muted small fw-semibold" style="font-size: 0.75rem;">Practice Areas</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-2 p-sm-3 d-flex align-items-center">
                    <div class="rounded-3 bg-info-subtle text-info p-2 p-sm-3 me-2 me-sm-3 flex-shrink-0">
                        <i class="bi bi-journal-text fs-4 fs-sm-3"></i>
                    </div>
                    <div>
                        <div class="fs-5 fs-sm-4 fw-bold text-dark">{{ $stats['articles_count'] }}</div>
                        <div class="text-muted small fw-semibold" style="font-size: 0.75rem;">Articles & Blog</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-2 p-sm-3 d-flex align-items-center">
                    <div class="rounded-3 bg-purple-subtle text-purple p-2 p-sm-3 me-2 me-sm-3 flex-shrink-0" style="background-color: #f3e8ff; color: #7e22ce;">
                        <i class="bi bi-tags fs-4 fs-sm-3"></i>
                    </div>
                    <div>
                        <div class="fs-5 fs-sm-4 fw-bold text-dark">{{ $stats['blog_categories_count'] ?? 0 }}</div>
                        <div class="text-muted small fw-semibold" style="font-size: 0.75rem;">Blog Categories</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-2 p-sm-3 d-flex align-items-center">
                    <div class="rounded-3 bg-warning-subtle text-warning p-2 p-sm-3 me-2 me-sm-3 flex-shrink-0">
                        <i class="bi bi-chat-square-quote fs-4 fs-sm-3"></i>
                    </div>
                    <div>
                        <div class="fs-5 fs-sm-4 fw-bold text-dark">{{ $stats['testimonials_count'] ?? 0 }}</div>
                        <div class="text-muted small fw-semibold" style="font-size: 0.75rem;">Testimonials</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-2 p-sm-3 d-flex align-items-center">
                    <div class="rounded-3 bg-success-subtle text-success p-2 p-sm-3 me-2 me-sm-3 flex-shrink-0">
                        <i class="bi bi-handshake fs-4 fs-sm-3"></i>
                    </div>
                    <div>
                        <div class="fs-5 fs-sm-4 fw-bold text-dark">{{ $stats['partners_count'] ?? 0 }}</div>
                        <div class="text-muted small fw-semibold" style="font-size: 0.75rem;">Partners & Clients</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-2 p-sm-3 d-flex align-items-center">
                    <div class="rounded-3 bg-secondary-subtle text-secondary p-2 p-sm-3 me-2 me-sm-3 flex-shrink-0">
                        <i class="bi bi-people fs-4 fs-sm-3"></i>
                    </div>
                    <div>
                        <div class="fs-5 fs-sm-4 fw-bold text-dark">{{ $stats['team_members_count'] }}</div>
                        <div class="text-muted small fw-semibold" style="font-size: 0.75rem;">Advocates & Team</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-sm-6 col-6">
            <div class="card border-0 shadow-sm rounded-3 h-100 bg-white">
                <div class="card-body p-2 p-sm-3 d-flex align-items-center">
                    <div class="rounded-3 bg-danger-subtle text-danger p-2 p-sm-3 me-2 me-sm-3 flex-shrink-0">
                        <i class="bi bi-envelope-exclamation fs-4 fs-sm-3"></i>
                    </div>
                    <div>
                        <div class="fs-5 fs-sm-4 fw-bold text-dark">{{ $stats['unread_messages_count'] }}</div>
                        <div class="text-muted small fw-semibold" style="font-size: 0.75rem;">Unread Intake</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Main Content Split -->
    <div class="row g-4">
        <!-- Recent Consultations -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="bi bi-inbox-fill text-success me-2"></i> Recent Consultation Requests
                    </h5>
                    <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-sm btn-outline-success">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Client / Inquirer</th>
                                    <th>Subject & Matter</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentMessages as $msg)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $msg->name }}</div>
                                            <div class="text-muted small">{{ $msg->email }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ Str::limit($msg->subject, 35) }}</div>
                                            <div class="text-muted small">{{ Str::limit($msg->message, 45) }}</div>
                                        </td>
                                        <td>
                                            @if($msg->status === 'unread')
                                                <span class="badge bg-danger-subtle text-danger">New / Unread</span>
                                            @elseif($msg->status === 'read')
                                                <span class="badge bg-warning-subtle text-warning">Under Review</span>
                                            @else
                                                <span class="badge bg-success-subtle text-success">Replied</span>
                                            @endif
                                        </td>
                                        <td class="small text-muted">
                                            {{ $msg->created_at->diffForHumans() }}
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.contact-messages.show', $msg->id) }}" class="btn btn-sm btn-light border">
                                                <i class="bi bi-eye"></i> Details
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                            No consultation requests yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Status -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-lightning-charge-fill text-warning me-2"></i> Quick Actions</h5>
                </div>
                <div class="card-body p-3 d-flex flex-column gap-2">
                    <a href="{{ route('admin.sliders.create') }}" class="btn btn-outline-success text-start d-flex align-items-center justify-content-between p-2">
                        <span><i class="bi bi-plus-circle me-2"></i> Add Revolution Hero Slide</span>
                        <i class="bi bi-chevron-right small text-muted"></i>
                    </a>
                    <a href="{{ route('admin.pages.create') }}" class="btn btn-outline-success text-start d-flex align-items-center justify-content-between p-2">
                        <span><i class="bi bi-file-earmark-plus me-2"></i> Create Dynamic Page</span>
                        <i class="bi bi-chevron-right small text-muted"></i>
                    </a>
                    <a href="{{ route('admin.menus.create') }}" class="btn btn-outline-success text-start d-flex align-items-center justify-content-between p-2">
                        <span><i class="bi bi-menu-button-wide me-2"></i> Add Navigation Menu Item</span>
                        <i class="bi bi-chevron-right small text-muted"></i>
                    </a>
                    <a href="{{ route('admin.practice-areas.create') }}" class="btn btn-outline-success text-start d-flex align-items-center justify-content-between p-2">
                        <span><i class="bi bi-briefcase me-2"></i> Add Practice Area</span>
                        <i class="bi bi-chevron-right small text-muted"></i>
                    </a>
                    <a href="{{ route('admin.articles.create') }}" class="btn btn-outline-success text-start d-flex align-items-center justify-content-between p-2">
                        <span><i class="bi bi-journal-plus me-2"></i> Publish Legal Article</span>
                        <i class="bi bi-chevron-right small text-muted"></i>
                    </a>
                </div>
            </div>

            <!-- Multi-Language Engine Status -->
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-translate text-success me-2"></i> Translation Engine</h5>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="small fw-semibold text-muted">Default Locale:</span>
                        <span class="badge bg-success">English (en)</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="small fw-semibold text-muted">Secondary Locales:</span>
                        <span class="small fw-bold">ID &bull; PT &bull; TET</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="small fw-semibold text-muted">Google API Key:</span>
                        @if(config('services.google_translate.api_key'))
                            <span class="badge bg-success-subtle text-success">Configured</span>
                        @else
                            <span class="badge bg-warning-subtle text-dark">Fallback Engine Ready</span>
                        @endif
                    </div>
                    <div class="border-top pt-3 text-center">
                        <a href="{{ route('admin.settings.index') }}" class="btn btn-sm btn-outline-secondary w-100">
                            Configure Google Translate API Key
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
