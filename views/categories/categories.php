<!DOCTYPE html>
<html dir="rtl" lang="he">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ניהול קטגוריות - מערכת ניהול משימות</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/categories.css" rel="stylesheet">
    <link href="assets/css/mobile.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/official-navbar.css" rel="stylesheet">
</head>
<body>
    <!-- Modern Navbar سيتم إدراجه تلقائياً بواسطة JavaScript -->

    <!-- المحتوى الرئيسي -->
    <div class="container-fluid mt-4">
        <!-- شريط الأدوات -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="toolbar-card">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="mb-0">
                                <i class="fas fa-tags me-2"></i>
                                ניהול קטגוריות
                            </h4>
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="btn btn-primary" onclick="showAddCategoryModal()">
                                <i class="fas fa-plus me-1"></i>
                                הוסף קטגוריה
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- قائمة الفئات -->
        <div class="row">
            <div class="col-12">
                <div class="categories-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-tags me-2"></i>
                            קטגוריות
                            <span class="badge bg-primary ms-2"><?php echo count($categories); ?></span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if(!empty($categories)): ?>
                            <div class="categories-grid">
                                <?php foreach($categories as $category): ?>
                                <div class="category-item" data-category-id="<?php echo $category['id']; ?>">
                                    <div class="category-header">
                                        <div class="category-color" style="background-color: <?php echo $category['color']; ?>"></div>
                                        <div class="category-info">
                                            <h6 class="category-name"><?php echo htmlspecialchars($category['name']); ?></h6>
                                            <div class="category-stats">
                                                <span class="task-count">
                                                    <i class="fas fa-tasks me-1"></i>
                                                    <?php echo $category['task_count']; ?> משימות
                                                </span>
                                            </div>
                                        </div>
                                        <div class="category-actions">
                                            <button class="btn btn-sm btn-outline-primary" onclick="editCategory(<?php echo $category['id']; ?>)" title="ערוך">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteCategory(<?php echo $category['id']; ?>)" title="מחק">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="category-footer">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            נוצר: <?php echo date('Y-m-d', strtotime($category['created_at'])); ?>
                                        </small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                                <h5>אין קטגוריות</h5>
                                <p class="text-muted">התחל בהוספת קטגוריה חדשה לארגון המשימות שלך</p>
                                <button class="btn btn-primary" onclick="showAddCategoryModal()">
                                    <i class="fas fa-plus me-1"></i>
                                    הוסף קטגוריה
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- نموذج إضافة/تعديل فئة -->
    <div class="modal fade" id="categoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="categoryModalTitle">
                        <i class="fas fa-tag me-2"></i>
                        הוספת קטגוריה חדשה
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="categoryForm">
                    <div class="modal-body">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <input type="hidden" name="id" id="categoryId">
                        
                        <div class="mb-3">
                            <label for="categoryName" class="form-label">
                                <i class="fas fa-tag me-1"></i>
                                שם הקטגוריה
                            </label>
                            <input type="text" class="form-control" id="categoryName" name="name" required>
                            <div class="form-text">שם הקטגוריה חייב להיות ייחודי</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="categoryColor" class="form-label">
                                <i class="fas fa-palette me-1"></i>
                                צבע הקטגוריה
                            </label>
                            <div class="color-picker">
                                <input type="color" class="form-control form-control-color" id="categoryColor" name="color" value="#007bff">
                                <div class="color-options">
                                    <?php foreach($availableColors as $color => $label): ?>
                                    <button type="button" class="color-option" data-color="<?php echo $color; ?>" title="<?php echo $label; ?>">
                                        <span class="color-swatch" style="background-color: <?php echo $color; ?>"></span>
                                    </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="preview-section">
                            <h6>תצוגה מקדימה של הקטגוריה:</h6>
                            <div class="category-preview">
                                <div class="preview-color" id="previewColor"></div>
                                <span class="preview-name" id="previewName">שם הקטגוריה</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ביטול</button>
                        <button type="submit" class="btn btn-primary" id="categorySubmitBtn">
                            <i class="fas fa-save me-1"></i>
                            שמור
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Toast للرسائل -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="messageToast" class="toast" role="alert">
            <div class="toast-header">
                <i class="fas fa-info-circle text-primary me-2"></i>
                <strong class="me-auto">הודעה</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toastMessage">
                <!-- محتوى الرسالة -->
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/official-navbar.js"></script>
    <script src="assets/js/categories.js"></script>
    <script src="assets/js/mobile.js"></script>
    <script>
        function logout() {
            if (confirm('האם אתה בטוח שברצונך להתנתק?')) {
                const formData = new FormData();
                formData.append('action', 'logout');
                
                fetch('api/auth.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = data.redirect || 'index.php';
                    } else {
                        alert('שגיאה בהתנתקות: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    window.location.href = 'index.php';
                });
            }
        }
    </script>
</body>
</html>
