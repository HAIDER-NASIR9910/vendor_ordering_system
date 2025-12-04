<?php
include 'db.php';

// ------------------- HANDLE POST REQUESTS -------------------
$message = "";

// ----- Admin Staff -----
if (isset($_POST['add_admin'])) {
    // Changed admin_role to role_ to match DB schema
    $stmt = $pdo->prepare("INSERT INTO admin_staff (role_, field) VALUES (:role_, :field)");
    $stmt->execute(['role_'=>$_POST['role_'], 'field'=>$_POST['field']]);
    $message = "Admin added successfully!";
}
if (isset($_POST['update_admin'])) {
    // Changed admin_role to role_
    $stmt = $pdo->prepare("UPDATE admin_staff SET role_=:role_, field=:field WHERE admin_id=:admin_id");
    $stmt->execute(['admin_id'=>$_POST['admin_id'], 'role_'=>$_POST['role_'], 'field'=>$_POST['field']]);
    $message = "Admin updated successfully!";
}
if (isset($_POST['delete_admin'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM admin_staff WHERE admin_id=:admin_id");
        $stmt->execute(['admin_id'=>$_POST['admin_id']]);
        $message = "Admin deleted successfully!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $message = "Error: Cannot delete this admin because they are linked to vendors.";
        } else {
            $message = "Error: " . $e->getMessage();
        }
    }
}

// ----- Vendor Info -----
if (isset($_POST['add_vendor'])) {
    $stmt = $pdo->prepare("INSERT INTO vendor_info (vendor_name, shop_name, food_type, location, admin_id) VALUES (:vendor_name,:shop_name,:food_type,:location,:admin_id)");
    try {
        $stmt->execute([
            'vendor_name'=>$_POST['vendor_name'],
            'shop_name'=>$_POST['shop_name'],
            'food_type'=>$_POST['food_type'],
            'location'=>$_POST['location'],
            'admin_id'=>$_POST['admin_id']
        ]);
        $message = "Vendor added successfully!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $message = "Error: Vendor name or Shop name already exists.";
        } else {
            $message = "Error: " . $e->getMessage();
        }
    }
}
if (isset($_POST['update_vendor'])) {
    $stmt = $pdo->prepare("UPDATE vendor_info SET vendor_name=:vendor_name, shop_name=:shop_name, food_type=:food_type, location=:location, admin_id=:admin_id WHERE vendor_id=:vendor_id");
    try {
        $stmt->execute([
            'vendor_id'=>$_POST['vendor_id'],
            'vendor_name'=>$_POST['vendor_name'],
            'shop_name'=>$_POST['shop_name'],
            'food_type'=>$_POST['food_type'],
            'location'=>$_POST['location'],
            'admin_id'=>$_POST['admin_id']
        ]);
        $message = "Vendor updated successfully!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $message = "Error: Vendor name or Shop name already exists.";
        } else {
            $message = "Error: " . $e->getMessage();
        }
    }
}
if (isset($_POST['delete_vendor'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM vendor_info WHERE vendor_id=:vendor_id");
        $stmt->execute(['vendor_id'=>$_POST['vendor_id']]);
        $message = "Vendor deleted successfully!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $message = "Error: Cannot delete this vendor because they have associated data (Menu, Orders, etc.).";
        } else {
            $message = "Error: " . $e->getMessage();
        }
    }
}

// ----- Customers -----
if (isset($_POST['add_customer'])) {
    $stmt = $pdo->prepare("INSERT INTO customers (name_, user_name, contact_info, city) VALUES (:name_,:user_name,:contact_info,:city)");
    try {
        $stmt->execute([
            'name_'=>$_POST['name_'],
            'user_name'=>$_POST['user_name'],
            'contact_info'=>$_POST['contact_info'],
            'city'=>$_POST['city']
        ]);
        $message = "Customer added successfully!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $message = "Error: Username '{$_POST['user_name']}' already exists.";
        } else {
            $message = "Error: " . $e->getMessage();
        }
    }
}
if (isset($_POST['update_customer'])) {
    $stmt = $pdo->prepare("UPDATE customers SET name_=:name_, user_name=:user_name, contact_info=:contact_info, city=:city WHERE customer_id=:customer_id");
    try {
        $stmt->execute([
            'customer_id'=>$_POST['customer_id'],
            'name_'=>$_POST['name_'],
            'user_name'=>$_POST['user_name'],
            'contact_info'=>$_POST['contact_info'],
            'city'=>$_POST['city']
        ]);
        $message = "Customer updated successfully!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $message = "Error: Username '{$_POST['user_name']}' already exists.";
        } else {
            $message = "Error: " . $e->getMessage();
        }
    }
}
if (isset($_POST['delete_customer'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM customers WHERE customer_id=:customer_id");
        $stmt->execute(['customer_id'=>$_POST['customer_id']]);
        $message = "Customer deleted successfully!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $message = "Error: Cannot delete this customer because they have placed orders.";
        } else {
            $message = "Error: " . $e->getMessage();
        }
    }
}

// ----- Menu -----
if (isset($_POST['add_menu'])) {
    $stmt = $pdo->prepare("INSERT INTO menu (vendor_id, item_name, price) VALUES (:vendor_id,:item_name,:price)");
    $stmt->execute([
        'vendor_id'=>$_POST['vendor_id'],
        'item_name'=>$_POST['item_name'],
        'price'=>$_POST['price']
    ]);
    $message = "Menu item added successfully!";
}
if (isset($_POST['update_menu'])) {
    $stmt = $pdo->prepare("UPDATE menu SET vendor_id=:vendor_id, item_name=:item_name, price=:price WHERE menu_id=:menu_id");
    $stmt->execute([
        'menu_id'=>$_POST['menu_id'],
        'vendor_id'=>$_POST['vendor_id'],
        'item_name'=>$_POST['item_name'],
        'price'=>$_POST['price']
    ]);
    $message = "Menu item updated successfully!";
}
if (isset($_POST['delete_menu'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM menu WHERE menu_id=:menu_id");
        $stmt->execute(['menu_id'=>$_POST['menu_id']]);
        $message = "Menu item deleted successfully!";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// ----- Discount Coupons -----
if (isset($_POST['add_coupon'])) {
    $stmt = $pdo->prepare("INSERT INTO discount_coupons (code_, discount_percentage, expiry_date, vendor_id) VALUES (:code_,:discount_percentage,:expiry_date,:vendor_id)");
    try {
        $stmt->execute([
            'code_'=>$_POST['code_'],
            'discount_percentage'=>$_POST['discount_percentage'],
            'expiry_date'=>$_POST['expiry_date'],
            'vendor_id'=>$_POST['vendor_id']
        ]);
        $message = "Coupon added successfully!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $message = "Error: Coupon code '{$_POST['code_']}' already exists.";
        } else {
            $message = "Error: " . $e->getMessage();
        }
    }
}
if (isset($_POST['update_coupon'])) {
    $stmt = $pdo->prepare("UPDATE discount_coupons SET code_=:code_, discount_percentage=:discount_percentage, expiry_date=:expiry_date, vendor_id=:vendor_id WHERE coupon_id=:coupon_id");
    try {
        $stmt->execute([
            'coupon_id'=>$_POST['coupon_id'],
            'code_'=>$_POST['code_'],
            'discount_percentage'=>$_POST['discount_percentage'],
            'expiry_date'=>$_POST['expiry_date'],
            'vendor_id'=>$_POST['vendor_id']
        ]);
        $message = "Coupon updated successfully!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $message = "Error: Coupon code '{$_POST['code_']}' already exists.";
        } else {
            $message = "Error: " . $e->getMessage();
        }
    }
}
if (isset($_POST['delete_coupon'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM discount_coupons WHERE coupon_id=:coupon_id");
        $stmt->execute(['coupon_id'=>$_POST['coupon_id']]);
        $message = "Coupon deleted successfully!";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// ----- Orders -----
if (isset($_POST['add_order'])) {
    $stmt = $pdo->prepare("INSERT INTO orders (customer_id, vendor_id, order_date, total_amount, payment_method) VALUES (:customer_id,:vendor_id,:order_date,:total_amount,:payment_method)");
    $stmt->execute([
        'customer_id'=>$_POST['customer_id'],
        'vendor_id'=>$_POST['vendor_id'],
        'order_date'=>$_POST['order_date'],
        'total_amount'=>$_POST['total_amount'],
        'payment_method'=>$_POST['payment_method']
    ]);
    $message = "Order added successfully!";
}
if (isset($_POST['update_order'])) {
    $stmt = $pdo->prepare("UPDATE orders SET customer_id=:customer_id, vendor_id=:vendor_id, order_date=:order_date, total_amount=:total_amount, payment_method=:payment_method WHERE order_id=:order_id");
    $stmt->execute([
        'order_id'=>$_POST['order_id'],
        'customer_id'=>$_POST['customer_id'],
        'vendor_id'=>$_POST['vendor_id'],
        'order_date'=>$_POST['order_date'],
        'total_amount'=>$_POST['total_amount'],
        'payment_method'=>$_POST['payment_method']
    ]);
    $message = "Order updated successfully!";
}
if (isset($_POST['delete_order'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM orders WHERE order_id=:order_id");
        $stmt->execute(['order_id'=>$_POST['order_id']]);
        $message = "Order deleted successfully!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $message = "Error: Cannot delete this order because it has associated reviews or data.";
        } else {
            $message = "Error: " . $e->getMessage();
        }
    }
}

// ----- Reviews -----
if (isset($_POST['add_review'])) {
    $stmt = $pdo->prepare("INSERT INTO reviews (customer_id, vendor_id, order_id, rating) VALUES (:customer_id,:vendor_id,:order_id,:rating)");
    $stmt->execute([
        'customer_id'=>$_POST['customer_id'],
        'vendor_id'=>$_POST['vendor_id'],
        'order_id'=>$_POST['order_id'],
        'rating'=>$_POST['rating']
    ]);
    $message = "Review added successfully!";
}
if (isset($_POST['update_review'])) {
    $stmt = $pdo->prepare("UPDATE reviews SET customer_id=:customer_id, vendor_id=:vendor_id, order_id=:order_id, rating=:rating WHERE review_id=:review_id");
    $stmt->execute([
        'review_id'=>$_POST['review_id'],
        'customer_id'=>$_POST['customer_id'],
        'vendor_id'=>$_POST['vendor_id'],
        'order_id'=>$_POST['order_id'],
        'rating'=>$_POST['rating']
    ]);
    $message = "Review updated successfully!";
}
if (isset($_POST['delete_review'])) {
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE review_id=:review_id");
    $stmt->execute(['review_id'=>$_POST['review_id']]);
    $message = "Review deleted successfully!";
}

// ----- Daily Sales -----
if (isset($_POST['add_sale'])) {
    $stmt = $pdo->prepare("INSERT INTO daily_sales (vendor_id, date_, total_sales) VALUES (:vendor_id,:date_,:total_sales)");
    $stmt->execute([
        'vendor_id'=>$_POST['vendor_id'],
        'date_'=>$_POST['date_'],
        'total_sales'=>$_POST['total_sales']
    ]);
    $message = "Sale record added successfully!";
}
if (isset($_POST['update_sale'])) {
    $stmt = $pdo->prepare("UPDATE daily_sales SET vendor_id=:vendor_id, date_=:date_, total_sales=:total_sales WHERE sale_id=:sale_id");
    $stmt->execute([
        'sale_id'=>$_POST['sale_id'],
        'vendor_id'=>$_POST['vendor_id'],
        'date_'=>$_POST['date_'],
        'total_sales'=>$_POST['total_sales']
    ]);
    $message = "Sale record updated successfully!";
}
if (isset($_POST['delete_sale'])) {
    $stmt = $pdo->prepare("DELETE FROM daily_sales WHERE sale_id=:sale_id");
    $stmt->execute(['sale_id'=>$_POST['sale_id']]);
    $message = "Sale record deleted successfully!";
}

// ------------------- FETCH DATA -------------------
$section = isset($_GET['section']) ? $_GET['section'] : 'dashboard';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$edit_id = isset($_GET['id']) ? $_GET['id'] : null;

$data = [];
$edit_data = null;

switch ($section) {
    case 'dashboard':
        $total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
        $today_sales = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE DATE(order_date) = CURDATE()")->fetchColumn() ?: 0;
        $active_vendors = $pdo->query("SELECT COUNT(*) FROM vendor_info")->fetchColumn();
        $total_customers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
        // Top vendors
        $top_vendors = $pdo->query("SELECT v.vendor_name, COUNT(o.order_id) as order_count, SUM(o.total_amount) as revenue FROM vendor_info v LEFT JOIN orders o ON v.vendor_id = o.vendor_id GROUP BY v.vendor_id ORDER BY revenue DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
        // Recent orders
        $recent_orders = $pdo->query("SELECT o.*, c.name_ as customer_name, v.vendor_name FROM orders o LEFT JOIN customers c ON o.customer_id = c.customer_id LEFT JOIN vendor_info v ON o.vendor_id = v.vendor_id ORDER BY o.order_date DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
        break;
    case 'admin':
        $data = $pdo->query("SELECT * FROM admin_staff")->fetchAll(PDO::FETCH_ASSOC);
        if ($action == 'edit' && $edit_id) {
            $stmt = $pdo->prepare("SELECT * FROM admin_staff WHERE admin_id = ?");
            $stmt->execute([$edit_id]);
            $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        break;
    case 'vendors':
        $data = $pdo->query("SELECT * FROM vendor_info")->fetchAll(PDO::FETCH_ASSOC);
        if ($action == 'edit' && $edit_id) {
            $stmt = $pdo->prepare("SELECT * FROM vendor_info WHERE vendor_id = ?");
            $stmt->execute([$edit_id]);
            $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        break;
    case 'customers':
        $data = $pdo->query("SELECT * FROM customers")->fetchAll(PDO::FETCH_ASSOC);
        if ($action == 'edit' && $edit_id) {
            $stmt = $pdo->prepare("SELECT * FROM customers WHERE customer_id = ?");
            $stmt->execute([$edit_id]);
            $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        break;
    case 'menu':
        $data = $pdo->query("SELECT * FROM menu")->fetchAll(PDO::FETCH_ASSOC);
        if ($action == 'edit' && $edit_id) {
            $stmt = $pdo->prepare("SELECT * FROM menu WHERE menu_id = ?");
            $stmt->execute([$edit_id]);
            $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        break;
    case 'coupons':
        $data = $pdo->query("SELECT * FROM discount_coupons")->fetchAll(PDO::FETCH_ASSOC);
        if ($action == 'edit' && $edit_id) {
            $stmt = $pdo->prepare("SELECT * FROM discount_coupons WHERE coupon_id = ?");
            $stmt->execute([$edit_id]);
            $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        break;
    case 'orders':
        $data = $pdo->query("SELECT * FROM orders")->fetchAll(PDO::FETCH_ASSOC);
        if ($action == 'edit' && $edit_id) {
            $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = ?");
            $stmt->execute([$edit_id]);
            $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        break;
    case 'reviews':
        $data = $pdo->query("SELECT * FROM reviews")->fetchAll(PDO::FETCH_ASSOC);
        if ($action == 'edit' && $edit_id) {
            $stmt = $pdo->prepare("SELECT * FROM reviews WHERE review_id = ?");
            $stmt->execute([$edit_id]);
            $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        break;
    case 'sales':
        $data = $pdo->query("SELECT * FROM daily_sales")->fetchAll(PDO::FETCH_ASSOC);
        if ($action == 'edit' && $edit_id) {
            $stmt = $pdo->prepare("SELECT * FROM daily_sales WHERE sale_id = ?");
            $stmt->execute([$edit_id]);
            $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        break;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodHub Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3B82F6;
            --primary-dark: #2563EB;
            --secondary: #10B981;
            --bg-body: #F3F4F6;
            --bg-card: #FFFFFF;
            --text-main: #111827;
            --text-muted: #6B7280;
            --border: #E5E7EB;
            --danger: #EF4444;
            --warning: #F59E0B;
            --info: #3B82F6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background-color: var(--bg-card);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 50;
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
        }

        .logo-text {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .sidebar-nav {
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            overflow-y: auto;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-item:hover, .nav-item.active {
            background-color: #EFF6FF;
            color: var(--primary);
        }

        .nav-icon {
            width: 20px;
            height: 20px;
        }

        /* Mobile Toggle */
        .mobile-menu-checkbox {
            display: none;
        }

        .mobile-menu-btn {
            display: none;
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            background-color: var(--primary);
            color: white;
            padding: 1rem;
            border-radius: 50%;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            z-index: 100;
            cursor: pointer;
        }

        .mobile-menu-btn svg {
            width: 24px;
            height: 24px;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 2rem;
            width: calc(100% - 260px);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 0.25rem;
        }

        .text-muted {
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        /* Cards */
        .card {
            background-color: var(--bg-card);
            border-radius: 1rem;
            border: 1px solid var(--border);
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .card-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-header-full {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
        }
        
        .card-header-full h3 {
            font-size: 1.125rem;
            font-weight: 600;
        }

        .card-content {
            padding: 1.5rem;
        }

        .card-title-sm {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-muted);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-value {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 0.5rem;
        }

        .stat-change {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.875rem;
            color: var(--secondary);
        }
        
        .stat-change.negative {
            color: var(--danger);
        }

        /* Tables */
        .table-container {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .data-table th {
            background-color: #F9FAFB;
            padding: 0.75rem 1.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
        }

        .data-table td {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border);
            color: var(--text-main);
            font-size: 0.875rem;
        }

        .data-table tr:hover td {
            background-color: #F9FAFB;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge-success { background-color: #D1FAE5; color: #065F46; }
        .badge-warning { background-color: #FEF3C7; color: #92400E; }
        .badge-danger { background-color: #FEE2E2; color: #991B1B; }
        .badge-info { background-color: #DBEAFE; color: #1E40AF; }
        .badge-purple { background-color: #EDE9FE; color: #5B21B6; }
        .badge-secondary { background-color: #F3F4F6; color: #374151; }

        /* Forms */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-main);
        }

        .form-control {
            width: 100%;
            padding: 0.625rem;
            border: 1px solid var(--border);
            border-radius: 0.5rem;
            font-size: 0.875rem;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
        }

        .btn-danger {
            background-color: #FEE2E2;
            color: var(--danger);
        }
        
        .btn-danger:hover {
            background-color: #FECACA;
        }

        .btn-edit {
            color: var(--primary);
            margin-right: 0.5rem;
            text-decoration: none;
        }

        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            background-color: #D1FAE5;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .mobile-menu-checkbox:checked ~ .sidebar {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            
            .mobile-menu-btn {
                display: flex;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Toggle -->
    <input type="checkbox" id="mobile-menu-toggle" class="mobile-menu-checkbox">
    
    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-container">
                <svg class="logo-icon" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="32" cy="32" r="30" fill="#3B82F6" opacity="0.1"/>
                    <path d="M32 12 L38 24 L50 26 L41 35 L43 47 L32 41 L21 47 L23 35 L14 26 L26 24 Z" fill="#3B82F6"/>
                    <circle cx="32" cy="28" r="8" fill="#10B981"/>
                    <rect x="28" y="36" width="8" height="12" rx="2" fill="#F59E0B"/>
                </svg>
                <span class="logo-text">FoodHub</span>
            </div>
        </div>
        
        <nav class="sidebar-nav">
            <a href="?section=dashboard" class="nav-item <?php echo $section == 'dashboard' ? 'active' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                <span>Dashboard</span>
            </a>
            
            <a href="?section=customers" class="nav-item <?php echo $section == 'customers' ? 'active' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87m-4-12a4 4 0 0 1 0 7.75"/>
                </svg>
                <span>Customers</span>
            </a>
            
            <a href="?section=orders" class="nav-item <?php echo $section == 'orders' ? 'active' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
                <span>Orders</span>
            </a>
            
            <a href="?section=vendors" class="nav-item <?php echo $section == 'vendors' ? 'active' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <path d="M9 22V12h6v10"/>
                </svg>
                <span>Vendors</span>
            </a>
            
            <a href="?section=menu" class="nav-item <?php echo $section == 'menu' ? 'active' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7"/>
                    <rect x="14" y="3" width="7" height="7"/>
                    <rect x="14" y="14" width="7" height="7"/>
                    <rect x="3" y="14" width="7" height="7"/>
                </svg>
                <span>Menu</span>
            </a>
            
            <a href="?section=coupons" class="nav-item <?php echo $section == 'coupons' ? 'active' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                    <line x1="7" y1="7" x2="7.01" y2="7"/>
                </svg>
                <span>Coupons</span>
            </a>
            
            <a href="?section=sales" class="nav-item <?php echo $section == 'sales' ? 'active' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="20" x2="12" y2="10"/>
                    <line x1="18" y1="20" x2="18" y2="4"/>
                    <line x1="6" y1="20" x2="6" y2="16"/>
                </svg>
                <span>Daily Sales</span>
            </a>

            <a href="?section=reviews" class="nav-item <?php echo $section == 'reviews' ? 'active' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
                <span>Reviews</span>
            </a>
            
            <a href="?section=admin" class="nav-item <?php echo $section == 'admin' ? 'active' : ''; ?>">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="8.5" cy="7" r="4"/>
                    <line x1="20" y1="8" x2="20" y2="14"/>
                    <line x1="23" y1="11" x2="17" y2="11"/>
                </svg>
                <span>Admin</span>
            </a>
        </nav>
    </aside>

    <!-- Mobile Menu Button -->
    <label for="mobile-menu-toggle" class="mobile-menu-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="12" x2="21" y2="12"/>
            <line x1="3" y1="6" x2="21" y2="6"/>
            <line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
    </label>

    <!-- Main Content Area -->
    <main class="main-content">
        
        <?php if ($section == 'dashboard'): ?>
            <div class="page-header">
                <div>
                    <h1>Dashboard Overview</h1>
                    <p class="text-muted">Welcome to your food ordering management system</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="card">
                    <div class="card-header">
                        <span class="card-title-sm">Total Orders</span>
                        <svg class="icon-muted" style="width:24px;height:24px;color:var(--text-muted)" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                    </div>
                    <div class="card-content">
                        <div class="stat-value"><?php echo number_format($total_orders); ?></div>
                        <div class="stat-change">Total orders to date</div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <span class="card-title-sm">Today's Sales</span>
                        <svg class="icon-muted" style="width:24px;height:24px;color:var(--text-muted)" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="1" x2="12" y2="23"/>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </div>
                    <div class="card-content">
                        <div class="stat-value">$<?php echo number_format($today_sales, 2); ?></div>
                        <div class="stat-change">Revenue for today</div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <span class="card-title-sm">Active Vendors</span>
                        <svg class="icon-muted" style="width:24px;height:24px;color:var(--text-muted)" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        </svg>
                    </div>
                    <div class="card-content">
                        <div class="stat-value"><?php echo number_format($active_vendors); ?></div>
                        <p class="text-muted">Registered partners</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <span class="card-title-sm">Total Customers</span>
                        <svg class="icon-muted" style="width:24px;height:24px;color:var(--text-muted)" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                        </svg>
                    </div>
                    <div class="card-content">
                        <div class="stat-value"><?php echo number_format($total_customers); ?></div>
                        <p class="text-muted">Registered users</p>
                    </div>
                </div>
            </div>

            <!-- Top Vendors & Recent Orders -->
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="card">
                    <div class="card-header-full">
                        <h3>Top Vendors</h3>
                    </div>
                    <div class="card-content">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Vendor</th>
                                    <th>Orders</th>
                                    <th>Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($top_vendors as $v): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($v['vendor_name']); ?></td>
                                    <td><?php echo $v['order_count']; ?></td>
                                    <td>$<?php echo number_format($v['revenue'], 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header-full">
                        <h3>Recent Orders</h3>
                    </div>
                    <div class="card-content">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_orders as $o): ?>
                                <tr>
                                    <td>#<?php echo $o['order_id']; ?></td>
                                    <td><?php echo htmlspecialchars($o['customer_name']); ?></td>
                                    <td>$<?php echo number_format($o['total_amount'], 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- CRUD Sections -->
            <div class="page-header">
                <div>
                    <h1><?php echo ucfirst($section); ?> Management</h1>
                    <p class="text-muted">Manage your <?php echo $section; ?> records</p>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert"><?php echo $message; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header-full">
                    <h3><?php echo $edit_data ? 'Edit Record' : 'Add New Record'; ?></h3>
                </div>
                <div class="card-content">
                    <form method="POST" action="?section=<?php echo $section; ?>">
                        <?php if ($section == 'admin'): ?>
                            <input type="hidden" name="<?php echo $edit_data ? 'update_admin' : 'add_admin'; ?>" value="1">
                            <?php if ($edit_data): ?><input type="hidden" name="admin_id" value="<?php echo $edit_data['admin_id']; ?>"><?php endif; ?>
                            <div class="form-group">
                                <label class="form-label">Role</label>
                                <input type="text" name="role_" class="form-control" required value="<?php echo $edit_data['role_'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Field</label>
                                <input type="text" name="field" class="form-control" required value="<?php echo $edit_data['field'] ?? ''; ?>">
                            </div>

                        <?php elseif ($section == 'vendors'): ?>
                            <input type="hidden" name="<?php echo $edit_data ? 'update_vendor' : 'add_vendor'; ?>" value="1">
                            <?php if ($edit_data): ?><input type="hidden" name="vendor_id" value="<?php echo $edit_data['vendor_id']; ?>"><?php endif; ?>
                            <div class="form-group">
                                <label class="form-label">Vendor Name</label>
                                <input type="text" name="vendor_name" class="form-control" required value="<?php echo $edit_data['vendor_name'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Shop Name</label>
                                <input type="text" name="shop_name" class="form-control" required value="<?php echo $edit_data['shop_name'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Food Type</label>
                                <input type="text" name="food_type" class="form-control" required value="<?php echo $edit_data['food_type'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-control" required value="<?php echo $edit_data['location'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Admin ID</label>
                                <input type="number" name="admin_id" class="form-control" required value="<?php echo $edit_data['admin_id'] ?? ''; ?>">
                            </div>

                        <?php elseif ($section == 'customers'): ?>
                            <input type="hidden" name="<?php echo $edit_data ? 'update_customer' : 'add_customer'; ?>" value="1">
                            <?php if ($edit_data): ?><input type="hidden" name="customer_id" value="<?php echo $edit_data['customer_id']; ?>"><?php endif; ?>
                            <div class="form-group">
                                <label class="form-label">Name</label>
                                <input type="text" name="name_" class="form-control" required value="<?php echo $edit_data['name_'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Username</label>
                                <input type="text" name="user_name" class="form-control" required value="<?php echo $edit_data['user_name'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Contact Info</label>
                                <input type="text" name="contact_info" class="form-control" required value="<?php echo $edit_data['contact_info'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" required value="<?php echo $edit_data['city'] ?? ''; ?>">
                            </div>

                        <?php elseif ($section == 'menu'): ?>
                            <input type="hidden" name="<?php echo $edit_data ? 'update_menu' : 'add_menu'; ?>" value="1">
                            <?php if ($edit_data): ?><input type="hidden" name="menu_id" value="<?php echo $edit_data['menu_id']; ?>"><?php endif; ?>
                            <div class="form-group">
                                <label class="form-label">Vendor ID</label>
                                <input type="number" name="vendor_id" class="form-control" required value="<?php echo $edit_data['vendor_id'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Item Name</label>
                                <input type="text" name="item_name" class="form-control" required value="<?php echo $edit_data['item_name'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Price</label>
                                <input type="number" step="0.01" name="price" class="form-control" required value="<?php echo $edit_data['price'] ?? ''; ?>">
                            </div>

                        <?php elseif ($section == 'coupons'): ?>
                            <input type="hidden" name="<?php echo $edit_data ? 'update_coupon' : 'add_coupon'; ?>" value="1">
                            <?php if ($edit_data): ?><input type="hidden" name="coupon_id" value="<?php echo $edit_data['coupon_id']; ?>"><?php endif; ?>
                            <div class="form-group">
                                <label class="form-label">Code</label>
                                <input type="text" name="code_" class="form-control" required value="<?php echo $edit_data['code_'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Discount %</label>
                                <input type="number" step="0.01" name="discount_percentage" class="form-control" required value="<?php echo $edit_data['discount_percentage'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Expiry Date</label>
                                <input type="date" name="expiry_date" class="form-control" required value="<?php echo $edit_data['expiry_date'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Vendor ID</label>
                                <input type="number" name="vendor_id" class="form-control" required value="<?php echo $edit_data['vendor_id'] ?? ''; ?>">
                            </div>

                        <?php elseif ($section == 'orders'): ?>
                            <input type="hidden" name="<?php echo $edit_data ? 'update_order' : 'add_order'; ?>" value="1">
                            <?php if ($edit_data): ?><input type="hidden" name="order_id" value="<?php echo $edit_data['order_id']; ?>"><?php endif; ?>
                            <div class="form-group">
                                <label class="form-label">Customer ID</label>
                                <input type="number" name="customer_id" class="form-control" required value="<?php echo $edit_data['customer_id'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Vendor ID</label>
                                <input type="number" name="vendor_id" class="form-control" required value="<?php echo $edit_data['vendor_id'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Order Date</label>
                                <input type="date" name="order_date" class="form-control" required value="<?php echo $edit_data['order_date'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Total Amount</label>
                                <input type="number" step="0.01" name="total_amount" class="form-control" required value="<?php echo $edit_data['total_amount'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Payment Method</label>
                                <input type="text" name="payment_method" class="form-control" required value="<?php echo $edit_data['payment_method'] ?? ''; ?>">
                            </div>

                        <?php elseif ($section == 'reviews'): ?>
                            <input type="hidden" name="<?php echo $edit_data ? 'update_review' : 'add_review'; ?>" value="1">
                            <?php if ($edit_data): ?><input type="hidden" name="review_id" value="<?php echo $edit_data['review_id']; ?>"><?php endif; ?>
                            <div class="form-group">
                                <label class="form-label">Customer ID</label>
                                <input type="number" name="customer_id" class="form-control" required value="<?php echo $edit_data['customer_id'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Vendor ID</label>
                                <input type="number" name="vendor_id" class="form-control" required value="<?php echo $edit_data['vendor_id'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Order ID</label>
                                <input type="number" name="order_id" class="form-control" required value="<?php echo $edit_data['order_id'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Rating</label>
                                <input type="number" name="rating" class="form-control" required value="<?php echo $edit_data['rating'] ?? ''; ?>">
                            </div>

                        <?php elseif ($section == 'sales'): ?>
                            <input type="hidden" name="<?php echo $edit_data ? 'update_sale' : 'add_sale'; ?>" value="1">
                            <?php if ($edit_data): ?><input type="hidden" name="sale_id" value="<?php echo $edit_data['sale_id']; ?>"><?php endif; ?>
                            <div class="form-group">
                                <label class="form-label">Vendor ID</label>
                                <input type="number" name="vendor_id" class="form-control" required value="<?php echo $edit_data['vendor_id'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Date</label>
                                <input type="date" name="date_" class="form-control" required value="<?php echo $edit_data['date_'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Total Sales</label>
                                <input type="number" step="0.01" name="total_sales" class="form-control" required value="<?php echo $edit_data['total_sales'] ?? ''; ?>">
                            </div>
                        <?php endif; ?>

                        <div style="margin-top: 1rem;">
                            <button type="submit" class="btn btn-primary"><?php echo $edit_data ? 'Update Record' : 'Add Record'; ?></button>
                            <?php if ($edit_data): ?>
                                <a href="?section=<?php echo $section; ?>" class="btn btn-danger" style="margin-left: 0.5rem;">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header-full">
                    <h3>All Records</h3>
                </div>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <?php if (!empty($data)): ?>
                                    <?php foreach (array_keys($data[0]) as $key): ?>
                                        <th><?php echo ucfirst(str_replace('_', ' ', $key)); ?></th>
                                    <?php endforeach; ?>
                                    <th>Actions</th>
                                <?php else: ?>
                                    <th>No Data Found</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data as $row): ?>
                                <tr>
                                    <?php foreach ($row as $value): ?>
                                        <td><?php echo htmlspecialchars($value); ?></td>
                                    <?php endforeach; ?>
                                    <td>
                                        <?php 
                                            // Determine ID column name based on section
                                            $id_col = '';
                                            if ($section == 'admin') $id_col = 'admin_id';
                                            elseif ($section == 'vendors') $id_col = 'vendor_id';
                                            elseif ($section == 'customers') $id_col = 'customer_id';
                                            elseif ($section == 'menu') $id_col = 'menu_id';
                                            elseif ($section == 'coupons') $id_col = 'coupon_id';
                                            elseif ($section == 'orders') $id_col = 'order_id';
                                            elseif ($section == 'reviews') $id_col = 'review_id';
                                            elseif ($section == 'sales') $id_col = 'sale_id';
                                        ?>
                                        <a href="?section=<?php echo $section; ?>&action=edit&id=<?php echo $row[$id_col]; ?>" class="btn-edit">✏️ Edit</a>
                                        
                                        <form method="POST" action="?section=<?php echo $section; ?>" style="display:inline;">
                                            <?php 
                                                $delete_key = 'delete_' . substr($section, 0, -1); // Default remove last char
                                                if ($section == 'admin') $delete_key = 'delete_admin';
                                                if ($section == 'vendors') $delete_key = 'delete_vendor';
                                                if ($section == 'customers') $delete_key = 'delete_customer';
                                                if ($section == 'menu') $delete_key = 'delete_menu';
                                                if ($section == 'coupons') $delete_key = 'delete_coupon';
                                                if ($section == 'orders') $delete_key = 'delete_order';
                                                if ($section == 'reviews') $delete_key = 'delete_review';
                                                if ($section == 'sales') $delete_key = 'delete_sale';
                                            ?>
                                            <input type="hidden" name="<?php echo $delete_key; ?>" value="1">
                                            <input type="hidden" name="<?php echo $id_col; ?>" value="<?php echo $row[$id_col]; ?>">
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">🗑️</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
