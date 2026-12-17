@extends('layouts.teacher')

@section('title', 'Dashboard')
@section('heading')Class Teacher Dashboard ({{ $teacher->schoolClass->class_name }} - {{ $teacher->classArm->class_arm_name }})@endsection

@section('content')
<div class="row mb-3">
  @include('partials.stat-card', ['label' => 'Students', 'value' => $students, 'icon' => 'fas fa-users', 'color' => 'text-info'])
  @include('partials.stat-card', ['label' => 'Classes', 'value' => $classes, 'icon' => 'fas fa-chalkboard', 'color' => 'text-primary'])
  @include('partials.stat-card', ['label' => 'Class Arms', 'value' => $classArms, 'icon' => 'fas fa-code-branch', 'color' => 'text-success'])
  @include('partials.stat-card', ['label' => 'Total Student Attendance', 'value' => $attendance, 'icon' => 'fas fa-calendar-check', 'color' => 'text-warning'])
</div>
@endsection
