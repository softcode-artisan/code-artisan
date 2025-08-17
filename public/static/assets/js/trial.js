
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let index = 1;

// Load products when category changes
$(document).on('change', '.category-select', function () {
    const categoryId = $(this).val();
    const productSelect = $(this).closest('.sales-item').find('.product-select');

    if (categoryId) {
        $.get(`/get-products/${categoryId}`, function (products) {
            productSelect.empty().append('<option value="">Select Product</option>');
            products.forEach(product => {
                productSelect.append(`<option value="${product.id}" data-price="${product.price}">${product.name}</option>`);
            });
            productSelect.prop('disabled', false);
        });
    }
});

// When product selected → fill price
$(document).on('change', '.product-select', function () {
    const price = $(this).find(':selected').data('price') || 0;
    const row = $(this).closest('.sales-item');
    row.find('.price').val(price);
    calculateSubtotal(row);
});

// When quantity input → recalculate
$(document).on('input', '.quantity', function () {
    const row = $(this).closest('.sales-item');
    calculateSubtotal(row);
});

// Calculate one row's subtotal and total
function calculateSubtotal(row) {
    const qty = parseFloat(row.find('.quantity').val()) || 0;
    const price = parseFloat(row.find('.price').val()) || 0;
    const subtotal = qty * price;
    row.find('.subtotal').val(subtotal.toFixed(2));
    calculateTotal();
}

// Sum all subtotals
function calculateTotal() {
    let total = 0;
    $('.subtotal').each(function () {
        total += parseFloat($(this).val()) || 0;
    });
    $('#total').val(total.toFixed(2));
}

// Add new row
$('#add-more').on('click', function () {
    const newRow = $('#sales-items .sales-item:first').clone();
    newRow.find('input, select').val('');
    newRow.find('.product-select').prop('disabled', true);
    newRow.find('select, input').each(function () {
        const name = $(this).attr('name');
        if (name) {
            const newName = name.replace(/\d+/, index);
            $(this).attr('name', newName);
        }
    });
    index++;
    $('#sales-items').append(newRow);
});
</script>

  // Load products when category changes
    $('.category-select').on('change', function () {
        const categoryId = $(this).val();
        const productSelect = $(this).closest('.sales-item').find('.product-select');

        // if (categoryId) {
        //     $.get(`/get-products/${categoryId}`, function (products) {
        //         productSelect.empty().append('<option value="">Select Product</option>');
        //         products.forEach(product => {
        //             productSelect.append(`<option value="${product.id}" data-price="${product.price}">${product.product}</option>`);
        //         });
        //         productSelect.prop('disabled', false);
        //     });
        // }

        if (categoryId) {
            $.ajax({
                url: '/get-products/' + categoryId,
                type: 'GET',
                success: function (response) {
                    $('.product-select').empty().append('<option value="">-- Select Product --</option>');
                    $.each(response, function (key, product) {
                        $('.product-select').append(`<option value="${product.id}" data-price="${product.price}">${product.product}</option>`);

                    });

                    productSelect.prop('disabled', false);
                },
                error: function () {
                    alert('Error fetching Product.');
                }
            });
        } else {
            $('.product-select').empty().append('<option value="">-- Select Product --</option>');
        }
    });

    $('.product-select').on('change', function() {
        const price = $(this).find(':selected').data('price');
        const container = $(this).closest('.sales-item');
        container.find('.price').val(price);
        calculateSubtotal(container);
    });

    $( '.quantity').on('input',function() {
        const container = $(this).closest('.sales-item');
        calculateSubtotal(container);
    });

    function calculateSubtotal(container) {
        const qty = parseFloat(container.find('.quantity').val()) || 0;
        const price = parseFloat(container.find('.price').val()) || 0;
        const subtotal = qty * price;
        container.find('.subtotal').val(subtotal.toFixed(2));
        calculateTotal();
    }

    function calculateTotal() {
        let total = 0;
        $('.subtotal').each(function() {
            const val = parseFloat($(this).val());
            if (!isNaN(val)) total += val;
        });
        $('#total').val(total.toFixed(2));
    }

    $('#add-more').click(function() {
        const newItem = $('.sales-items .sales-item:first').clone();
        newItem.find('input, select').val('');
        newItem.find('.product-select').prop('disabled', true);
        newItem.find('select, input').each(function() {
            const name = $(this).attr('name');
            if (name) {
                const newName = name.replace(/\d+/, index);
                $(this).attr('name', newName);
            }
        });
        index++;
        $('.sales-items').append(newItem);
    });

