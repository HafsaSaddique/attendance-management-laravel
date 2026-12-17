@extends('layouts.app')

@section('sidebar')
  @include('partials.teacher-sidebar')
@endsection

@section('home_url'){{ route('teacher.dashboard') }}@endsection
