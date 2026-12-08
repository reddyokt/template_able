@extends('layouts.horizontal')

@section('title', 'Horizontal Dashboard | ' . config('app.name'))

@section('content')
@include('dashboard.partials.content')
@endsection

@push('scripts')
@include('dashboard.partials.scripts')
@endpush
