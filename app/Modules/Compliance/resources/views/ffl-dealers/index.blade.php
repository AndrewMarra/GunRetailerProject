@extends('compliance::layout')

@section('title', 'FFL Dealers')

@section('content')
    <h1>FFL Dealer Directory</h1>
    <p style="color:#6b7280; margin-top:-.5rem;">
        Federal Firearms License holders we transfer to. Sorting, the global search box, and the
        per-column filters below all run <strong>server-side</strong> via jQuery DataTables.
    </p>

    <div class="card">
        <table id="ffl-table" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>License #</th>
                    <th>Business</th>
                    <th>Owner</th>
                    <th>Type</th>
                    <th>City</th>
                    <th>State</th>
                    <th>Status</th>
                    <th>Expires</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th><input type="text" placeholder="Filter…"></th>
                    <th><input type="text" placeholder="Filter…"></th>
                    <th><input type="text" placeholder="Filter…"></th>
                    <th><input type="text" placeholder="Filter…"></th>
                    <th><input type="text" placeholder="Filter…"></th>
                    <th><input type="text" placeholder="Filter…"></th>
                    <th><input type="text" placeholder="Filter…"></th>
                    <th><input type="text" placeholder="Filter…"></th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection

@section('scripts')
    <script>
        $(function () {
            // Move the filter row into the header area so it sits under the column titles.
            $('#ffl-table tfoot tr').appendTo('#ffl-table thead');

            var table = $('#ffl-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: @json(route('compliance.ffl-dealers.data')),
                order: [[1, 'asc']],
                pageLength: 10,
                orderCellsTop: true,
                columns: [
                    { data: 'license_number' },
                    { data: 'business_name' },
                    { data: 'owner_name' },
                    { data: 'license_type' },
                    { data: 'city' },
                    { data: 'state' },
                    {
                        data: 'status',
                        render: function (d) {
                            return '<span class="badge badge-' + d + '">' + d + '</span>';
                        }
                    },
                    { data: 'expiration_date' },
                    {
                        data: 'actions',
                        orderable: false,
                        searchable: false,
                        render: function (url) {
                            return '<a class="link" href="' + url + '">Edit</a>';
                        }
                    }
                ],
                initComplete: function () {
                    var api = this.api();
                    // Wire each footer input (now in the header) to its column's server-side search.
                    api.columns().every(function () {
                        var column = this;
                        var input = $('input', column.header());
                        input.off('keyup change').on('keyup change', function () {
                            if (column.search() !== this.value) {
                                column.search(this.value).draw();
                            }
                        });
                        // Stop a click in the filter input from triggering a column sort.
                        input.on('click', function (e) { e.stopPropagation(); });
                    });
                }
            });
        });
    </script>
@endsection
