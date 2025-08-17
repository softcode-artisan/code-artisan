"use strict";

$("[data-checkboxes]").each(function () {
  var me = $(this),
    group = me.data('checkboxes'),
    role = me.data('checkbox-role');

  me.change(function () {
    var all = $('[data-checkboxes="' + group + '"]:not([data-checkbox-role="dad"])'),
      checked = $('[data-checkboxes="' + group + '"]:not([data-checkbox-role="dad"]):checked'),
      dad = $('[data-checkboxes="' + group + '"][data-checkbox-role="dad"]'),
      total = all.length,
      checked_length = checked.length;

    if (role == 'dad') {
      if (me.is(':checked')) {
        all.prop('checked', true);
      } else {
        all.prop('checked', false);
      }
    } else {
      if (checked_length >= total) {
        dad.prop('checked', true);
      } else {
        dad.prop('checked', false);
      }
    }
  });
});

$("#table-1").dataTable({
  "columnDefs": [
    { "sortable": false, "targets": [2, 3] }
  ]
});
$("#table-2").dataTable({
  "columnDefs": [
    { "sortable": false, "targets": [0, 2, 3] }
  ],
  order: [[1, "asc"]] //column indexes is zero based

});

$("#users-table").dataTable({
    processing: true,
    serverSide: true,
  "columnDefs": [
    { "sortable": false, "targets": [0, 2, 3] }
  ],
  order: [[1, "asc"]] //column indexes is zero based

});

$('#products-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: '/get-product-data', // absolute or relative URL
    },
    columns: [
      {
        data: null,
        render: function(data, type, row, meta) {
          return meta.row + meta.settings._iDisplayStart + 1;
        },
        className: "text-center"
      },
      { data: 'product' },
      { data: 'price' },
      { data: 'quantity' },
      { data: 'brand' },
      { data: 'expiry_date' },
      { data: 'created_at' },
      {
        data: 'id',
        render: function(data, type, row) {
          return `
            <a class="ms-2 text-dark edit-product" href="#" data-id="${data}">
              <i class="fas fa-edit"></i>
            </a>
            <a class="ms-2 text-danger delete-product" href="#" data-id="${data}">
              <i class="fas fa-trash"></i>
            </a>
          `;
        },
        orderable: false,
        searchable: false
      }
    ]
  });




$('#save-stage').DataTable({
  "scrollX": true,
  stateSave: true
});

$('#tableExport').DataTable({
  dom: 'Bfrtip',
  buttons: [
    'copy', 'csv', 'excel', 'pdf', 'print'
  ]
});
