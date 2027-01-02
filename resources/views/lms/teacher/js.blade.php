
<script>
    var save_method = "add";

    var table = $('#list-table').DataTable({
        language: {
            paginate: {
                previous: '&laquo;',
                next: '&raquo;'
            }
        },
        processing: true,
        serverSide: true,
        ajax: '{{ route("teacher.table") }}',
        order: [
            [0, 'desc']
        ],
        columns: [
            {
                data: 'id',
                name: 'id',
                visible: false
            },
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
            {
                data: 'photo_profile',
                name: 'photo_profile',
                orderable: false,
                searchable: false
            },
            {
                data: 'name',
                name: 'name'
            },
             {
                data: 'jumlah_kelas',
                name: 'jumlah_kelas'
            },
            {
                data: 'nip',
                name: 'nip'
            },
            {
                data: 'email',
                name: 'email'
            },
            {
                data: 'phone_number',
                name: 'phone_number'
            },
            {
                data: 'specialization',
                name: 'specialization'
            },
            {
                data: 'education',
                name: 'education'
            },
            {
                data: 'is_active',
                name: 'is_active'
            },
            {
                data: 'updated_at',
                name: 'updated_at'
            }
        ]
    });

    function addData() {
        save_method = "add";

        resetForm();

        $('input[name=_method]').val('POST');

        $(".modal-title").text("Add Teacher");

        $("#modal-add").modal("show");
    }

    function editData(id) {
        save_method = "edit";

        resetForm();

        $('input[name=_method]').val('PATCH');

        $.ajax({
            url: "{{ url('/teacher') }}" + "/" + id + "/edit",
            type: "GET",
            dataType: "JSON",

            success: function(data) {

                $('#modal-add').modal("show");

                $('.modal-title').text("Edit Teacher");

                $('#id').val(data.id);
                $('#name').val(data.name);
                $('#email').val(data.email);
                $('#password').val('');
                $('#phone_number').val(data.phone_number);
                $('#nip').val(data.nip);
                $('#specialization').val(data.specialization);
                $('#education').val(data.education);
                $('#bio').val(data.bio);

            },

            error: function(xhr) {
                Swal.fire(
                    'Error!',
                    xhr.responseJSON?.message || 'Gagal mengambil data teacher.',
                    'error'
                );
            }
        });
    }

    $("#form-add").submit(function(e) {
        e.preventDefault();

        $('#btn-save-data').prop('disabled', true).text('Saving...');

        var id = $('#id').val();

        var url;

        if (save_method == "add") {
            url = "{{ url('/teacher') }}";
        } else {
            url = "{{ url('/teacher') }}/" + id;
        }

        $.ajax({
            url: url,
            type: "POST",
            data: new FormData(this),
            contentType: false,
            processData: false,

            success: function(data) {

                if (data.success) {

                    $('#modal-add').modal('hide');

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    });

                    reloadTable();

                } else {

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: data.message
                    });

                }
            },

            error: function(xhr) {

                if (xhr.status === 422) {

                    let errors = xhr.responseJSON.errors;

                    let msg = Object.values(errors)
                        .map(e => e[0])
                        .join('<br>');

                    Swal.fire({
                        icon: 'warning',
                        title: 'Validasi Gagal',
                        html: msg
                    });

                } else {

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message ||
                            'Terjadi kesalahan.'
                    });

                }
            },

            complete: function() {
                $('#btn-save-data')
                    .prop('disabled', false)
                    .text('Save');
            }
        });
    });

    function deleteData(id) {

        Swal.fire({
            title: 'Are you sure?',
            text: "Data teacher akan dihapus permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, Delete!',
            cancelButtonText: 'Cancel'

        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: "{{ url('/teacher') }}/" + id,
                    type: 'DELETE',

                    data: {
                        _token: '{{ csrf_token() }}'
                    },

                    success: function(response) {

                        Swal.fire(
                            'Berhasil!',
                            response.message,
                            'success'
                        );

                        reloadTable();
                    },

                    error: function(xhr) {

                        Swal.fire(
                            'Gagal!',
                            xhr.responseJSON?.message ||
                                'Terjadi kesalahan.',
                            'error'
                        );
                    }
                });
            }
        });
    }

    function activate(id, stat) {

        Swal.fire({
            title: 'Are you sure?',
            text: stat == 1
                ? "Aktifkan akun teacher ini?"
                : "Nonaktifkan akun teacher ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: stat == 1
                ? 'Yes, Activate!'
                : 'Yes, Deactivate!',
            cancelButtonText: 'Cancel'

        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: "{{ route('teacher.activate') }}",
                    type: 'POST',

                    data: {
                        id: id,
                        stat: stat,
                        _token: '{{ csrf_token() }}'
                    },

                    success: function(response) {

                        Swal.fire(
                            'Berhasil!',
                            response.message,
                            'success'
                        );

                        reloadTable();
                    },

                    error: function(xhr) {

                        Swal.fire(
                            'Gagal!',
                            xhr.responseJSON?.message ||
                                'Terjadi kesalahan.',
                            'error'
                        );
                    }
                });
            }
        });
    }

    function reloadTable() {
        table.ajax.reload(null, false);
    }

    function resetForm() {
        $('#form-add')[0].reset();
        $('#id').val('');
    }
</script>
