@extends('layouts.workspace')
@section('title', 'Sửa chứng nhận | vCraft')
@push('styles') @vite('resources/css/pages/workshop-profile.css') @endpush
@section('content')
<div class="profile-page profile-page--narrow"><h1>Sửa chứng nhận</h1><form class="card card__body certificate-form" method="POST" action="{{ route('artisan.certificates.update', $certificate) }}" enctype="multipart/form-data">@include('artisan.certificates._form')</form></div>
@endsection
