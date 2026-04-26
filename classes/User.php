<?php
class User {

    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // --------------------------------
    // تسجيل مستخدم جديد
    // --------------------------------
    public function register($name, $email, $password, $role) {

        // هل الإيميل موجود مسبقاً؟
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            return false; // الإيميل مكرر
        }
        $stmt->close();

        // تشفير كلمة المرور
        $hash = password_hash($password, PASSWORD_BCRYPT);

        // حفظ المستخدم
        $stmt = $this->conn->prepare(
            "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param('ssss', $name, $email, $hash, $role);
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // --------------------------------
    // تسجيل الدخول
    // --------------------------------
    public function login($email, $password) {

        $stmt = $this->conn->prepare(
            "SELECT id, name, email, password, role FROM users WHERE email = ?"
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();
        $stmt->close();

        // تحقق من كلمة المرور
        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']); // لا نحفظ الـ hash في الـ session
            return $user;
        }

        return null; // بيانات خاطئة
    }

    // --------------------------------
    // جلب مستخدم بالـ ID
    // --------------------------------
    public function getById($id) {

        $stmt = $this->conn->prepare(
            "SELECT id, name, email, role, phone, location, bio FROM users WHERE id = ?"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();
        $stmt->close();

        return $user;
    }

    // --------------------------------
    // تحديث الملف الشخصي
    // --------------------------------
    public function updateProfile($id, $name, $phone, $location, $bio) {

        $stmt = $this->conn->prepare(
            "UPDATE users SET name=?, phone=?, location=?, bio=? WHERE id=?"
        );
        $stmt->bind_param('ssssi', $name, $phone, $location, $bio, $id);
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // --------------------------------
    // تغيير كلمة المرور
    // --------------------------------
    public function changePassword($id, $oldPassword, $newPassword) {

        // جلب كلمة المرور الحالية
        $stmt = $this->conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();
        $stmt->close();

        // تحقق من القديمة
        if (!password_verify($oldPassword, $user['password'])) {
            return false; // كلمة المرور القديمة خاطئة
        }

        // حفظ الجديدة
        $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param('si', $newHash, $id);
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }
}
