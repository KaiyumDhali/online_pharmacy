<x-default-layout>
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
            <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Prescription &amp; Controlled Drug Register</h1>
            <a href="{{ route('pharmacy.dashboard') }}" class="btn btn-sm btn-light-primary">Pharmacy Dashboard</a>
        </div>
    </div>
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <div class="card-title">
                        <input type="text" id="pharmacy_search" autocomplete="off"
                            class="form-control form-control-solid w-300px p-2" placeholder="Search..." />
                    </div>
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-3">
                        <select id="f_controlled" class="form-select form-select-sm form-select-solid w-200px pharmacy-filter">
                            <option value="">All prescriptions</option>
                            <option value="1">Controlled drugs only</option>
                        </select>
                        <input type="date" id="f_from" class="form-control form-control-sm form-control-solid w-150px pharmacy-filter">
                        <input type="date" id="f_to" class="form-control form-control-sm form-control-solid w-150px pharmacy-filter">
                    </div>
                </div>
                <div class="card-body pt-0">
                    <table class="table table-bordered align-middle table-row-dashed fs-6 gy-3" id="pharmacy_table">
                        <thead class="bg-gray-200">
                            <tr class="text-start fw-bold fs-7 text-uppercase gs-0">
                                <th>Date</th>
                                <th>Invoice</th>
                                <th>Type</th>
                                <th>Patient</th>
                                <th>Age</th>
                                <th>Doctor</th>
                                <th>Doctor Reg. No</th>
                                <th>Rx No</th>
                                <th>Done by</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-600"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var table = $('#pharmacy_table').DataTable({
            processing: true,
            serverSide: true,
            searchDelay: 400,
            pageLength: 25,
            lengthMenu: [25, 50, 100],
            dom: 'rtip',
            order: [[0, 'desc']],
            ajax: {
                url: "{{ route('pharmacy.prescriptions_data') }}",
                data: function (d) { d.controlled = $('#f_controlled').val(); d.from = $('#f_from').val(); d.to = $('#f_to').val(); }
            },
            columns: [
                {data: 'prescription_date', name: 'prescription_date'},
                {data: 'invoice_no', name: 'invoice_no'},
                {data: 'has_controlled_drug', name: 'has_controlled_drug'},
                {data: 'patient_name', name: 'patient_name', defaultContent: ''},
                {data: 'patient_age', name: 'patient_age', defaultContent: ''},
                {data: 'doctor_name', name: 'doctor_name', defaultContent: ''},
                {data: 'doctor_reg_no', name: 'doctor_reg_no', defaultContent: ''},
                {data: 'prescription_no', name: 'prescription_no', defaultContent: ''},
                {data: 'done_by', name: 'done_by', defaultContent: ''}
            ]
        });
        var timer;
        $('#pharmacy_search').on('keyup', function () {
            clearTimeout(timer);
            var v = this.value;
            timer = setTimeout(function () { table.search(v).draw(); }, 400);
        });
        $('.pharmacy-filter').on('change', function () { table.draw(); });
    });
</script>
