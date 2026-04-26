<?php
class Job {

    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // --------------------------------
    // جلب كل الوظائف المفتوحة
    // --------------------------------
    public function getAll($page = 1, $perPage = 10) {

        $offset = ($page - 1) * $perPage;

        $stmt = $this->conn->prepare(
            "SELECT j.*, u.name AS employer_name
             FROM jobs j
             JOIN users u ON j.employer_id = u.id
             WHERE j.status = 'open'
             AND (j.deadline IS NULL OR j.deadline >= CURDATE())
             ORDER BY j.created_at DESC
             LIMIT ? OFFSET ?"
        );
        $stmt->bind_param('ii', $perPage, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        $jobs   = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $jobs;
    }

    // --------------------------------
    // عدد الوظائف الكلي (للـ Pagination)
    // --------------------------------
    public function countAll() {

        $result = $this->conn->query(
            "SELECT COUNT(*) AS total FROM jobs
             WHERE status = 'open'
             AND (deadline IS NULL OR deadline >= CURDATE())"
        );
        return (int) $result->fetch_assoc()['total'];
    }

    // --------------------------------
    // جلب وظيفة واحدة بالـ ID
    // --------------------------------
    public function getById($id) {

        $stmt = $this->conn->prepare(
            "SELECT j.*, u.name AS employer_name
             FROM jobs j
             JOIN users u ON j.employer_id = u.id
             WHERE j.id = ?"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $job    = $result->fetch_assoc();
        $stmt->close();

        return $job;
    }

    // --------------------------------
    // جلب وظائف صاحب عمل معين
    // --------------------------------
    public function getByEmployer($employerId) {

        $stmt = $this->conn->prepare(
            "SELECT j.*,
             (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS applicant_count
             FROM jobs j
             WHERE j.employer_id = ?
             ORDER BY j.created_at DESC"
        );
        $stmt->bind_param('i', $employerId);
        $stmt->execute();
        $result = $stmt->get_result();
        $jobs   = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $jobs;
    }

    // --------------------------------
    // البحث عن وظيفة
    // --------------------------------
    public function search($keyword = '', $location = '', $type = '') {

        $keyword  = "%{$keyword}%";
        $location = "%{$location}%";

        if (!empty($type)) {
            $stmt = $this->conn->prepare(
                "SELECT j.*, u.name AS employer_name
                 FROM jobs j
                 JOIN users u ON j.employer_id = u.id
                 WHERE j.status = 'open'
                 AND (j.title LIKE ? OR j.description LIKE ?)
                 AND j.location LIKE ?
                 AND j.type = ?
                 AND (j.deadline IS NULL OR j.deadline >= CURDATE())
                 ORDER BY j.created_at DESC"
            );
            $stmt->bind_param('ssss', $keyword, $keyword, $location, $type);
        } else {
            $stmt = $this->conn->prepare(
                "SELECT j.*, u.name AS employer_name
                 FROM jobs j
                 JOIN users u ON j.employer_id = u.id
                 WHERE j.status = 'open'
                 AND (j.title LIKE ? OR j.description LIKE ?)
                 AND j.location LIKE ?
                 AND (j.deadline IS NULL OR j.deadline >= CURDATE())
                 ORDER BY j.created_at DESC"
            );
            $stmt->bind_param('sss', $keyword, $keyword, $location);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $jobs   = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $jobs;
    }

    // --------------------------------
    // إضافة وظيفة جديدة
    // --------------------------------
    public function create($employerId, $title, $description, $location, $salaryMin, $salaryMax, $type, $deadline) {

        $stmt = $this->conn->prepare(
            "INSERT INTO jobs (employer_id, title, description, location, salary_min, salary_max, type, deadline)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('isssddss',
            $employerId, $title, $description,
            $location, $salaryMin, $salaryMax,
            $type, $deadline
        );
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // --------------------------------
    // تعديل وظيفة
    // --------------------------------
    public function update($jobId, $employerId, $title, $description, $location, $salaryMin, $salaryMax, $type, $status, $deadline) {

        $stmt = $this->conn->prepare(
            "UPDATE jobs
             SET title=?, description=?, location=?,
                 salary_min=?, salary_max=?, type=?,
                 status=?, deadline=?
             WHERE id=? AND employer_id=?"
        );
        $stmt->bind_param('sssddsssii',
            $title, $description, $location,
            $salaryMin, $salaryMax, $type,
            $status, $deadline,
            $jobId, $employerId
        );
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // --------------------------------
    // حذف وظيفة
    // --------------------------------
    public function delete($jobId, $employerId) {

        $stmt = $this->conn->prepare(
            "DELETE FROM jobs WHERE id=? AND employer_id=?"
        );
        $stmt->bind_param('ii', $jobId, $employerId);
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // --------------------------------
    // إغلاق وظيفة بدون حذف
    // --------------------------------
    public function close($jobId, $employerId) {

        $stmt = $this->conn->prepare(
            "UPDATE jobs SET status='closed' WHERE id=? AND employer_id=?"
        );
        $stmt->bind_param('ii', $jobId, $employerId);
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // --------------------------------
    // هل انتهت الوظيفة؟
    // --------------------------------
    public function isExpired($job) {
        if (empty($job['deadline'])) return false;
        return strtotime($job['deadline']) < strtotime('today');
    }
}
