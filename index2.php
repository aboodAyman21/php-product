<?php
session_start();

if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        [
            'id' => 1,
            'name' => 'laptop',
            'description' => 'Powerful laptop for business and study',
            'price' => 3500,
            'category' => 'electronics'
        ],
        [
            'id' => 2,
            'name' => 'PHP',
            'description' => 'Programming book to learn from scratch',
            'price' => 85.50,
            'category' => 'books'
        ]
    ];
}

$errors = [];
$submittedData = [];
$successMessage = '';
//  some catogoris
$categories = ['Electronics', 'Books', 'Clothing', 'Furniture', 'Other'];

// checked the form and summission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // clean the form
    foreach ($_POST as $key => $value) {
        $submittedData[$key] = trim(htmlspecialchars($value));
    }

    // Name Validation
    if (empty($submittedData['name'])) {
        $errors['name'] = 'Name the products';
    } elseif (strlen($submittedData['name']) < 3) {
        $errors['name'] = 'product name must be 3 characters at least';
    }

    // Description Validation
    if (empty($submittedData['description'])) {
        $errors['description'] = 'description products ';
    }

    // Price Validation 
    if (empty($submittedData['price'])) {
        $errors['price'] = 'Price products';
    } elseif (!is_numeric($submittedData['price']) || $submittedData['price'] <= 0) {
        $errors['price'] = 'price must be agrater than zero and Contains no text';
    }

    // Category Validation
    if (empty($submittedData['category'])) {
        $errors['category'] = 'category products ';
    } elseif (!in_array($submittedData['category'], $categories)) {
        $errors['category'] = 'The specified classification is incorrect.';
    }

    // check not error added the products
    if (empty($errors)) {
        // create new id to new products
        $ids = array_column($_SESSION['products'], 'id');
        $newId = !empty($ids) ? max($ids) + 1 : 1;

        // add the new  products
        $_SESSION['products'][] = [
            'id' => $newId,
            'name' => $submittedData['name'],
            'description' => $submittedData['description'],
            'price' => floatval($submittedData['price']),
            'category' => $submittedData['category']
        ];

        // add  Sucssecfuly products
        $successMessage = 'Add Successfully';

        // formated the send data
        $submittedData = [];

        // display the  message successfully
        $_SESSION['success_message'] = $successMessage;

        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

if (isset($_SESSION['success_message'])) {
    $successMessage = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

$products = $_SESSION['products'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .header {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 10px 10px;
        }

        .product-card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            margin-bottom: 20px;
            background: white;
            transition: transform 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .table th {
            background-color: #6a11cb;
            color: white;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2575fc 0%, #6a11cb 100%);
        }

        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .price {
            font-weight: bold;
            color: #28a745;
        }

        .category-badge {
            background-color: #6a11cb;
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 5px;
            font-size: 0.8rem;
        }

        .table-responsive::-webkit-scrollbar {
            height: 8px;
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: #6a11cb;
            border-radius: 4px;
        }
    </style>
</head>

<body>
    <div class="header text-center">
        <div class="container">
            <h1 class="display-4"><i class="bi bi-box-seam"></i> Product Management System </h1>
        </div>
    </div>

    <div class="container">
        <?php if (!empty($successMessage)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <?php echo $successMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors) && (isset($errors['name']) || isset($errors['description']) || isset($errors['price']) || isset($errors['category']))): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                There are errors in the form, please check them below.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-5">
                <div class="form-container">
                    <h3><i class="bi bi-plus-circle"></i> add new products</h3>
                    <form method="POST" action="" novalidate>
                        <div class="mb-3">
                            <label for="name" class="form-label">اسم المنتج</label>
                            <input type="text" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>"
                                id="name" name="name"
                                value="<?php echo isset($submittedData['name']) ? $submittedData['name'] : ''; ?>">
                            <?php if (isset($errors['name'])): ?>
                                <div class="invalid-feedback">
                                    <?php echo $errors['name']; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label"> description products</label>
                            <textarea class="form-control <?php echo isset($errors['description']) ? 'is-invalid' : ''; ?>"
                                id="description" name="description" rows="3"><?php echo isset($submittedData['description']) ? $submittedData['description'] : ''; ?></textarea>
                            <?php if (isset($errors['description'])): ?>
                                <div class="invalid-feedback">
                                    <?php echo $errors['description']; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label"> price products</label>
                            <input type="number" step="0.01" class="form-control <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>"
                                id="price" name="price"
                                value="<?php echo isset($submittedData['price']) ? $submittedData['price'] : ''; ?>">
                            <?php if (isset($errors['price'])): ?>
                                <div class="invalid-feedback">
                                    <?php echo $errors['price']; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label">categoray</label>
                            <select class="form-select <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>"
                                id="category" name="category">
                                <option value="">Check the cateogray</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category; ?>"
                                        <?php echo (isset($submittedData['category']) && $submittedData['category'] === $category) ? 'selected' : ''; ?>>
                                        <?php echo $category; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['category'])): ?>
                                <div class="invalid-feedback">
                                    <?php echo $errors['category']; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus-lg"></i> Add products
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-7">
                <div class="table-container">
                    <h3><i class="bi bi-list-check"></i> list of products (<?php echo count($products); ?>)</h3>
                    <?php if (count($products) > 0): ?>
                        <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                            <table class="table table-striped table-hover">
                                <thead class="sticky-top">
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Price</th>
                                        <th>Categoray</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td><?php echo $product['id']; ?></td>
                                            <td><?php echo $product['name']; ?></td>
                                            <td><?php echo $product['description']; ?></td>
                                            <td class="price"><?php echo number_format($product['price'], 2); ?> $</td>
                                            <td><span class="category-badge"><?php echo $product['category']; ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> There are no products added yet.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <footer class="text-center mt-5 mb-3 text-muted">
            <p>Created by Abdullah Duwaima &copy; <?php echo date("Y") ?> | Islamic University of Gaza - Faculty of Information Technology</p>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const alert = document.querySelector('.alert');
            if (alert) {
                setTimeout(function() {
                    alert.classList.remove('show');
                    alert.classList.add('fade');
                }, 5000);
            }


            const tableRows = document.querySelectorAll('tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.backgroundColor = '#f1f3ff';
                });
                row.addEventListener('mouseleave', function() {
                    this.style.backgroundColor = '';
                });
            });
        });
    </script>
</body>

</html>