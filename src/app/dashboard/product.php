<?php
include_once(__DIR__ . "/../../connection/database.php");
include(__DIR__ . "/../layouts/auth_check.php");

// Fetch categories for dropdown
$categories = [];
$catResult = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
if ($catResult) {
    while ($row = $catResult->fetch_assoc()) {
        $categories[] = $row;
    }
}

// Fetch all products with category name
$products = [];
$prodSql = "SELECT p.*, c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            ORDER BY p.id DESC";
$prodResult = $conn->query($prodSql);
if ($prodResult) {
    while ($row = $prodResult->fetch_assoc()) {
        $products[] = $row;
    }
}

$pageTitle = "Products";
$activePage = "products";

include(__DIR__ . "/../layouts/header.php");
include(__DIR__ . "/../layouts/sidebar.php");
?>

<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-center animate-in">
    <div class="d-flex align-items-center gap-3">
        <h4>Products</h4>
        <span class="badge-soft badge-soft-primary"><?= count($products) ?> total</span>
    </div>
    <button type="button" class="btn btn-gradient" data-bs-toggle="modal" data-bs-target="#addProductModal">
        <i class="bi bi-plus-lg me-1"></i> Add Product
    </button>
</div>

<!-- Product List -->
<div class="card table-card animate-in">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Description</th>
                        <th class="text-center pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $i => $prod): ?>
                            <tr>
                                <td class="ps-4 text-muted"><?= $i + 1 ?></td>
                                <td>
                                    <?php if (!empty($prod["image"])): ?>
                                        <img
                                            src="../../uploads/products/<?= htmlspecialchars($prod["image"]) ?>"
                                            alt="<?= htmlspecialchars($prod["name"]) ?>"
                                            class="product-thumb"
                                        >
                                    <?php else: ?>
                                        <div class="product-thumb-placeholder">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?= htmlspecialchars($prod["name"]) ?></td>
                                <td><span class="badge-soft badge-soft-info"><?= htmlspecialchars($prod["category_name"] ?? "Uncategorized") ?></span></td>
                                <td class="fw-semibold">$<?= number_format((float) $prod["price"], 2) ?></td>
                                <td class="text-muted" style="max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                    <?= htmlspecialchars($prod["description"] ?? "") ?>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button
                                            type="button"
                                            class="btn-action btn-edit edit-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editProductModal"
                                            data-id="<?= htmlspecialchars($prod["id"]) ?>"
                                            data-category_id="<?= htmlspecialchars($prod["category_id"] ?? "") ?>"
                                            data-name="<?= htmlspecialchars($prod["name"]) ?>"
                                            data-price="<?= htmlspecialchars($prod["price"]) ?>"
                                            data-image="<?= htmlspecialchars($prod["image"] ?? "") ?>"
                                            data-description="<?= htmlspecialchars($prod["description"] ?? "") ?>"
                                            title="Edit"
                                        >
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        <a
                                            href="../../services/product/delete_product.php?id=<?= htmlspecialchars($prod["id"]) ?>"
                                            class="btn-action btn-delete"
                                            onclick="return confirm('Are you sure you want to delete this product?')"
                                            title="Delete"
                                        >
                                            <i class="bi bi-trash-fill"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-box-seam d-block"></i>
                                    <p class="mb-2">No products yet</p>
                                    <button class="btn btn-gradient btn-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
                                        <i class="bi bi-plus-lg me-1"></i> Add your first product
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="../../services/product/create_product.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-plus-circle me-2" style="color:#667eea"></i>Add Product
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="add_name" class="form-label">Product Name</label>
                        <input type="text" class="form-control" id="add_name" name="name" placeholder="Enter product name" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="add_category_id" class="form-label">Category</label>
                            <select class="form-select" id="add_category_id" name="category_id">
                                <option value="">— Select —</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat["id"]) ?>"><?= htmlspecialchars($cat["name"]) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="add_price" class="form-label">Price</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="add_price" name="price" placeholder="0.00" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="add_image" class="form-label">Product Image</label>
                        <input type="file" class="form-control" id="add_image" name="image" accept="image/*">
                    </div>
                    <div class="mb-0">
                        <label for="add_description" class="form-label">Description</label>
                        <textarea class="form-control" id="add_description" name="description" rows="2" placeholder="Optional description"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius:10px;">Cancel</button>
                    <button type="submit" class="btn btn-gradient" name="create_product">
                        <i class="bi bi-check-lg me-1"></i> Save Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="../../services/product/update_product.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-pencil-square me-2" style="color:#ca8a04"></i>Edit Product
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="id">
                    <input type="hidden" id="edit_existing_image" name="existing_image">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Product Name</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="edit_category_id" class="form-label">Category</label>
                            <select class="form-select" id="edit_category_id" name="category_id">
                                <option value="">— Select —</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat["id"]) ?>"><?= htmlspecialchars($cat["name"]) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="edit_price" class="form-label">Price</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="edit_price" name="price" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_image" class="form-label">Change Image (optional)</label>
                        <input type="file" class="form-control" id="edit_image" name="image" accept="image/*">
                    </div>
                    <div class="mb-0">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius:10px;">Cancel</button>
                    <button type="submit" class="btn btn-warning" name="update_product" style="border-radius:10px; font-weight:600;">
                        <i class="bi bi-check-lg me-1"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.edit-btn').forEach(function (button) {
    button.addEventListener('click', function () {
        document.getElementById('edit_id').value = this.dataset.id;
        document.getElementById('edit_category_id').value = this.dataset.category_id;
        document.getElementById('edit_name').value = this.dataset.name;
        document.getElementById('edit_price').value = this.dataset.price;
        document.getElementById('edit_existing_image').value = this.dataset.image;
        document.getElementById('edit_description').value = this.dataset.description;
    });
});
</script>

<?php include(__DIR__ . "/../layouts/footer.php"); ?>
