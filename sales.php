<div class="container-fluid vh-100 d-flex flex-column">
    <!-- Header Section -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center py-3">
                    <h3 class="mb-0 fw-bold text-gradient">Point of Sale</h3>
                    <button class="btn btn-primary px-4" id="transaction-save-btn" type="button">
                        <i class="fa fa-save me-2"></i>Save Transaction
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        #plist .item,#item-list tr{
            cursor:pointer
        }
        .pos-card {
            height: calc(100vh - 200px);
        }
        .product-list-container {
            height: 70vh;
            overflow-y: auto;
        }
        .cart-container {
            height: 50vh;
            overflow-y: auto;
        }
    </style>

    <form action="" id="transaction-form" class="flex-grow-1">
        <div class="row g-3 h-100">
            <!-- Product Selection Section -->
            <div class="col-lg-8">
                <div class="card pos-card border-0 shadow-lg">
                    <div class="card-header bg-gradient-primary text-white">
                        <h5 class="mb-0"><span style="color: white;"><i class="fa fa-shopping-cart me-2"></i><span style="color: white;">Product Selection</span></h5>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <!-- Search Bar -->
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fa fa-search text-muted"></i>
                                </span>
                                <input type="text" autocomplete="off" class="form-control border-start-0 ps-0"
                                       id="search" placeholder="Search products...">
                            </div>
                        </div>

                        <!-- Product Table Header -->
                        <div class="table-responsive mb-2">
                            <table class="table table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="py-2 px-3">Category</th>
                                        <th class="py-2 px-3">Product Code</th>
                                        <th class="py-2 px-3">Product Name</th>
                                        <th class="py-2 px-3 text-end">Price</th>
                                        <th class="py-2 px-3 text-end">Available Qty</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>

                        <!-- Product List -->
                        <div class="product-list-container flex-grow-1">
                            <table class="table table-hover" id="plist">
                                <tbody>
                                <?php
                                $sql = "SELECT p.*,c.name as cname FROM `product_list` p inner join `category_list` c on p.category_id = c.category_id where p.status = 1 order by `name` asc";
                                $qry = $conn->query($sql);
                                while($row = $qry->fetchArray()):
                                    $stock_in = $conn->query("SELECT sum(quantity) as `total` FROM `stock_list` where strftime('%s',`expiry_date` || '23:59:59') >= strftime('%s',CURRENT_TIMESTAMP) and product_id = '{$row['product_id']}' ")->fetchArray()['total'];
                                    $stock_out = $conn->query("SELECT sum(quantity) as `total` FROM `transaction_items` where product_id = '{$row['product_id']}' ")->fetchArray()['total'];
                                    $stock_in = $stock_in > 0 ? $stock_in : 0;
                                    $stock_out = $stock_out > 0 ? $stock_out : 0;
                                    $qty = $stock_in-$stock_out;
                                    $qty = $qty > 0 ? $qty : 0;
                                ?>
                                <tr class="item <?php echo $qty < 50? "table-danger":'' ?>" data-id="<?php echo $row['product_id'] ?>">
                                    <td class="py-2 px-3 pname"><?php echo $row['cname'] ?></td>
                                    <td class="py-2 px-3 pcode"><?php echo $row['product_code'] ?></td>
                                    <td class="py-2 px-3 name"><?php echo $row['name'] ?></td>
                                    <td class="py-2 px-3 text-end price"><?php echo number_format($row['price'],2) ?></td>
                                    <td class="py-2 px-3 text-end qty"><?php echo $qty ?></td>
                                </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cart & Checkout Section -->
            <div class="col-lg-4">
                <div class="card pos-card border-0 shadow-lg">
                    <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><span style="color: white;"><i class="fa fa-shopping-basket me-2"></i>Cart</h5>
                        <button class="btn btn-danger btn-sm" type="button" id="remove-item" disabled onclick="remove_item()">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <!-- Cart Items Header -->
                        <div class="table-responsive mb-2">
                            <table class="table table-sm mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="py-1 px-2 text-center" style="width: 20%">Qty</th>
                                        <th class="py-1 px-2" style="width: 40%">Product</th>
                                        <th class="py-1 px-2 text-end" style="width: 20%">Unit Price</th>
                                        <th class="py-1 px-2 text-end" style="width: 20%">Total</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>

                        <!-- Cart Items -->
                        <div class="cart-container flex-grow-1 mb-3">
                            <table class="table table-sm" id="item-list">
                                <tbody></tbody>
                            </table>
                        </div>

                        <!-- Customer Details -->
                        <div class="mb-3">
                            <h6 class="fw-bold mb-2">Customer Information</h6>
                            <div class="mb-2">
                                <input type="text" name="customer_name" class="form-control form-control-sm"
                                       placeholder="Customer Name">
                            </div>
                            <div class="mb-2">
                                <input type="text" name="customer_number" class="form-control form-control-sm"
                                       placeholder="Customer Number">
                            </div>
                        </div>

                        <!-- Totals -->
                        <div class="border-top pt-3">
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label fw-semibold mb-1">Sub-Total</label>
                                    <div class="bg-light p-2 rounded text-end fw-bold" id="subTotal">0.00</div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold mb-1">Discount</label>
                                    <input type="number" name="discount" class="form-control form-control-sm text-end"
                                           placeholder="0.00" min="0" step="0.01">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label fw-semibold mb-1">Total Amount</label>
                                    <div class="bg-primary text-white p-3 rounded text-center fw-bold fs-5" id="total">0.00</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <input type="hidden" name="total" value="0">
        <input type="hidden" name="tendered_amount" value="0">
        <input type="hidden" name="change" value="0">
    </form>
</div>
<script>
    $(function(){
        $('#search').on('input',function(){
            var _search = $(this).val().toLowerCase()
            $('#plist tbody tr').each(function(){
                var _text = $(this).text().toLowerCase()
                if(_text.includes(_search) === true){
                    $(this).toggle(true)
                }else{
                    $(this).toggle(false)
                }
            })
        })
        $('#plist tbody tr').click(function(){
            var _tr = $(this);
            var pid = _tr.attr('data-id')
            var cname = _tr.find('.cname').text()
            var pcode = _tr.find('.pcode').text()
            var name = _tr.find('.name').text()
            var price = _tr.find('.price').text().replace(/,/gi,'')
            var max = _tr.find('.qty').text()
            var qty = 1
            if($('#item-list tbody tr[data-id="'+pid+'"]').length > 0){
                qty += parseFloat($('#item-list tbody tr[data-id="'+pid+'"]').find('[name="quantity[]"]').val())
                $('#item-list tbody tr[data-id="'+pid+'"]').find('[name="quantity[]"]').val(qty).trigger('keydown')
                return false;
            }
            var ntr  = $("<tr tabindex='0'>")
                ntr.attr('data-id',pid)
                ntr.append('<td class="py-0 px-1 align-middle" style="width: 20%"><input class="w-100 text-center" type="number" name="quantity[]" min="1" value="'+qty+'"/>'+
                        '<input type="hidden" name="product_id[]" value="'+pid+'"/>'+
                        '<input type="hidden" name="price[]" value="'+price+'"/>'+
                '</td>')
                ntr.append('<td class="py-0 px-1 align-middle" style="width: 40%"><div class="fs-6 mb-0 lh-1">'+pcode+'<br/>'+
                            '<span class="name">'+name+'</span></div>'+
                            '</td>');
                ntr.append('<td class="py-0 px-1 align-middle text-end unit-price" style="width: 20%">'+parseFloat(price).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2})+'</td>');
            ntr.append('<td class="py-0 px-1 align-middle text-end total" style="width: 20%">'+parseFloat(price).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2})+'</td>')
            $('#item-list tbody').append(ntr)
            compute(ntr)
            calculate_total()
        })

        $('#transaction-save-btn').click(function(){
            if($('#item-list tbody tr').length <= 0){
                alert("Please add atleast 1 item first.")
                return false;
            }
            uni_modal("Payment","tender_amount.php?amount="+$('[name="total"]').val())
        })
        $('#transaction-form').submit(function(e){
            e.preventDefault()
            $('#transaction-save-btn').attr('disabled',true)
            $('.pop_msg').remove()
            var _this = $(this)
            var _el = $('<div>')
                _el.addClass('pop_msg')
            $.ajax({
                url:'./Actions.php?a=save_transaction',
                data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST',
                dataType: 'json',
                error:err=>{
                    console.log(err)
                    _el.addClass('alert alert-danger')
                    _el.text("An error occurred.")
                    _this.prepend(_el)
                    _el.show('slow')
                    $('#transaction-save-btn').attr('disabled',false)
                },
                success:function(resp){
                    if(resp.status == 'success'){
                        setTimeout(() => {
                            uni_modal("RECEIPT","view_receipt.php?id="+resp.transaction_id)
                        }, 1000);
                    }else{
                        _el.addClass('alert alert-danger')
                    }
                    _el.text(resp.msg)

                    _el.hide()
                    _this.prepend(_el)
                    _el.show('slow')
                    $('#transaction-save-btn').attr('disabled',false)
                }
            })
        })
        $('[name="discount"]').on('input', function(){
            calculate_total()
        })
        $('#transaction-form input').keydown(function(e){
            if(e.which == 13){
            e.preventDefault()
            return false
            }
        })
    })
    function compute(_this){
        _this.find('[name="quantity[]"]').on('input keydown',function(){
            var qty = $(this).val() > 0 ? $(this).val() : 0;
            var price = _this.find('[name="price[]"]').val()
            var _total = parseFloat(qty) * parseFloat(price)

            _this.find('.total').text(parseFloat(_total).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2}))
            calculate_total()
        })
        _this.find('[name="quantity[]"]').on('focusout',function(){
            if($(this).val() <= 0){
                $(this).val('0')
            }
        })
        _this.on('click',function(){
            $('#item-list tr').removeClass("bg-primary bg-opacity-50 selected-item")
            $(this).addClass("bg-primary bg-opacity-50 selected-item")
            $('#remove-item').attr('disabled',false)
        })
        _this.on('focusin',function(){
            $(this).addClass("bg-primary bg-opacity-50 selected-item")
            $('#remove-item').attr('disabled',false)
        })
        _this.on('focusout',function(){
            if($('#remove-item').is(':focus') == true || $('#remove-item').is(':hover') == true)
            return false;
            $(this).removeClass("bg-primary bg-opacity-50 selected-item")
            $('#remove-item').attr('disabled',true)
        })
        $('#transaction-form input').keydown(function(e){
            if(e.which == 13){
            e.preventDefault()
            return false
            }
        })
    }
    function calculate_total(){
        var sub = 0
        $('#item-list tr .total').each(function(){
            val = $(this).text().replace(/,/gi,'')
            sub += parseFloat(val)
        })
        var discount = parseFloat($('[name="discount"]').val()) || 0
        var total = sub - discount
        $('[name="total"]').val(parseFloat(total))
        $('#total').text(parseFloat(total).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2}))
        $('#subTotal').text(parseFloat(sub).toLocaleString('en-US',{style:'decimal',maximumFractionDigits:2}))
    }
    function remove_item(){
        $('#item-list tr.selected-item').remove()
        calculate_total()
        $('#remove-item').attr('disabled',true)
        }
</script>