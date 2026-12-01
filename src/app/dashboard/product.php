<?php
    require_once __DIR__ . "/../../connection/database.php";
    require_once __DIR__ . "/../layouts/auth_check.php";

    $categoryModel = new Category($conn);
    $productModel = new Product($conn);
    $uploadDir = __DIR__ . "/../../uploads/products/";

    // Handle Create
    if (isset($_POST["create_product"])) {
        $name = trim($_POST["name"] ?? "");
        $categoryId = !empty($_POST["category_id"]) ? (int) $_POST["category_id"] : null;
        $price = (float) ($_POST["price"] ?? 0);
        $description = trim($_POST["description"] ?? "");

        if (empty($name)) {
            Helper::alertAndRedirect("Product name is required!", "product.php");
        }

        $imageName = null;
        if (isset($_FILES["image"])) {
            $upload = $productModel->uploadImage($_FILES["image"], $uploadDir);
            if (!$upload["success"]) {
                Helper::alertAndRedirect($upload["error"], "product.php");
            }
            $imageName = $upload["filename"];
        }

        $msg = $productModel->create($categoryId, $name, $price, $imageName, $description)
            ? "Product created successfully!"
            : "Failed to create product!";
        Helper::alertAndRedirect($msg, "product.php");
    }

    // Handle Update
    if (isset($_POST["update_product"])) {
        $id = (int) ($_POST["id"] ?? 0);
        $name = trim($_POST["name"] ?? "");
        $categoryId = !empty($_POST["category_id"]) ? (int) $_POST["category_id"] : null;
        $price = (float) ($_POST["price"] ?? 0);
        $description = trim($_POST["description"] ?? "");
        $imageName = trim($_POST["existing_image"] ?? "");

        if ($id <= 0 || empty($name)) {
            Helper::alertAndRedirect("Invalid product data!", "product.php");
        }

        if (isset($_FILES["image"])) {
            $upload = $productModel->uploadImage($_FILES["image"], $uploadDir, $imageName);
            if (!$upload["success"]) {
                Helper::alertAndRedirect($upload["error"], "product.php");
            }
            $imageName = $upload["filename"];
        }

        $msg = $productModel->update($id, $categoryId, $name, $price, $imageName, $description)
            ? "Product updated successfully!"
            : "Failed to update product!";
        Helper::alertAndRedirect($msg, "product.php");
    }

    // Handle Delete
    if (isset($_GET["delete_id"])) {
        $id = (int) $_GET["delete_id"];
        if ($id <= 0) {
            Helper::alertAndRedirect("Invalid product ID!", "product.php");
        }
        $msg = $productModel->deleteWithImage($id, $uploadDir)
            ? "Product deleted successfully!"
            : "Failed to delete product!";
        Helper::alertAndRedirect($msg, "product.php");
    }

    // Fetch categories for dropdown & products with category name
    $categories = $categoryModel->findAll("name ASC");
    $products = $productModel->findAllWithCategory();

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
                                            src="../../uploads/products/<?= $prod["image"] ?>"
                                            alt="<?= $prod["name"] ?>"
                                            class="product-thumb"
                                        >
                                    <?php else: ?>
                                        <div class="product-thumb-placeholder">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?= $prod["name"] ?></td>
                                <td><span class="badge-soft badge-soft-info"><?= $prod["category_name"] ?? "Uncategorized" ?></span></td>
                                <td class="fw-semibold">$<?= number_format((float) $prod["price"], 2) ?></td>
                                <td class="text-muted" style="max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                    <?= $prod["description"] ?? "" ?>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button
                                            type="button"
                                            class="btn-action btn-edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editProductModal<?= $prod["id"] ?>"
                                            title="Edit"
                                        >
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        <a
                                            href="?delete_id=<?= $prod["id"] ?>"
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
            <form action="" method="POST" enctype="multipart/form-data">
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
                                    <option value="<?= $cat["id"] ?>"><?= $cat["name"] ?></option>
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

<!-- Edit Product Modals -->
<?php foreach ($products as $prod): ?>
    <div class="modal fade" id="editProductModal<?= $prod["id"] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-pencil-square me-2" style="color:#ca8a04"></i>Edit Product
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $prod["id"] ?>">
                        <input type="hidden" name="existing_image" value="<?= $prod["image"] ?? "" ?>">
                        <div class="mb-3">
                            <label for="edit_name_<?= $prod["id"] ?>" class="form-label">Product Name</label>
                            <input type="text" class="form-control" id="edit_name_<?= $prod["id"] ?>" name="name" value="<?= $prod["name"] ?>" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label for="edit_category_id_<?= $prod["id"] ?>" class="form-label">Category</label>
                                <select class="form-select" id="edit_category_id_<?= $prod["id"] ?>" name="category_id">
                                    <option value="">— Select —</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat["id"] ?>" <?= ($cat["id"] == $prod["category_id"]) ? "selected" : "" ?>>
                                            <?= $cat["name"] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label for="edit_price_<?= $prod["id"] ?>" class="form-label">Price</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="edit_price_<?= $prod["id"] ?>" name="price" value="<?= $prod["price"] ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_image_<?= $prod["id"] ?>" class="form-label">Change Image (optional)</label>
                            <input type="file" class="form-control" id="edit_image_<?= $prod["id"] ?>" name="image" accept="image/*">
                        </div>
                        <div class="mb-0">
                            <label for="edit_description_<?= $prod["id"] ?>" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_description_<?= $prod["id"] ?>" name="description" rows="2"><?= $prod["description"] ?? "" ?></textarea>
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
<?php endforeach; ?>

<?php include(__DIR__ . "/../layouts/footer.php"); ?>
