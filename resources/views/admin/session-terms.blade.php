@extends('layouts.admin')

@section('title', 'Create Session and Term')
@section('heading', 'Create Session and Term')

@section('content')
<div class="card mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">{{ $editing ? 'Edit Session and Term' : 'Create Session and Term' }}</h6>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ $editing ? route('admin.session-terms.update', $editing) : route('admin.session-terms.store') }}">
      @csrf
      @if ($editing) @method('PUT') @endif
      <div class="form-group row mb-3">
        <div class="col-xl-6">
          <label class="form-control-label">Session Name<span class="text-danger ml-2">*</span></label>
          <input type="text" class="form-control" required name="session_name" placeholder="e.g. 2026/2027"
            value="{{ old('session_name', $editing?->session_name) }}">
        </div>
        <div class="col-xl-6">
          <label class="form-control-label">Term<span class="text-danger ml-2">*</span></label>
          <select required name="term_id" class="form-control mb-3">
            <option value="">--Select Term--</option>
            @foreach ($terms as $term)
              <option value="{{ $term->id }}" @selected(old('term_id', $editing?->term_id) == $term->id)>{{ $term->term_name }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <button type="submit" class="btn btn-primary">{{ $editing ? 'Update' : 'Save' }}</button>
      @if ($editing) <a href="{{ route('admin.session-terms.index') }}" class="btn btn-secondary">Cancel</a> @endif
    </form>
  </div>
</div>

<div class="card mb-4">
  <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">All Session and Term</h6></div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
      <thead class="thead-light">
        <tr><th>#</th><th>Session</th><th>Term</th><th>Status</th><th>Date Created</th><th>Activate</th><th>Edit</th><th>Delete</th></tr>
      </thead>
      <tbody>
        @foreach ($sessionTerms as $st)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $st->session_name }}</td>
            <td>{{ $st->term->term_name }}</td>
            <td>
              @if ($st->is_active)
                <span class="badge badge-success">Active</span>
              @else
                <span class="badge badge-secondary">InActive</span>
              @endif
            </td>
            <td class="text-nowrap">{{ $st->created_at?->format('Y-m-d') }}</td>
            <td>
              @unless ($st->is_active)
                <form method="POST" action="{{ route('admin.session-terms.activate', $st) }}" class="d-inline">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="btn btn-link p-0" title="Activate"><i class="fas fa-fw fa-check"></i></button>
                </form>
              @endunless
            </td>
            <td><a href="{{ route('admin.session-terms.edit', $st) }}"><i class="fas fa-fw fa-edit"></i></a></td>
            <td>@include('partials.delete-button', ['action' => route('admin.session-terms.destroy', $st)])</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
