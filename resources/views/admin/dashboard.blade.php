@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Administrator Dashboard')

@section('content')
<div class="row mb-3">
  @include('partials.stat-card', ['label' => 'Students', 'value' => $students, 'icon' => 'fas fa-users', 'color' => 'text-info'])
  @include('partials.stat-card', ['label' => 'Classes', 'value' => $classes, 'icon' => 'fas fa-chalkboard', 'color' => 'text-primary'])
  @include('partials.stat-card', ['label' => 'Class Arms', 'value' => $classArms, 'icon' => 'fas fa-code-branch', 'color' => 'text-success'])
  @include('partials.stat-card', ['label' => 'Total Student Attendance', 'value' => $attendance, 'icon' => 'fas fa-calendar', 'color' => 'text-secondary'])
  @include('partials.stat-card', ['label' => 'Class Teachers', 'value' => $teachers, 'icon' => 'fas fa-chalkboard-teacher', 'color' => 'text-danger'])
  @include('partials.stat-card', ['label' => 'Session & Terms', 'value' => $sessionTerms, 'icon' => 'fas fa-calendar-alt', 'color' => 'text-warning'])
  @include('partials.stat-card', ['label' => 'Terms', 'value' => $terms, 'icon' => 'fas fa-th', 'color' => 'text-info'])
</div>
@endsection
