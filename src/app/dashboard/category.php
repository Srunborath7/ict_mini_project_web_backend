<?php
    require_once __DIR__ . "/../../connection/database.php";
    require_once __DIR__ . "/../layouts/auth_check.php";

    $categoryModel = new Category($conn);

    // Handle Create
    if (isset($_POST["create_category"])) {
        $name = trim($_POST["name"] ?? "");
        $description = trim($_POST["description"] ?? "");
        if (empty($name)) {
            Helper::alertAndRedirect("Category name is required!", "category.php");
        }
        $msg = $categoryModel->create($name, $description) ? "Category created successfully!" : "Failed to create category!";
        Helper::alertAndRedirect($msg, "category.php");
    }

    // Handle Update
    if (isset($_POST["update_category"])) {
        $id = (int) ($_POST["id"] ?? 0);
        $name = trim($_POST["name"] ?? "");
        $description = trim($_POST["description"] ?? "");
        if ($id <= 0 || empty($name)) {
            Helper::alertAndRedirect("Invalid category data!", "category.php");
        }
        $msg = $categoryModel->update($id, $name, $description) ? "Category updated successfully!" : "Failed to update category!";
        Helper::alertAndRedirect($msg, "category.php");
    }

    // Handle Delete
    if (isset($_GET["delete_id"])) {
        $id = (int) $_GET["delete_id"];
        if ($id <= 0) {
            Helper::alertAndRedirect("Invalid category ID!", "category.php");
        }
        $msg = $categoryModel->delete($id) ? "Category deleted successfully!" : "Failed to delete category!";
        Helper::alertAndRedirect($msg, "category.php");
    }

    $categories = $categoryModel->findAll("id DESC");

    $pageTitle = "Categories";
    $activePage = "categories";

    include(__DIR__ . "/../layouts/header.php");
    include(__DIR__ . "/../layouts/sidebar.php");
?>

<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-center animate-in">
    <div class="d-flex align-items-center gap-3">
        <h4>Categories</h4>
        <span class="badge-soft badge-soft-primary"><?= count($categories) ?> total</span>
    </div>
    <button type="button" class="btn btn-gradient" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="bi bi-plus-lg me-1"></i> Add Category
    </button>
</div>

<!-- Category List -->
<div class="card table-card animate-in">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Created</th>
                        <th class="text-center pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($categories) > 0): ?>
                        <?php foreach ($categories as $i => $cat): ?>
                            <tr>
                                <td class="ps-4 text-muted"><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= $cat["name"] ?></td>
                                <td class="text-muted" style="max-width:300px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                    <?= $cat["description"] ?? "" ?>
                                </td>
                                <td class="text-muted small"><?= $cat["created_at"] ?></td>
                                <td class="text-center pe-4">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button
                                            type="button"
                                            class="btn-action btn-edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editCategoryModal<?= $cat["id"] ?>"
                                            title="Edit"
                                        >
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        <a
                                            href="?delete_id=<?= $cat["id"] ?>"
                                            class="btn-action btn-delete"
                                            onclick="return confirm('Are you sure you want to delete this category?')"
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
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-bookmark d-block"></i>
                                    <p class="mb-2">No categories yet</p>
                                    <button class="btn btn-gradient btn-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                                        <i class="bi bi-plus-lg me-1"></i> Add your first category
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

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-plus-circle me-2" style="color:#667eea"></i>Add Category
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="add_name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="add_name" name="name" placeholder="Enter category name" required>
                    </div>
                    <div class="mb-0">
                        <label for="add_description" class="form-label">Description</label>
                        <textarea class="form-control" id="add_description" name="description" rows="3" placeholder="Optional description"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius:10px;">Cancel</button>
                    <button type="submit" class="btn btn-gradient" name="create_category">
                        <i class="bi bi-check-lg me-1"></i> Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modals -->
<?php foreach ($categories as $cat): ?>
    <div class="modal fade" id="editCategoryModal<?= $cat["id"] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-pencil-square me-2" style="color:#ca8a04"></i>Edit Category
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $cat["id"] ?>">
                        <div class="mb-3">
                            <label for="edit_name_<?= $cat["id"] ?>" class="form-label">Category Name</label>
                            <input type="text" class="form-control" id="edit_name_<?= $cat["id"] ?>" name="name" value="<?= $cat["name"] ?>" required>
                        </div>
                        <div class="mb-0">
                            <label for="edit_description_<?= $cat["id"] ?>" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_description_<?= $cat["id"] ?>" name="description" rows="3"><?= $cat["description"] ?? "" ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius:10px;">Cancel</button>
                        <button type="submit" class="btn btn-warning" name="update_category" style="border-radius:10px; font-weight:600;">
                            <i class="bi bi-check-lg me-1"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<?php include(__DIR__ . "/../layouts/footer.php"); ?>
