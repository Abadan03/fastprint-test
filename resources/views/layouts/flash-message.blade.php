@session('success')
<div id="alert-box" class="flex items-center justify-between p-4 mb-4 text-green-800 border-t-4 border-green-300 bg-green-50 shadow-md transition-opacity duration-500" role="alert">
    <div class="flex items-center">
        <svg class="    shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
        </svg>
        <div class="ms-3 text-sm font-medium">
            {{ session('success') }}
        </div>
    </div>
    
    <button type="button" onclick="closeAlert()" class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8">
        <span class="sr-only">Dismiss</span>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
        </svg>
    </button>
</div>

<script>
    // 1. Fungsi tutup manual
    function closeAlert() {
        const alert = document.getElementById('alert-box');
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500); // Tunggu animasi pudar selesai baru hapus
    }

    // 2. Fungsi otomatis hilang (3 detik)
    setTimeout(() => {
        const alert = document.getElementById('alert-box');
        if(alert) {
            closeAlert();
        }
    }, 3000); 
</script>
@endsession
      
@session('error')
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ $value }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endsession
       
@session('warning')
<div id="alert-box" class="flex items-center justify-between p-4 mb-4 text-yellow-800 border-t-4 border-yellow-300 bg-yellow-50 shadow-md transition-opacity duration-500" role="alert">
    <div class="flex items-center">
        <svg class="    shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
        </svg>
        <div class="ms-3 text-sm font-medium">
            {{ session('warning') }}
        </div>
    </div>
    
    <button type="button" onclick="closeAlert()" class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8">
        <span class="sr-only">Dismiss</span>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
        </svg>
    </button>
</div>

<script>
    // 1. Fungsi tutup manual
    function closeAlert() {
        const alert = document.getElementById('alert-box');
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500); // Tunggu animasi pudar selesai baru hapus
    }

    // 2. Fungsi otomatis hilang (3 detik)
    setTimeout(() => {
        const alert = document.getElementById('alert-box');
        if(alert) {
            closeAlert();
        }
    }, 3000); 
</script>
@endsession
       
@session('info')
<div id="alert-box" class="flex items-center justify-between p-4 mb-4 text-blue-800 border-t-4 border-blue-300 bg-blue-50 shadow-md transition-opacity duration-500" role="alert">
    <div class="flex items-center">
        <svg class="    shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
        </svg>
        <div class="ms-3 text-sm font-medium">
            {{ session('info') }}
        </div>
    </div>
    
    <button type="button" onclick="closeAlert()" class="ms-auto -mx-1.5 -my-1.5 bg-sky-50 text-sky-500 rounded-lg focus:ring-2 focus:ring-sky-400 p-1.5 hover:bg-sky-200 inline-flex items-center justify-center h-8 w-8">
        <span class="sr-only">Dismiss</span>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
        </svg>
    </button>
</div>

<script>
    // 1. Fungsi tutup manual
    function closeAlert() {
        const alert = document.getElementById('alert-box');
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500); // Tunggu animasi pudar selesai baru hapus
    }

    // 2. Fungsi otomatis hilang (3 detik)
    setTimeout(() => {
        const alert = document.getElementById('alert-box');
        if(alert) {
            closeAlert();
        }
    }, 3000); 
</script>
@endsession
      
{{-- @if ($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Please check the form below for errors</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif --}}