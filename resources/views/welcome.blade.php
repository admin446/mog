@extends('layouts.app')

@section('title', '儀表板 - Music Of Game')

@section('page-header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">
            <i class="ti ti-building-store me-2 text-primary"></i> 全台分店資訊
        </h2>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards">
    @forelse($stores as $store)
        <div class="col-md-6 col-lg-4">
            <div class="card card-stacked shadow-sm h-100">
                <div class="img-responsive img-responsive-16x9 card-img-top"
                     style="background-image: url('{{ $store->image_path ? asset('storage/'.$store->image_path) : 'https://ui-avatars.com/api/?name='.urlencode($store->name).'&background=f8f9fa&color=6e7582' }}'); background-size: cover;">
                </div>

                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-2">
                        <h3 class="card-title mb-0">
                            {{ $store->name }}
                            @if($store->branch_code)
                                <span class="badge bg-blue-lt ms-2 fw-normal">{{ $store->branch_code }}</span>
                            @endif
                        </h3>
                    </div>

                    <p class="text-secondary text-sm mb-3" style="min-height: 3em; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $store->description ?: '目前尚無相關簡介。' }}
                    </p>

                    <div class="mt-auto space-y-1">
                        @if($store->address)
                            <div class="text-secondary text-sm d-flex align-items-start">
                                <i class="ti ti-map-pin me-2 mt-1"></i>
                                <span>{{ $store->address }}</span>
                            </div>
                        @endif
                        @if($store->phone)
                            <div class="text-secondary text-sm d-flex align-items-center">
                                <i class="ti ti-phone me-2"></i>
                                <span>{{ $store->phone }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card-footer bg-transparent border-0 pt-0">
                    <div class="row g-2">
                        <div class="col-6">
                            @if($store->address)
                                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($store->address) }}"
                                   target="_blank" class="btn btn-outline-secondary w-100">
                                    <i class="ti ti-map-2 me-2"></i>地圖
                                </a>
                            @endif
                        </div>
                        <div class="col-6">
                            <a href="tel:{{ $store->phone }}" class="btn btn-primary w-100">
                                <i class="ti ti-phone-call me-2"></i>聯繫
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <div class="empty">
                <div class="empty-icon"><i class="ti ti-mood-empty"></i></div>
                <p class="empty-title">目前暫無分店資訊</p>
            </div>
        </div>
    @endforelse
</div>
@endsection
