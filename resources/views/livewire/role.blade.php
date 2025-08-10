<x-app-layout>
    <x-slot name="header">
        <div class="flexy-header px-4 py-3 bg-light border-bottom mb-4 d-flex align-items-center justify-content-between">
            <h2 class="mb-0 fw-bold text-dark">
                Role Management
            </h2>
            <a href="" class="btn btn-primary">
                <i class="ti ti-plus"></i> Add Role
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="card shadow-sm">
                <div class="card-header d-flex align-items-center justify-content-between">
    <h5 class="mb-0">Role List</h5>
    <a href="#" class="btn btn-primary ms-auto">
        <i class="ti ti-plus"></i> Tambah Role
    </a>
</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Role Name</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($roles)
                                    @foreach($roles as $role)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $role->name }}</td>
                                            <td>{{ $role->description }}</td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-warning"><i class="ti ti-edit"></i> Edit</a>
                                                <a href="#" class="btn btn-sm btn-danger"><i class="ti ti-trash"></i> Delete</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                                <tr>
                                    <td>2</td>
                                    <td>User</td>
                                    <td>Limited access</td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-warning"><i class="ti ti-edit"></i> Edit</a>
                                        <a href="#" class="btn btn-sm btn-danger"><i class="ti ti-trash"></i> Delete</a>
                                    </td>
                                </tr>
                                <!-- Tambahkan data lain di sini -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script>
    function initDataTable() {
        // Destroy existing instance if exists
        if ($.fn.DataTable.isDataTable('#datatable')) {
            $('#datatable').DataTable().destroy();
        }
        $('#datatable').DataTable();
    }

    document.addEventListener('livewire:load', function () {
        initDataTable();
    });

    // Re-init DataTable after Livewire DOM updates
    document.addEventListener('livewire:update', function () {
        initDataTable();
    });
</script>
@endpush