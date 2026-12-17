{{-- A collapsible sidebar group. $id, $icon, $label, $links = [label => url] --}}
@php($open = collect($links)->contains(fn ($url) => url()->current() === $url))
<li class="nav-item {{ $open ? 'active' : '' }}">
  <a class="nav-link {{ $open ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#{{ $id }}"
    aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="{{ $id }}">
    <i class="{{ $icon }}"></i>
    <span>{{ $label }}</span>
  </a>
  <div id="{{ $id }}" class="collapse {{ $open ? 'show' : '' }}" data-parent="#accordionSidebar">
    <div class="bg-white py-2 collapse-inner rounded">
      <h6 class="collapse-header">{{ $label }}</h6>
      @foreach ($links as $text => $url)
        <a class="collapse-item {{ url()->current() === $url ? 'active' : '' }}" href="{{ $url }}">{{ $text }}</a>
      @endforeach
    </div>
  </div>
</li>
