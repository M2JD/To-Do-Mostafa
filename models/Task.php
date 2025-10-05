<?php
require_once __DIR__ . '/../config/database.php';

class Task {
    private $conn;
    private $table_name = "tasks";

    public $id;
    public $user_id;
    public $category_id;
    public $title;
    public $description;
    public $priority;
    public $status;
    public $due_date;
    public $completed_at;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // إنشاء مهمة جديدة
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET user_id=:user_id, category_id=:category_id, title=:title, 
                      description=:description, priority=:priority, due_date=:due_date";

        $stmt = $this->conn->prepare($query);

        // تنظيف البيانات
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));

        // ربط المعاملات
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":priority", $this->priority);
        $stmt->bindParam(":due_date", $this->due_date);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    // الحصول على جميع المهام للمستخدم
    public function getTasksByUser($user_id, $status = null, $category_id = null, $priority = null) {
        $query = "SELECT t.*, c.name as category_name, c.color as category_color 
                  FROM " . $this->table_name . " t 
                  LEFT JOIN categories c ON t.category_id = c.id 
                  WHERE t.user_id = :user_id";

        $params = [":user_id" => $user_id];

        if($status !== null) {
            $query .= " AND t.status = :status";
            $params[":status"] = $status;
        }

        if($category_id !== null) {
            $query .= " AND t.category_id = :category_id";
            $params[":category_id"] = $category_id;
        }

        if($priority !== null) {
            $query .= " AND t.priority = :priority";
            $params[":priority"] = $priority;
        }

        $query .= " ORDER BY t.created_at DESC";

        $stmt = $this->conn->prepare($query);
        foreach($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // الحصول على مهمة واحدة
    public function getTaskById($id, $user_id) {
        $query = "SELECT t.*, c.name as category_name, c.color as category_color 
                  FROM " . $this->table_name . " t 
                  LEFT JOIN categories c ON t.category_id = c.id 
                  WHERE t.id = :id AND t.user_id = :user_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->user_id = $row['user_id'];
            $this->category_id = $row['category_id'];
            $this->title = $row['title'];
            $this->description = $row['description'];
            $this->priority = $row['priority'];
            $this->status = $row['status'];
            $this->due_date = $row['due_date'];
            $this->completed_at = $row['completed_at'];
            $this->created_at = $row['created_at'];
            return $row;
        }
        return false;
    }

    // تحديث مهمة
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET category_id=:category_id, title=:title, description=:description, 
                      priority=:priority, due_date=:due_date, status=:status
                  WHERE id=:id AND user_id=:user_id";

        $stmt = $this->conn->prepare($query);

        // تنظيف البيانات
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));

        // ربط المعاملات
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":priority", $this->priority);
        $stmt->bindParam(":due_date", $this->due_date);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":user_id", $this->user_id);

        return $stmt->execute();
    }

    // حذف مهمة (نقلها للسلة)
    public function delete($id, $user_id) {
        $query = "UPDATE " . $this->table_name . " 
                  SET status = 'Trash' 
                  WHERE id = :id AND user_id = :user_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":user_id", $user_id);

        return $stmt->execute();
    }

    // حذف نهائي للمهمة
    public function permanentDelete($id, $user_id) {
        $query = "DELETE FROM " . $this->table_name . " 
                  WHERE id = :id AND user_id = :user_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":user_id", $user_id);

        return $stmt->execute();
    }

    // تحديث حالة المهمة
    public function updateStatus($id, $user_id, $status) {
        $query = "UPDATE " . $this->table_name . " 
                  SET status = :status";
        
        if($status === 'Done') {
            $query .= ", completed_at = NOW()";
        } else {
            $query .= ", completed_at = NULL";
        }
        
        $query .= " WHERE id = :id AND user_id = :user_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":user_id", $user_id);

        return $stmt->execute();
    }

    // البحث في المهام
    public function searchTasks($user_id, $search_term, $status = null) {
        $query = "SELECT t.*, c.name as category_name, c.color as category_color 
                  FROM " . $this->table_name . " t 
                  LEFT JOIN categories c ON t.category_id = c.id 
                  WHERE t.user_id = :user_id 
                  AND (t.title LIKE :search OR t.description LIKE :search)";

        $params = [
            ":user_id" => $user_id,
            ":search" => "%$search_term%"
        ];

        if($status !== null) {
            $query .= " AND t.status = :status";
            $params[":status"] = $status;
        }

        $query .= " ORDER BY t.created_at DESC";

        $stmt = $this->conn->prepare($query);
        foreach($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // الحصول على المهام المستحقة
    public function getDueTasks($user_id) {
        $query = "SELECT t.*, c.name as category_name, c.color as category_color 
                  FROM " . $this->table_name . " t 
                  LEFT JOIN categories c ON t.category_id = c.id 
                  WHERE t.user_id = :user_id 
                  AND t.status = 'Pending' 
                  AND t.due_date IS NOT NULL 
                  AND t.due_date <= NOW() 
                  ORDER BY t.due_date ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // الحصول على إحصائيات المهام
    public function getTaskStats($user_id) {
        $query = "SELECT 
                    COUNT(*) as total_tasks,
                    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending_tasks,
                    SUM(CASE WHEN status = 'Done' THEN 1 ELSE 0 END) as completed_tasks,
                    SUM(CASE WHEN status = 'Trash' THEN 1 ELSE 0 END) as trash_tasks,
                    SUM(CASE WHEN priority = 'High' AND status = 'Pending' THEN 1 ELSE 0 END) as high_priority_tasks
                  FROM " . $this->table_name . " 
                  WHERE user_id = :user_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        return $stmt->fetch();
    }

    // تحديث مهمة
    public function updateTask($id, $user_id, $title, $description, $category_id, $priority, $due_date) {
        $query = "UPDATE " . $this->table_name . " 
                  SET title = :title, 
                      description = :description, 
                      category_id = :category_id, 
                      priority = :priority, 
                      due_date = :due_date,
                      updated_at = NOW()
                  WHERE id = :id AND user_id = :user_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":title", $title);
        $stmt->bindParam(":description", $description);
        $stmt->bindParam(":category_id", $category_id);
        $stmt->bindParam(":priority", $priority);
        $stmt->bindParam(":due_date", $due_date);

        return $stmt->execute();
    }
}
?>
