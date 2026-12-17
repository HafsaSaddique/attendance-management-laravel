<form method="POST" action="{{ $action }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this?')">
  @csrf
  @method('DELETE')
  <button type="submit" class="btn btn-link p-0 text-danger" title="Delete"><i class="fas fa-fw fa-trash"></i></button>
</form>
