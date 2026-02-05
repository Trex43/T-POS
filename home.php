<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="text-center text-gradient fw-bold mb-4">TAJ Point of Sale System Dashboard</h2>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card stats-card h-100 border-0">
                <div class="card-body d-flex align-items-center p-4">
                    <div class="stats-icon categories me-3">
                        <i class="fa fa-th-list fs-2"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="text-muted mb-1 fw-semibold">Categories</h6>
                        <h3 class="stats-number mb-0">
                            <?php
                            $category = $conn->query("SELECT count(category_id) as `count` FROM `category_list` ")->fetchArray()['count'];
                            echo $category > 0 ? number_format($category) : 0 ;
                            ?>
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card stats-card h-100 border-0">
                <div class="card-body d-flex align-items-center p-4">
                    <div class="stats-icon suppliers me-3">
                        <i class="fa fa-truck-loading fs-2"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="text-muted mb-1 fw-semibold">Suppliers</h6>
                        <h3 class="stats-number mb-0">
                            <?php
                            $supplier = $conn->query("SELECT count(supplier_id) as `count` FROM `supplier_list` ")->fetchArray()['count'];
                            echo $supplier > 0 ? number_format($supplier) : 0 ;
                            ?>
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card stats-card h-100 border-0">
                <div class="card-body d-flex align-items-center p-4">
                    <div class="stats-icon products me-3">
                        <i class="fa fa-pills fs-2"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="text-muted mb-1 fw-semibold">Products</h6>
                        <h3 class="stats-number mb-0">
                            <?php
                            $product = $conn->query("SELECT count(product_id) as `count` FROM `product_list` ")->fetchArray()['count'];
                            echo $product > 0 ? number_format($product) : 0 ;
                            ?>
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card stats-card h-100 border-0">
                <div class="card-body d-flex align-items-center p-4">
                    <div class="stats-icon stocks me-3">
                        <i class="fa fa-boxes fs-2"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="text-muted mb-1 fw-semibold">Total Stocks</h6>
                        <h3 class="stats-number mb-0">
                            <?php
                            $stock = $conn->query("SELECT sum(quantity) as `total` FROM `stock_list` where strftime('%s',`expiry_date` || '23:59:59') >= strftime('%s',CURRENT_TIMESTAMP) ")->fetchArray()['total'];
                            echo $stock > 0 ? number_format($stock) : 0 ;
                            ?>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="col-12">
            <h3>Stock Available</h3>
            <hr>
            <table class="table table-striped table-hover" id="inventory">
                <colgroup>
                    <col width="25%">
                    <col width="25%">
                    <col width="25%">
                    <col width="25%">
                </colgroup>
                <thead>
                    <tr>
                        <th class="py-0 px-1"><span style="color: blue;">Category</th>
                        <th class="py-0 px-1"><span style="color: blue;">Product Code</th>
                        <th class="py-0 px-1"><span style="color: blue;">Product Name</th>
                        <th class="py-0 px-1"><span style="color: blue;">Available Quantity</th>
                    </tr>
                </thead>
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
                        <tr class="<?php echo $qty < 50? "bg-danger bg-opacity-25":'' ?>">
                            <td class="td py-0 px-1"><?php echo $row['cname'] ?></td>
                            <td class="td py-0 px-1"><?php echo $row['product_code'] ?></td>
                            <td class="td py-0 px-1"><?php echo $row['name'] ?></td>
                            <td class="td py-0 px-1 text-end">
                                <?php  if($_SESSION['type'] == 1): ?>
                                <?php echo $qty < 50? "<a href='javascript:void(0)' class='restock me-1' data-pid = '".$row['product_id']."' data-name = '".$row['product_code'].' - '.$row['name']."'> Restock</a>":'' ?>
                                <?php endif; ?>
                                <?php echo $qty ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    $(function(){
        $('.restock').click(function(){
            uni_modal('Add New Stock for <span class="text-primary">'+$(this).attr('data-name')+"</span>","manage_stock.php?pid="+$(this).attr('data-pid'))
        })
        $('table#inventory').dataTable()
    })
</script>