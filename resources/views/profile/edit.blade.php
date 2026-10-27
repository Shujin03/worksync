@extends('layouts.worksync')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Profile & Settings</h1>
        <p class="text-sm text-gray-500 mt-1">Manage your account profile information, security password, and account deletion settings.</p>
    </div>

    <!-- Update Profile Information -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <div class="max-w-xl">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <!-- Update Password -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <div class="max-w-xl">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <!-- Delete Account -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <div class="max-w-xl">
            @include('profile.partials.delete-user-form')
        </div>
    </div>

</div>
@endsection