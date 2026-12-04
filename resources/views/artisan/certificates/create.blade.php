@extends('layouts.workspace')
@section('title', 'Thêm chứng nhận | vCraft')
@push('styles') @vite('resources/css/pages/workshop-profile.css') @endpush
@section('content')
<div class="profile-page profile-page--narrow"><h1>Thêm chứng nhận</h1><form class="card card__body certificate-form" method="POST" action="{{ route('artisan.certificates.store') }}" enctype="multipart/form-data">@include('artisan.certificates._form')</form></div>
@endsection
