@extends('layouts.public')

@section('title', 'Hộ sản xuất | vCraft')
@section('description', 'Khám phá những hộ sản xuất gốm trong làng Bát Tràng.')

@push('styles')
    @vite('resources/css/pages/workshops.css')
@endpush

@section('content')
    <div class="container workshop-directory">
        <header class="workshop-directory__header">
            <p class="workshop-directory__eyebrow">CON NGƯỜI & LÀNG NGHỀ</p>
            <h1>Ghé thăm những xưởng gốm</h1>
            <p>Mỗi xưởng là một câu chuyện về đôi tay, chất liệu và những người gắn bó với nghề.</p>
        </header>
        @if ($workshops->isEmpty())
            <p class="workshop-directory__empty">Chưa có hộ sản xuất được giới thiệu.</p>
        @else
            <div class="workshop-directory__grid">
                @foreach ($workshops as $workshop)
                    <x-workshop-card :workshop="$workshop" />
                @endforeach
            </div>
            <nav class="workshop-directory__pagination" aria-label="Phân trang hộ sản xuất">
                @if ($workshops->onFirstPage())<span aria-disabled="true">Trang trước</span>@else<a href="{{ $workshops->previousPageUrl() }}">Trang trước</a>@endif
                <span>Trang {{ $workshops->currentPage() }} / {{ $workshops->lastPage() }}</span>
                @if ($workshops->hasMorePages())<a href="{{ $workshops->nextPageUrl() }}">Trang sau</a>@else<span aria-disabled="true">Trang sau</span>@endif
            </nav>
        @endif
    </div>
@endsection
