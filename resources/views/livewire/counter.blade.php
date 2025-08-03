<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <h1 class="display-4 mb-4">Selamat Datang di Queue System</h1>
            <p class="lead mb-4">Aplikasi antrian modern berbasis Laravel Livewire & Bootstrap.</p>
            <a href="/dashboard" class="btn btn-primary btn-lg">Masuk Dashboard</a>
        </div>
    </div>
    {{-- <div wire:ignore>
        <button id="myBtn" class="btn btn-primary">Bootstrap Button</button>
    </div> --}}
</div>


<script>
    function bindMyBtn() {
        $('#myBtn').off('click').on('click', function(){
            alert('Button clicked!');
        });
    }

    document.addEventListener('DOMContentLoaded', bindMyBtn);
    document.addEventListener('livewire:navigated', bindMyBtn);
    document.addEventListener('livewire:update', bindMyBtn);
</script>