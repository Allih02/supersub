<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireLogin();

// Get sales statistics for today
$today_sales_query = "
    SELECT 
        COUNT(*) as total_sales,
        COALESCE(SUM(total_price), 0) as total_revenue,
        COALESCE(AVG(total_price), 0) as avg_sale_value
    FROM sales 
    WHERE DATE(sale_date) = CURDATE()
";
$today_stats = $conn->query($today_sales_query)->fetch_assoc();

// Get sales statistics for this month
$month_sales_query = "
    SELECT 
        COUNT(*) as total_sales,
        COALESCE(SUM(total_price), 0) as total_revenue
    FROM sales 
    WHERE YEAR(sale_date) = YEAR(CURDATE()) AND MONTH(sale_date) = MONTH(CURDATE())
";
$month_stats = $conn->query($month_sales_query)->fetch_assoc();

// Get recent sales (last 5)
$recent_sales_query = "
    SELECT s.*, p.name as product_name 
    FROM sales s
    LEFT JOIN products p ON s.product_id = p.product_id
    ORDER BY s.sale_date DESC 
    LIMIT 5
";
$recent_sales = $conn->query($recent_sales_query);

// Get top selling products this month
$top_products_query = "
    SELECT p.name, SUM(s.quantity) as total_sold, SUM(s.total_price) as revenue
    FROM sales s
    JOIN products p ON s.product_id = p.product_id
    WHERE YEAR(s.sale_date) = YEAR(CURDATE()) AND MONTH(s.sale_date) = MONTH(CURDATE())
    GROUP BY s.product_id
    ORDER BY total_sold DESC
    LIMIT 5
";
$top_products = $conn->query($top_products_query);

// Get payment method breakdown for today
$payment_methods_query = "
    SELECT payment_method, COUNT(*) as count, SUM(total_price) as total
    FROM sales 
    WHERE DATE(sale_date) = CURDATE()
    GROUP BY payment_method
";
$payment_methods = $conn->query($payment_methods_query);
?>

<?php include '../includes/header.php'; ?>

<style>
.sales-dashboard {
    padding: 1.5rem;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.page-title {
    font-size: 2rem;
    font-weight: bold;
    color: #2c3e50;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 12px;
    padding: 1.25rem;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-left: 4px solid;
    min-height: 120px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.stat-card.primary { border-left-color: #667eea; }
.stat-card.success { border-left-color: #2ecc71; }
.stat-card.warning { border-left-color: #f39c12; }
.stat-card.info { border-left-color: #17a2b8; }

.stat-icon {
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
}

.stat-card.primary .stat-icon { color: #667eea; }
.stat-card.success .stat-icon { color: #2ecc71; }
.stat-card.warning .stat-icon { color: #f39c12; }
.stat-card.info .stat-icon { color: #17a2b8; }

.stat-value {
    font-size: 1.6rem;
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 0.25rem;
    line-height: 1.2;
}

.stat-label {
    color: #6c757d;
    font-size: 0.85rem;
    font-weight: 500;
}

.content-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-bottom: 2rem;
}

.content-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.content-card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1rem 1.25rem;
    font-size: 1.1rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.content-card-body {
    padding: 1.25rem;
}

.recent-sale {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #e9ecef;
}

.recent-sale:last-child {
    border-bottom: none;
}

.sale-info h5 {
    margin: 0 0 0.25rem 0;
    color: #2c3e50;
    font-size: 1rem;
}

.sale-info p {
    margin: 0;
    color: #6c757d;
    font-size: 0.9rem;
}

.sale-amount {
    font-weight: bold;
    color: #2ecc71;
    font-size: 1.1rem;
}

.top-product {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #e9ecef;
}

.top-product:last-child {
    border-bottom: none;
}

.product-info h5 {
    margin: 0 0 0.25rem 0;
    color: #2c3e50;
    font-size: 1rem;
}

.product-stats {
    color: #6c757d;
    font-size: 0.9rem;
}

.product-revenue {
    font-weight: bold;
    color: #667eea;
    font-size: 1.1rem;
}

.no-data {
    text-align: center;
    color: #6c757d;
    font-style: italic;
    padding: 2rem;
}

.payment-methods {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.payment-method {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 6px;
    border-left: 3px solid #667eea;
}

.method-info h5 {
    margin: 0;
    color: #2c3e50;
}

.method-stats {
    text-align: right;
}

.method-count {
    font-size: 1.2rem;
    font-weight: bold;
    color: #2c3e50;
}

.method-total {
    color: #6c757d;
    font-size: 0.9rem;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .content-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    }
}

@media (max-width: 768px) {
    .sales-dashboard {
        padding: 1rem;
    }
    
    .page-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .action-buttons {
        justify-content: center;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .stat-card {
        padding: 1rem;
        min-height: 100px;
    }
    
    .stat-icon {
        font-size: 1.5rem;
        margin-bottom: 0.4rem;
    }
    
    .stat-value {
        font-size: 1.4rem;
    }
    
    .stat-label {
        font-size: 0.8rem;
    }
}

@media (max-width: 576px) {
    .action-buttons {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
    
    .recent-sale,
    .top-product {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
}
</style>

<div class="sales-dashboard">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-chart-line"></i>
            Sales Dashboard
        </h1>
        <div class="action-buttons">
            <a href="make_sale.php" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Make New Sale
            </a>
            <a href="sales_history.php" class="btn btn-info">
                <i class="fas fa-history"></i>
                View Sales History
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-value"><?php echo number_format($today_stats['total_sales']); ?></div>
            <div class="stat-label">Sales Today</div>
        </div>
        
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-value"><?php echo number_format($today_stats['total_revenue']); ?> TZS</div>
            <div class="stat-label">Revenue Today</div>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-chart-bar"></i>
            </div>
            <div class="stat-value"><?php echo number_format($today_stats['avg_sale_value']); ?> TZS</div>
            <div class="stat-label">Average Sale Value</div>
        </div>
        
        <div class="stat-card info">
            <div class="stat-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stat-value"><?php echo number_format($month_stats['total_sales']); ?></div>
            <div class="stat-label">Sales This Month</div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Recent Sales -->
        <div class="content-card">
            <div class="content-card-header">
                <i class="fas fa-clock"></i>
                Recent Sales
            </div>
            <div class="content-card-body">
                <?php if ($recent_sales && $recent_sales->num_rows > 0): ?>
                    <?php while ($sale = $recent_sales->fetch_assoc()): ?>
                        <div class="recent-sale">
                            <div class="sale-info">
                                <h5><?php echo htmlspecialchars($sale['product_name'] ?? 'Unknown Product'); ?></h5>
                                <p><?php echo date('M j, Y g:i A', strtotime($sale['sale_date'])); ?> • <?php echo $sale['payment_method']; ?></p>
                            </div>
                            <div class="sale-amount"><?php echo number_format($sale['total_price']); ?> TZS</div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-inbox"></i><br>
                        No recent sales found
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Top Products -->
        <div class="content-card">
            <div class="content-card-header">
                <i class="fas fa-star"></i>
                Top Products This Month
            </div>
            <div class="content-card-body">
                <?php if ($top_products && $top_products->num_rows > 0): ?>
                    <?php while ($product = $top_products->fetch_assoc()): ?>
                        <div class="top-product">
                            <div class="product-info">
                                <h5><?php echo htmlspecialchars($product['name']); ?></h5>
                                <div class="product-stats"><?php echo number_format($product['total_sold']); ?> units sold</div>
                            </div>
                            <div class="product-revenue"><?php echo number_format($product['revenue']); ?> TZS</div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-chart-pie"></i><br>
                        No sales data for this month
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Payment Methods Today -->
    <?php if ($payment_methods && $payment_methods->num_rows > 0): ?>
    <div class="content-card">
        <div class="content-card-header">
            <i class="fas fa-credit-card"></i>
            Payment Methods Today
        </div>
        <div class="content-card-body">
            <div class="payment-methods">
                <?php while ($method = $payment_methods->fetch_assoc()): ?>
                    <div class="payment-method">
                        <div class="method-info">
                            <h5><?php echo htmlspecialchars($method['payment_method']); ?></h5>
                        </div>
                        <div class="method-stats">
                            <div class="method-count"><?php echo number_format($method['count']); ?> transactions</div>
                            <div class="method-total"><?php echo number_format($method['total']); ?> TZS</div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>