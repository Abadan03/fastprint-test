@php
    use Illuminate\Support\Facades\Route;
@endphp


  
<div class="d-none d-md-flex flex-column justify-content-between position-fixed vh-100 bg-white" style="width: 200px;">
  <div>
    <!-- Logo -->
    <div class="p-4 text-center" style="background-color: #F0F0F0">
      <img src="https://fastprint.co.id/cdn/shop/t/3/assets/logo.png?v=7662795151792949391761881991" alt="Logo" class="img-fluid mb-3" style="max-width: 150px;">
    </div>
    <!-- Navigation -->
    <nav class="nav flex-column">
      
    </nav>  
  </div>

  

  <!-- Bottom Settings and Logout -->
  <div class="p-4">
    <a href="#"
      class="nav-link d-flex align-items-center gap-2 text-muted">
      <i class="bi bi-gear"></i>
      <span>Settings</span>
    </a>

    {{-- <form method="POST" action="{{ route('logout') }}" class="mt-2">
      @csrf
      <button type="submit" class="btn btn-link nav-link d-flex align-items-center gap-2 text-muted p-0">
        <i class="bi bi-box-arrow-left"></i>
        <span>Logout</span>
      </button>
    </form> --}}
  </div>
</div>



