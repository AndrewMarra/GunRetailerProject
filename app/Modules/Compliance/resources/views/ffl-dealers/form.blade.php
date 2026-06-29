@extends('compliance::layout')

@php
    $isEdit = $dealer->exists;
    $method = $isEdit ? 'PUT' : 'POST';
    $action = $isEdit
        ? route('compliance.ffl-dealers.update', $dealer)
        : route('compliance.ffl-dealers.store');
    $currentStatus = old('status', $dealer->status ?? 'active');
@endphp

@section('title', $isEdit ? 'Edit FFL Dealer' : 'New FFL Dealer')

@section('content')
    <h1>{{ $isEdit ? 'Edit' : 'New' }} FFL Dealer</h1>

    @if ($errors->any())
        <div class="alert error">
            <strong>Please fix the following:</strong>
            <ul style="margin:.4rem 0 0 1rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        {{-- Every control below is constructed in PHP via spatie/laravel-html --}}
        {{ html()->modelForm($dealer, $method, $action)->open() }}

        <div class="grid">
            <div class="field">
                {{ html()->label('License #')->for('license_number') }}
                {{ html()->text('license_number')->id('license_number')->class('input')->placeholder('1-23-456-78-9A-12345')->required() }}
            </div>
            <div class="field">
                {{ html()->label('License type')->for('license_type') }}
                {{ html()->select('license_type', $licenseTypeOptions, old('license_type', $dealer->license_type))->id('license_type')->class('input') }}
            </div>

            <div class="field">
                {{ html()->label('Business name')->for('business_name') }}
                {{ html()->text('business_name')->id('business_name')->class('input')->required() }}
            </div>
            <div class="field">
                {{ html()->label('Owner name')->for('owner_name') }}
                {{ html()->text('owner_name')->id('owner_name')->class('input')->required() }}
            </div>

            <div class="field">
                {{ html()->label('Phone')->for('phone') }}
                {{ html()->text('phone')->id('phone')->class('input')->placeholder('(555) 555-5555') }}
            </div>
            <div class="field">
                {{ html()->label('Expiration date')->for('expiration_date') }}
                {{ html()->date('expiration_date')->id('expiration_date')->class('input')->required() }}
            </div>

            <div class="field">
                {{ html()->label('City')->for('city') }}
                {{ html()->text('city')->id('city')->class('input')->required() }}
            </div>
            <div class="field">
                {{ html()->label('State')->for('state') }}
                {{ html()->text('state')->id('state')->class('input')->attribute('maxlength', 2)->placeholder('TX')->required() }}
            </div>

            <div class="field full">
                <fieldset>
                    <legend>Status</legend>
                    <div class="radio-row">
                        @foreach ($statuses as $status)
                            <label>
                                {{ html()->radio('status', $currentStatus === $status, $status) }}
                                {{ ucfirst($status) }}
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            </div>

            <div class="field full check-row">
                <label>
                    {{ html()->checkbox('premises_check', old('premises_check', $dealer->premises_check), 1) }}
                    Premises inspection passed
                </label>
            </div>
        </div>

        {{ html()->submit($isEdit ? 'Update dealer' : 'Create dealer')->class('btn') }}
        <a href="{{ route('compliance.ffl-dealers.index') }}" class="btn-secondary">Cancel</a>

        {{ html()->closeModelForm() }}
    </div>
@endsection
