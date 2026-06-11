<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Products</h2>

    <button class="btn btn-danger mb-3" id="deleteAll">Delete Selected</button>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th><input type="checkbox" id="checkAll"></th>
                <th>ID</th>
                <th>Name</th>
                <th>Details</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr id="tr_{{ $product->id }}">
                <td><input type="checkbox" class="checkbox" value="{{ $product->id }}"></td>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->details }}</td>
                <td>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $product->id }}">Delete</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
<script>
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    // Check all
    $('#checkAll').on('change', function () {
        $('.checkbox').prop('checked', this.checked);
    });

    // Single delete
    $(document).on('click', '.delete-btn', function () {
        var id = $(this).data('id');
        if (!confirm('Delete this product?')) return;
        $.ajax({
            url: '/myproducts/' + id,
            type: 'DELETE',
            success: function (data) {
                $('#' + data.tr).remove();
            }
        });
    });

    // Delete all selected
    $('#deleteAll').on('click', function () {
        var ids = $('.checkbox:checked').map(function () { return this.value; }).get().join(',');
        if (!ids) { alert('Please select at least one product.'); return; }
        if (!confirm('Delete selected products?')) return;
        $.ajax({
            url: '/myproductsDeleteAll',
            type: 'DELETE',
            data: { ids: ids },
            success: function (data) {
                $('.checkbox:checked').closest('tr').remove();
            }
        });
    });
</script>
</body>
</html>
