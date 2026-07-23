<nav class="navbar">
    <div class="brand">QueryLand</div>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="page1_high_salary.php">High Salary Customers</a></li>
        <li><a href="page2_customer_by_id.php">Customer by ID</a></li>
        <li><a href="page3_orders_count.php">Orders per Customer</a></li>
        <li><a href="page4_top_products.php">Top Products</a></li>
        <li><a href="page5_employee_manager.php">Employees & Managers</a></li>
        <li><a href="page6_search_customer.php">Search Customer</a></li>
        <li><a href="page7_customers_by_city.php">Customers by City</a></li>
        <li><a href="page8_products_by_qty.php">Products by Quantity</a></li>
        <li><a href="page9_richest_in_city.php">Richest in City</a></li>
        <li><a href="page10_product_orders.php">Product Sales Detail</a></li>
        <?php if (!empty($_SESSION['customer_id'])): ?>
            <li><a href="logout.php" class="logout">Logout</a></li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
        <?php endif; ?>
    </ul>
</nav>
