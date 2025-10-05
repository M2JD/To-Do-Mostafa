<?php
require_once __DIR__ . '/../config/database.php';

class Category {
    private $conn;
    private $table_name = "categories";

    public $id;
    public $user_id;
    public $name;
    public $color;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // إنشاء فئة جديدة
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET user_id=:user_id, name=:name, color=:color";

        $stmt = $this->conn->prepare($query);

        // تنظيف البيانات
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->color = htmlspecialchars(strip_tags($this->color));

        // ربط المعاملات
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":color", $this->color);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    // الحصول على جميع الفئات للمستخدم
    public function getCategoriesByUser($user_id) {
        $query = "SELECT c.*, COUNT(t.id) as task_count 
                  FROM " . $this->table_name . " c 
                  LEFT JOIN tasks t ON c.id = t.category_id AND t.status != 'Trash'
                  WHERE c.user_id = :user_id 
                  GROUP BY c.id 
                  ORDER BY c.name ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // الحصول على فئة واحدة
    public function getCategoryById($id, $user_id) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE id = :id AND user_id = :user_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->user_id = $row['user_id'];
            $this->name = $row['name'];
            $this->color = $row['color'];
            $this->created_at = $row['created_at'];
            return $row;
        }
        return false;
    }

    // تحديث فئة
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET name=:name, color=:color 
                  WHERE id=:id AND user_id=:user_id";

        $stmt = $this->conn->prepare($query);

        // تنظيف البيانات
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->color = htmlspecialchars(strip_tags($this->color));

        // ربط المعاملات
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":color", $this->color);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":user_id", $this->user_id);

        return $stmt->execute();
    }

    // حذف فئة
    public function delete($id, $user_id) {
        // التحقق من وجود مهام مرتبطة بهذه الفئة
        $checkQuery = "SELECT COUNT(*) as task_count FROM tasks 
                       WHERE category_id = :category_id AND user_id = :user_id AND status != 'Trash'";
        
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(":category_id", $id);
        $checkStmt->bindParam(":user_id", $user_id);
        $checkStmt->execute();
        
        $result = $checkStmt->fetch();
        
        if($result['task_count'] > 0) {
            return false; // لا يمكن حذف الفئة لوجود مهام مرتبطة بها
        }

        // حذف الفئة
        $query = "DELETE FROM " . $this->table_name . " 
                  WHERE id = :id AND user_id = :user_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":user_id", $user_id);

        return $stmt->execute();
    }

    // التحقق من وجود فئة بنفس الاسم للمستخدم
    public function categoryExists($name, $user_id, $exclude_id = null) {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE name = :name AND user_id = :user_id";
        
        if($exclude_id !== null) {
            $query .= " AND id != :exclude_id";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":user_id", $user_id);
        
        if($exclude_id !== null) {
            $stmt->bindParam(":exclude_id", $exclude_id);
        }
        
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    // الحصول على الألوان المتاحة
    public static function getAvailableColors() {
        return [
            '#007bff' => 'أزرق',
            '#28a745' => 'أخضر',
            '#dc3545' => 'أحمر',
            '#ffc107' => 'أصفر',
            '#6c757d' => 'رمادي',
            '#17a2b8' => 'تركوازي',
            '#6f42c1' => 'بنفسجي',
            '#fd7e14' => 'برتقالي',
            '#20c997' => 'أخضر فاتح',
            '#e83e8c' => 'وردي'
        ];
    }
}
?>
