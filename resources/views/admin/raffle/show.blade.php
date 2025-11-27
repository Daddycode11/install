@extends('layouts.app')

@section('header-title', __('Raffle Details'))
@section('header-subtitle', $raffle->title)

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h5>{{ __('Title') }}</h5>
                <p>{{ $raffle->title }}</p>
            </div>
            <div class="col-md-6">
                <h5>{{ __('Status') }}</h5>
                <span class="badge {{ $raffle->is_active ? 'bg-success' : 'bg-secondary' }}">
                    {{ $raffle->is_active ? __('Active') : __('Inactive') }}
                </span>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <h5>{{ __('Prize Amount') }}</h5>
                <p>{{ number_format($raffle->prize_amount, 2) }}</p>
            </div>
            <div class="col-md-6">
                <h5>{{ __('Winners Count') }}</h5>
                <p>{{ $raffle->winners_count }}</p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <h5>{{ __('End Date') }}</h5>
                <p>{{ $raffle->end_date?->format('d M, Y H:i') ?? 'N/A' }}</p>
            </div>
            <div class="col-md-6">
                <h5>{{ __('Created') }}</h5>
                <p>{{ $raffle->created_at->format('d M, Y H:i') }}</p>
            </div>
        </div>

        @if($raffle->description)
        <div class="mb-4">
            <h5>{{ __('Description') }}</h5>
            <p>{{ $raffle->description }}</p>
        </div>
        @endif

        <div class="d-flex gap-2">
            <a href="{{ route('admin.raffle.edit', $raffle->id) }}" class="btn btn-primary">{{ __('Edit') }}</a>
            <a href="{{ route('admin.raffle.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
        </div>
    </div>
</div>
@endsection