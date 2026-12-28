@extends('admin.layouts.app')

@section('title', 'Contact Messages')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1 class="m-0">
        <i class="fas fa-envelope mr-2"></i>
        Contact Messages
    </h1>

    <span class="badge badge-info p-2">
        Messages Management
    </span>
</div>
@stop

@section('content')

{{-- Summary Cards --}}
<div class="row">

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3 id="countNew">{{ $statusCounts['new'] ?? 0 }}</h3>
                <p>New Messages</p>
            </div>
            <div class="icon">
                <i class="fas fa-envelope"></i>
            </div>
            <span class="small-box-footer">
                Awaiting review
            </span>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3 id="countRead">{{ $statusCounts['read'] ?? 0 }}</h3>
                <p>Read Messages</p>
            </div>
            <div class="icon">
                <i class="fas fa-envelope-open"></i>
            </div>
            <span class="small-box-footer">
                Reviewed messages
            </span>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3 id="countReplied">{{ $statusCounts['replied'] ?? 0 }}</h3>
                <p>Replied Messages</p>
            </div>
            <div class="icon">
                <i class="fas fa-reply"></i>
            </div>
            <span class="small-box-footer">
                Responses completed
            </span>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3 id="countArchived">{{ $statusCounts['archived'] ?? 0 }}</h3>
                <p>Archived Messages</p>
            </div>
            <div class="icon">
                <i class="fas fa-archive"></i>
            </div>
            <span class="small-box-footer">
                Stored messages
            </span>
        </div>
    </div>

</div>


{{-- Messages Table --}}
<div class="card card-outline card-primary">

    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-inbox mr-1"></i>
            All Contact Messages
        </h3>
    </div>

    <div class="card-body">

        <table id="contactMessagesTable"
            class="table table-bordered table-striped table-hover">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Received At</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody></tbody>

        </table>

    </div>
</div>

{{-- Message Details Modal --}}
<div class="modal fade" id="messageDetailsModal"
    tabindex="-1" role="dialog"
    aria-labelledby="messageDetailsTitle" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="messageDetailsTitle">
                    Message Details
                </h5>

                
            </div>

            <div class="modal-body">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Name:</strong>
                        <div id="detailName">-</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Email:</strong>
                        <div id="detailEmail">-</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Phone:</strong>
                        <div id="detailPhone">-</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Status:</strong>
                        <div id="detailStatus">-</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Subject:</strong>
                        <div id="detailSubject">-</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <strong>Received At:</strong>
                        <div id="detailDate">-</div>
                    </div>

                    <div class="col-12">
                        <strong>Message:</strong>
                        <div id="detailMessage" class="mt-2"></div>
                    </div>
                </div>

            </div>

            <div class="modal-footer">
               <!-- paragraph for info -->
                <p class="text-muted small">
                  Touch anywhere outside this modal to close it.
                </p>

               
            </div>

        </div>
    </div>
</div>

@stop


{{-- Page JavaScript --}}
@section('page_js')

<script>
    $(document).ready(function() {

        // =====================================
        // DataTable Initialization
        // =====================================

        const table = $('#contactMessagesTable').DataTable({

            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: false,

            ajax: {
                url: "{{ route('admin.messages.data') }}",
                type: "GET",

                error: function(xhr) {
                    console.error('DataTable AJAX Error:', xhr.status);
                    console.error(xhr.responseText);
                }
            },

            order: [
                [6, 'desc']
            ],

            pageLength: 10,

            lengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],

            dom: "<'row mb-3'<'col-md-7'B><'col-md-5'f>>" +
                "<'row'<'col-12'tr>>" +
                "<'row mt-3'<'col-md-5'i><'col-md-7'p>>" +
                "<'row mt-2'<'col-md-12'l>>",

            buttons: [

                {
                    extend: 'copyHtml5',
                    text: '<i class="fas fa-copy"></i> Copy',
                    className: 'btn btn-secondary btn-sm',
                    titleAttr: 'Copy messages',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6]
                    }
                },

                {
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel"></i> Excel',
                    className: 'btn btn-success btn-sm',
                    titleAttr: 'Export to Excel',
                    title: 'Team 0001 Contact Messages',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6]
                    }
                },

                {
                    extend: 'pdfHtml5',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    className: 'btn btn-danger btn-sm',
                    titleAttr: 'Export to PDF',
                    title: 'Team 0001 Contact Messages',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6]
                    }
                }

            ],

            columns: [

                {
                    data: 'DT_RowIndex',
                    name: 'id',
                    searchable: false,
                    orderable: false
                },

                {
                    data: 'name',
                    name: 'name'
                },

                {
                    data: 'email',
                    name: 'email'
                },

                {
                    data: 'phone',
                    name: 'phone'
                },

                {
                    data: 'subject',
                    name: 'subject'
                },

                {
                    data: 'status',
                    name: 'status'
                },

                {
                    data: 'created_at',
                    name: 'created_at'
                },

                {
                    data: 'action',
                    name: 'action',
                    searchable: false,
                    orderable: false
                }

            ],

            language: {
                processing: "Loading messages...",
                search: "",
                searchPlaceholder: "Search messages...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ messages",
                infoEmpty: "No messages available",
                zeroRecords: "No matching messages found",
                emptyTable: "No contact messages available",

                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            }

        });


        // =====================================
        // View Message Details
        // =====================================

        $('#contactMessagesTable').on(
            'click',
            '.view-message',
            function() {

                const button = $(this);

                $('#detailName').text(button.attr('data-name') || '-');
                $('#detailEmail').text(button.attr('data-email') || '-');
                $('#detailPhone').text(button.attr('data-phone') || '-');
                $('#detailSubject').text(button.attr('data-subject') || '-');
                $('#detailStatus').text(button.attr('data-status') || '-');
                $('#detailDate').text(button.attr('data-date') || '-');
                $('#detailMessage').text(button.attr('data-message') || '-');

                $('#messageDetailsModal').modal('show');

            }
        );


        // =====================================
        // Change Message Status
        // =====================================

        $('#contactMessagesTable').on(
            'click',
            '.change-message-status',
            function(event) {

                event.preventDefault();

                const button = $(this);

                const messageId = button.data('id');
                const newStatus = button.data('status');

                if (!messageId || !newStatus) {
                    toastr.error('Invalid message or status.');
                    return;
                }

                // Prevent multiple clicks
                if (button.data('updating')) {
                    return;
                }

                button.data('updating', true);

                $.ajax({

                    url: "{{ url('admin/messages') }}/" + messageId + "/status",

                    type: "PATCH",

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },

                    data: {
                        status: newStatus
                    },

                    success: function(response) {

                        if (response.success) {

                            toastr.success(response.message);

                            // Update summary counts
                            $('#countNew').text(response.counts.new);
                            $('#countRead').text(response.counts.read);
                            $('#countReplied').text(response.counts.replied);
                            $('#countArchived').text(response.counts.archived);

                            // Refresh table without resetting page
                            table.ajax.reload(null, false);

                        } else {

                            toastr.error('Unable to update message status.');

                        }

                    },

                    error: function(xhr) {

                        console.error('Status Update Error:', xhr.responseText);

                        const message =
                            xhr.responseJSON?.message ||
                            'Unable to update message status.';

                        toastr.error(message);

                    },

                    complete: function() {

                        button.data('updating', false);

                    }

                });

            }
        );

    });
</script>

@stop