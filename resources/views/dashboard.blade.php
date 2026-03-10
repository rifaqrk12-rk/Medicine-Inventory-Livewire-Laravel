@extends('layout.layout')

@section('content')

  <h2 class="mb-4">Welcome to Medicine Dashboard</h2>
    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="card p-3">
                <div class="d-flex align-items-center">
                    <i class="bi bi-capsule fs-2 text-primary me-3"></i>
                    <div>
                        <h6>Total Purchase Medicine this Month:</h6>
                        @if ($totalpurchasemedicine)
                            <h5 class="mb-0 text-muted fw-bold ">{{ $totalpurchasemedicine }}</h5>
                        @endif
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card p-3">
                <div class="d-flex align-items-center">
                    <i class="bi bi-truck fs-2 text-success me-3"></i>
                    <div>
                        <h6>Total Supplier this Month</h6>
                        <p class="mb-0 text-muted fw-bold">{{ $totalsuppier }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card p-3">
                <div class="d-flex align-items-center">
                    <i class="bi bi-card-checklist fs-2 text-warning me-3"></i>
                    <div>
                        <h6>Total Purchase Amount this Month</h6>
                        <p class="mb-0 text-muted fw-bold">Rs {{number_format($totalpurchaseamount)}}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card p-3">
                <div class="d-flex align-items-center">
                    <i class="bi bi-gear fs-2 text-danger me-3"></i>
                    <div>
                        <h5>Settings</h5>
                        <p class="mb-0 text-muted">Manage dashboard settings</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection