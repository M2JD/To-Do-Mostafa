document.addEventListener('DOMContentLoaded', function() {
    const editForm = document.getElementById('editTaskForm');
    const messageToast = document.getElementById('messageToast');
    const toastMessage = document.getElementById('toastMessage');

    // عرض رسالة
    function showMessage(message, type = 'info') {
        toastMessage.textContent = message;
        
        // تغيير لون الرسالة حسب النوع
        const toastHeader = messageToast.querySelector('.toast-header');
        const icon = toastHeader.querySelector('i');
        
        toastHeader.className = 'toast-header';
        icon.className = 'fas me-2';
        
        switch(type) {
            case 'success':
                toastHeader.classList.add('text-success');
                icon.classList.add('fa-check-circle', 'text-success');
                break;
            case 'error':
                toastHeader.classList.add('text-danger');
                icon.classList.add('fa-exclamation-circle', 'text-danger');
                break;
            case 'warning':
                toastHeader.classList.add('text-warning');
                icon.classList.add('fa-exclamation-triangle', 'text-warning');
                break;
            default:
                toastHeader.classList.add('text-primary');
                icon.classList.add('fa-info-circle', 'text-primary');
        }
        
        const toast = new bootstrap.Toast(messageToast);
        toast.show();
    }

    // إرسال النموذج
    editForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const taskId = document.getElementById('taskId').value;
        const formData = new FormData();
        
        // جمع بيانات النموذج
        formData.append('title', document.getElementById('title').value.trim());
        formData.append('description', document.getElementById('description').value.trim());
        formData.append('category_id', document.getElementById('category').value);
        formData.append('priority', document.getElementById('priority').value);
        formData.append('due_date', document.getElementById('dueDate').value);
        
        // التحقق من البيانات المطلوبة
        if (!formData.get('title')) {
            showMessage('כותרת המשימה נדרשת', 'error');
            return;
        }
        
        // إرسال الطلب
        fetch(`api/tasks.php?action=update&id=${taskId}`, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage(data.message, 'success');
                setTimeout(() => {
                    window.location.href = 'tasks.php';
                }, 1500);
            } else {
                showMessage(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('אירעה שגיאה בחיבור לשרת', 'error');
        });
    });

    // تحسين تجربة المستخدم
    const titleInput = document.getElementById('title');
    const descriptionInput = document.getElementById('description');
    
    // إضافة تأثيرات بصرية
    titleInput.addEventListener('focus', function() {
        this.parentElement.classList.add('focused');
    });
    
    titleInput.addEventListener('blur', function() {
        this.parentElement.classList.remove('focused');
    });
    
    descriptionInput.addEventListener('focus', function() {
        this.parentElement.classList.add('focused');
    });
    
    descriptionInput.addEventListener('blur', function() {
        this.parentElement.classList.remove('focused');
    });
    
    // تحسين عرض التاريخ
    const dueDateInput = document.getElementById('dueDate');
    if (dueDateInput.value) {
        // تحويل التاريخ إلى التوقيت المحلي
        const date = new Date(dueDateInput.value);
        const localDate = new Date(date.getTime() - date.getTimezoneOffset() * 60000);
        dueDateInput.value = localDate.toISOString().slice(0, 16);
    }
});
