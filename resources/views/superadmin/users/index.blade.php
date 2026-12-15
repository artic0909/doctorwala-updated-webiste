@extends('layouts.superadmin')

@section('title', 'All Patients & Users | Doctorwala Super Admin')

@section('content')
<!-- Page Header -->
<div class="row align-items-center mb-4">
    <div class="col-md-6 mb-3 mb-md-0">
        <div class="d-flex align-items-center">
            <div class="mr-3 d-flex align-items-center justify-content-center rounded-circle" style="width: 48px; height: 48px; background: #e0f2fe; color: #0284c7;">
                <i class="fa-solid fa-users fa-xl"></i>
            </div>
            <div>
                <h3 class="font-weight-bold mb-1" style="color: var(--doc-text-main); letter-spacing: -0.3px;">Patient & User Directory</h3>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">Registered healthcare consumers, patients and app users</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 text-md-right d-flex justify-content-md-end align-items-center flex-wrap" style="gap: 10px;">
        <span class="badge badge-light border font-weight-bold px-3 py-2 shadow-xs" style="border-radius: 8px; font-size: 0.88rem; color: #0284c7;">
            <i class="fa-solid fa-heart-pulse text-danger mr-1"></i> Total Users: {{ number_format($users->total()) }}
        </span>
        <a href="{{ route('superadmin.export.user', request()->query()) }}" class="btn btn-outline-success font-weight-bold shadow-sm" style="border-radius: 8px; padding: 9px 18px;">
            <i class="fa-solid fa-file-excel mr-2"></i>Export Excel
        </a>
    </div>
</div>

<!-- Filter Bar Card -->
<div class="filter-card">
    <form action="{{ route('superadmin.super-all-user') }}" method="GET" class="row align-items-end g-2">
        <div class="col-12 col-md-5 mb-2">
            <label><i class="fa-solid fa-magnifying-glass text-primary mr-1"></i> Search Patients</label>
            <input type="search" name="search" class="form-control" placeholder="Search name, email, mobile, city, card no, member ID..." value="{{ request('search') }}">
        </div>

        <div class="col-12 col-md-2 mb-2">
            <label><i class="fa-solid fa-calendar-day text-primary mr-1"></i> From Date</label>
            <input type="date" name="from_date" class="form-control" value="{{ request('from_date', request('start_date')) }}">
        </div>

        <div class="col-12 col-md-2 mb-2">
            <label><i class="fa-solid fa-calendar-check text-primary mr-1"></i> To Date</label>
            <input type="date" name="to_date" class="form-control" value="{{ request('to_date', request('end_date')) }}">
        </div>

        <div class="col-12 col-md-3 mb-2 d-flex">
            <button type="submit" class="btn btn-primary font-weight-bold flex-fill mr-1" style="height: 42px; border-radius: 8px;">
                <i class="fa fa-filter mr-1"></i> Filter
            </button>
            @if(request('from_date') || request('to_date') || request('start_date') || request('end_date') || request('search'))
                <a href="{{ route('superadmin.super-all-user') }}" class="btn btn-light border d-flex align-items-center justify-content-center" style="height: 42px; width: 42px; border-radius: 8px;" title="Reset Filters">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            @endif
        </div>
    </form>
</div>

<!-- User Table Card -->
<div class="doc-card">
    <div class="doc-card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="doc-card-title mb-0">Registered Patients & Users</h5>
            <small class="text-muted">Showing {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} users</small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table doc-table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">SL</th>
                    <th>Actions</th>
                    <th>Reg. Date</th>
                    <th>Patient / User</th>
                    <th>Email Address</th>
                    <th>Phone / Mobile</th>
                    <th>City / Location</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                <tr>
                    <td class="font-weight-bold text-muted" style="font-size: 0.85rem;">
                        {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                    </td>

                    <td>
                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <a href="javascript:void(0)" data-target="#myViewModal{{$user->id}}" data-toggle="modal" class="btn btn-sm btn-outline-primary" title="View User Details" style="border-radius: 6px; padding: 4px 8px;">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="javascript:void(0)" data-target="#myDeleteModal{{$user->id}}" data-toggle="modal" class="btn btn-sm btn-outline-danger" title="Delete User" style="border-radius: 6px; padding: 4px 8px;">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                        </div>
                    </td>

                    <td>
                        <span class="text-dark font-weight-bold" style="font-size: 0.85rem;">
                            {{ $user->created_at ? $user->created_at->format('d M, Y') : 'N/A' }}
                        </span>
                        <br>
                        <small class="text-muted">{{ $user->created_at ? $user->created_at->format('h:i A') : '' }}</small>
                    </td>

                    <td>
                        <div class="d-flex align-items-center">
                            <div class="mr-2 d-flex align-items-center justify-content-center rounded-circle font-weight-bold" style="width: 36px; height: 36px; background: #e0f2fe; color: #0284c7; font-size: 0.85rem;">
                                {{ strtoupper(substr($user->user_name ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-weight-bold text-dark" style="font-size: 0.92rem;">
                                    {{ $user->user_name }}
                                </div>
                                <small class="text-muted">ID: #{{ $user->id }}</small>
                            </div>
                        </div>
                    </td>

                    <td>
                        @if($user->user_email)
                            <a href="mailto:{{ $user->user_email }}" class="text-dark font-weight-bold" style="font-size: 0.88rem; text-decoration: none;">
                                <i class="fa-solid fa-envelope text-primary mr-1" style="font-size: 0.8rem;"></i>
                                {{ $user->user_email }}
                            </a>
                        @else
                            <span class="text-muted small">N/A</span>
                        @endif
                    </td>

                    <td>
                        @if($user->user_mobile)
                            <a href="tel:{{ $user->user_mobile }}" class="text-dark font-weight-bold" style="font-size: 0.88rem; text-decoration: none;">
                                <i class="fa-solid fa-phone text-success mr-1" style="font-size: 0.8rem;"></i>
                                {{ $user->user_mobile }}
                            </a>
                        @else
                            <span class="text-muted small">N/A</span>
                        @endif
                    </td>

                    <td>
                        <span class="text-dark font-weight-bold" style="font-size: 0.85rem;">
                            <i class="fa-solid fa-location-dot text-danger mr-1" style="font-size: 0.8rem;"></i>
                            {{ $user->user_city ?? 'N/A' }}
                        </span>
                    </td>

                    <td>
                        <span class="badge badge-success px-2 py-1 shadow-xs" style="font-size: 0.78rem;">
                            <i class="fa-solid fa-shield-check mr-1"></i>Verified
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <div class="text-muted">
                            <i class="fa-solid fa-users-slash fa-3x mb-3 text-secondary" style="opacity: 0.4;"></i>
                            <h5>No Users Found</h5>
                            <p class="small mb-0">No registered patients or users match your selected date filter.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    <div class="table-pagination-footer">
        <div class="text-muted small mb-2 mb-md-0 font-weight-bold">
            Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} users
        </div>
        <div>
            {{ $users->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

<!-- View User Details Modals -->
@foreach ($users as $user)
<div class="modal fade" id="myViewModal{{$user->id}}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <!-- Modal Header -->
            <div class="modal-header border-0 py-3 px-4" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #fff;">
                <div class="d-flex align-items-center">
                    @if(!empty($user->image))
                        <img src="{{ asset('storage/' . ltrim($user->image, '/')) }}" alt="{{ $user->user_name }}" class="rounded-circle mr-3 border border-white" style="width: 52px; height: 52px; object-fit: cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="mr-3 align-items-center justify-content-center rounded-circle font-weight-bold" style="display: none; width: 52px; height: 52px; background: rgba(255,255,255,0.2); color: #fff; font-size: 1.2rem;">
                            {{ strtoupper(substr($user->user_name ?? 'U', 0, 1)) }}
                        </div>
                    @else
                        <div class="mr-3 d-flex align-items-center justify-content-center rounded-circle font-weight-bold" style="width: 52px; height: 52px; background: rgba(255,255,255,0.2); color: #fff; font-size: 1.2rem;">
                            {{ strtoupper(substr($user->user_name ?? 'U', 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0">{{ $user->user_name ?? 'N/A' }}</h5>
                        <small style="opacity: 0.9;">
                            User ID: #{{ $user->id }}
                            @if($user->created_at)
                                &bull; Registered {{ $user->created_at->format('d M, Y h:i A') }}
                            @endif
                        </small>
                    </div>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.9;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4" style="background: #f8fafc;">
                <!-- Highlighted Medical Card & Member ID -->
                <div class="row mb-3">
                    <div class="col-md-6 mb-2 mb-md-0">
                        <div class="p-3 bg-white border shadow-xs h-100" style="border-radius: 12px; border-left: 4px solid #0284c7 !important;">
                            <div class="text-muted text-uppercase font-weight-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                <i class="fa-solid fa-id-card text-primary mr-1"></i> Medical Card Number
                            </div>
                            <div class="font-weight-bold text-dark mt-1" style="font-size: 1.05rem; letter-spacing: 0.3px;">
                                {{ $user->medical_card_no ?: 'Not Assigned' }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-white border shadow-xs h-100" style="border-radius: 12px; border-left: 4px solid #0d9488 !important;">
                            <div class="text-muted text-uppercase font-weight-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                <i class="fa-solid fa-hashtag text-success mr-1"></i> Member ID
                            </div>
                            <div class="font-weight-bold text-dark mt-1" style="font-size: 1.05rem; letter-spacing: 0.3px;">
                                {{ $user->memberid ?: 'Not Assigned' }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Personal & Contact Information -->
                <div class="card border-0 shadow-xs mb-3" style="border-radius: 12px;">
                    <div class="card-header bg-white border-bottom py-2 px-3">
                        <span class="font-weight-bold text-dark" style="font-size: 0.88rem;">
                            <i class="fa-solid fa-address-card text-primary mr-1"></i> Personal & Contact Information
                        </span>
                    </div>
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-sm-6 mb-3">
                                <small class="text-muted d-block font-weight-bold">Full Name</small>
                                <span class="text-dark font-weight-bold">{{ $user->user_name ?: 'N/A' }}</span>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <small class="text-muted d-block font-weight-bold">Mobile Number</small>
                                @if($user->user_mobile)
                                    <a href="tel:{{ $user->user_mobile }}" class="text-dark font-weight-bold" style="text-decoration: none;">
                                        <i class="fa-solid fa-phone text-success mr-1" style="font-size: 0.78rem;"></i>{{ $user->user_mobile }}
                                    </a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </div>
                            <div class="col-sm-6 mb-3">
                                <small class="text-muted d-block font-weight-bold">Email Address</small>
                                @if($user->user_email)
                                    <a href="mailto:{{ $user->user_email }}" class="text-dark font-weight-bold" style="text-decoration: none;">
                                        <i class="fa-solid fa-envelope text-primary mr-1" style="font-size: 0.78rem;"></i>{{ $user->user_email }}
                                    </a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </div>
                            <div class="col-sm-6 mb-3">
                                <small class="text-muted d-block font-weight-bold">Emergency Contact</small>
                                <span class="text-dark font-weight-bold">{{ $user->emergency_contact ?: 'N/A' }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block font-weight-bold">Date of Birth</small>
                                <span class="text-dark font-weight-bold">{{ $user->dob ?: 'N/A' }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block font-weight-bold">Gender</small>
                                <span class="text-dark font-weight-bold text-capitalize">{{ $user->gender ?: 'N/A' }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block font-weight-bold">City</small>
                                <span class="text-dark font-weight-bold">{{ $user->user_city ?: 'N/A' }}</span>
                            </div>
                            <div class="col-12">
                                <small class="text-muted d-block font-weight-bold">Address</small>
                                <span class="text-dark font-weight-bold">{{ $user->address ?: 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Health & Medical Details -->
                <div class="card border-0 shadow-xs mb-3" style="border-radius: 12px;">
                    <div class="card-header bg-white border-bottom py-2 px-3">
                        <span class="font-weight-bold text-dark" style="font-size: 0.88rem;">
                            <i class="fa-solid fa-notes-medical text-danger mr-1"></i> Health & Medical Profile
                        </span>
                    </div>
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block font-weight-bold">Blood Group</small>
                                @if($user->blood_group)
                                    <span class="badge badge-danger px-2 py-1" style="font-size: 0.82rem;">{{ $user->blood_group }}</span>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block font-weight-bold">Height</small>
                                <span class="text-dark font-weight-bold">{{ $user->height ?: 'N/A' }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block font-weight-bold">Weight</small>
                                <span class="text-dark font-weight-bold">{{ $user->weight ?: 'N/A' }}</span>
                            </div>
                            <div class="col-sm-6 mb-2 mb-sm-0">
                                <small class="text-muted d-block font-weight-bold">Allergies</small>
                                <span class="text-dark font-weight-bold">{{ $user->allergies ?: 'None / N/A' }}</span>
                            </div>
                            <div class="col-sm-6">
                                <small class="text-muted d-block font-weight-bold">Chronic Conditions</small>
                                <span class="text-dark font-weight-bold">{{ $user->chronic_conditions ?: 'None / N/A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Referral & Account Metadata -->
                <div class="card border-0 shadow-xs" style="border-radius: 12px;">
                    <div class="card-header bg-white border-bottom py-2 px-3">
                        <span class="font-weight-bold text-dark" style="font-size: 0.88rem;">
                            <i class="fa-solid fa-circle-info text-info mr-1"></i> Account & Referral Info
                        </span>
                    </div>
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-sm-6 mb-3">
                                <small class="text-muted d-block font-weight-bold">Assigned EP</small>
                                @if($user->ep)
                                    <span class="text-dark font-weight-bold">{{ $user->ep->name }} @if($user->ep->code)<span class="text-muted small">({{ $user->ep->code }})</span>@endif</span>
                                @elseif($user->ep_id)
                                    <span class="text-dark font-weight-bold">EP #{{ $user->ep_id }}</span>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </div>
                            <div class="col-sm-6 mb-3">
                                <small class="text-muted d-block font-weight-bold">Assigned GP</small>
                                @if($user->gp)
                                    <span class="text-dark font-weight-bold">{{ $user->gp->name }} @if($user->gp->code)<span class="text-muted small">({{ $user->gp->code }})</span>@endif</span>
                                @elseif($user->gp_id)
                                    <span class="text-dark font-weight-bold">GP #{{ $user->gp_id }}</span>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </div>
                            <div class="col-sm-6 mb-2 mb-sm-0">
                                <small class="text-muted d-block font-weight-bold">Registered At</small>
                                <span class="text-dark font-weight-bold">{{ $user->created_at ? $user->created_at->format('d M, Y h:i A') : 'N/A' }}</span>
                            </div>
                            <div class="col-sm-6">
                                <small class="text-muted d-block font-weight-bold">Last Updated</small>
                                <span class="text-dark font-weight-bold">{{ $user->updated_at ? $user->updated_at->format('d M, Y h:i A') : 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer bg-white border-top py-2 px-4">
                <button type="button" class="btn btn-secondary font-weight-bold px-4" data-dismiss="modal" style="border-radius: 8px;">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach

<!-- Delete Modals -->
@foreach ($users as $user)
<div class="modal fade" id="myDeleteModal{{$user->id}}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 420px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">
            <form action="{{route('superadmin.super-all-user.delete', $user->id)}}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body text-center p-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; background: #fee2e2; color: #dc2626;">
                        <i class="fa-solid fa-trash-can fa-2x"></i>
                    </div>
                    <h5 class="font-weight-bold text-dark mb-2">Delete User Account?</h5>
                    <p class="text-muted small mb-1">Are you sure you want to delete <strong>{{ $user->user_name }}</strong> ({{ $user->user_mobile }})?</p>
                    <p class="text-danger small mb-0 font-weight-bold">This will remove their patient record and history permanently.</p>
                </div>
                <div class="modal-footer bg-light border-0 py-3 justify-content-center">
                    <button type="button" class="btn btn-secondary font-weight-bold px-4" data-dismiss="modal" style="border-radius: 8px;">Cancel</button>
                    <button type="submit" class="btn btn-danger font-weight-bold px-4" style="border-radius: 8px;">Confirm Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection
