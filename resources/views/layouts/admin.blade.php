@extends('layouts.app')

@section('sidebar')
  @include('partials.admin-sidebar')
@endsection

@section('home_url'){{ route('admin.dashboard') }}@endsection
