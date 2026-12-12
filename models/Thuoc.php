<?php
require_once "config/database.php";

class Thuoc {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    // Lấy tất cả thuốc (quản lý xem cả ẩn và hiện)
    public function getAll() {
        $sql = "SELECT 
                    t.id, 
                    t.ma_thuoc, 
                    t.ten_thuoc, 
                    t.gia, 
                    t.so_luong, 
                    t.han_su_dung, 
                    t.nha_cung_cap_id, 
                    t.anh, 
                    t.mo_ta,
                    t.phan_loai,
                    t.trang_thai,
                    n.ten_nha_cung_cap
                FROM thuoc t
                JOIN nha_cung_cap n ON t.nha_cung_cap_id = n.id
                ORDER BY t.id DESC";
        $result = $this->conn->query($sql);

        if (!$result) {
            die("❌ Lỗi SQL trong getAll: " . $this->conn->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Lấy thuốc theo ID
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT 
                                          t.*, 
                                          n.ten_nha_cung_cap
                                      FROM thuoc t
                                      JOIN nha_cung_cap n ON t.nha_cung_cap_id = n.id
                                      WHERE t.id=?");
        if (!$stmt) {
            die("❌ Lỗi prepare getById: " . $this->conn->error);
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Lấy thuốc theo phân loại (quản lý xem tất cả)
    public function getByCategory($phan_loai) {
        $stmt = $this->conn->prepare("SELECT 
                                          t.*, 
                                          n.ten_nha_cung_cap
                                      FROM thuoc t
                                      JOIN nha_cung_cap n ON t.nha_cung_cap_id = n.id
                                      WHERE t.phan_loai=?");
        if (!$stmt) {
            die("❌ Lỗi prepare getByCategory: " . $this->conn->error);
        }
        $stmt->bind_param("s", $phan_loai);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Thêm thuốc (mặc định trạng thái 'hien')
    public function add($data) {
        $stmt = $this->conn->prepare("INSERT INTO thuoc(ma_thuoc, ten_thuoc, gia, so_luong, han_su_dung, nha_cung_cap_id, anh, mo_ta, phan_loai, trang_thai) 
                                      VALUES (?,?,?,?,?,?,?,?,?, 'hien')");
        if (!$stmt) {
            die("❌ Lỗi prepare add: " . $this->conn->error);
        }
        $stmt->bind_param("ssdiissss", 
            $data['ma_thuoc'], 
            $data['ten_thuoc'], 
            $data['gia'], 
            $data['so_luong'], 
            $data['han_su_dung'], 
            $data['nha_cung_cap_id'], 
            $data['anh'], 
            $data['mo_ta'],
            $data['phan_loai']
        );
        $stmt->execute();
        return $this->conn->insert_id;
    }

    // Cập nhật thuốc
    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE thuoc 
                                      SET ma_thuoc=?, ten_thuoc=?, gia=?, so_luong=?, han_su_dung=?, nha_cung_cap_id=?, anh=?, mo_ta=?, phan_loai=? 
                                      WHERE id=?");
        if (!$stmt) {
            die("❌ Lỗi prepare update: " . $this->conn->error);
        }
        $stmt->bind_param("ssdiissssi", 
            $data['ma_thuoc'],
            $data['ten_thuoc'], 
            $data['gia'], 
            $data['so_luong'], 
            $data['han_su_dung'], 
            $data['nha_cung_cap_id'], 
            $data['anh'], 
            $data['mo_ta'], 
            $data['phan_loai'],
            $id
        );
        return $stmt->execute();
    }

    // Xóa thuốc
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM thuoc WHERE id=?");
        if (!$stmt) {
            die("❌ Lỗi prepare delete: " . $this->conn->error);
        }
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Toggle trạng thái Ẩn/Hiện
    public function toggleStatus($id) {
        $stmt = $this->conn->prepare("SELECT trang_thai FROM thuoc WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        $newStatus = ($result['trang_thai'] === 'hien') ? 'an' : 'hien';

        $stmt2 = $this->conn->prepare("UPDATE thuoc SET trang_thai=? WHERE id=?");
        $stmt2->bind_param("si", $newStatus, $id);
        return $stmt2->execute();
    }

    // Lấy thuốc đang hiển thị cho khách hàng
    public function getVisible() {
        $sql = "SELECT t.*, n.ten_nha_cung_cap 
                FROM thuoc t 
                JOIN nha_cung_cap n ON t.nha_cung_cap_id = n.id 
                WHERE t.trang_thai='hien'";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Lấy thuốc theo ID nhưng chỉ nếu đang hiển thị
    public function getByIdVisible($id) {
        $stmt = $this->conn->prepare("SELECT t.*, n.ten_nha_cung_cap 
                                      FROM thuoc t 
                                      JOIN nha_cung_cap n ON t.nha_cung_cap_id = n.id 
                                      WHERE t.id=? AND t.trang_thai='hien'");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Lấy thuốc theo phân loại nhưng chỉ hiển thị
    public function getByCategoryVisible($phan_loai) {
        $stmt = $this->conn->prepare("SELECT t.*, n.ten_nha_cung_cap 
                                      FROM thuoc t 
                                      JOIN nha_cung_cap n ON t.nha_cung_cap_id = n.id 
                                      WHERE t.phan_loai=? AND t.trang_thai='hien'");
        $stmt->bind_param("s", $phan_loai);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function search($keyword) {
    // Chú ý: cột trong bảng là 'ten_thuoc' và 'phan_loai'
    $sql = "SELECT * FROM thuoc 
            WHERE id LIKE ? 
               OR ma_thuoc LIKE ? 
               OR ten_thuoc LIKE ? 
               OR phan_loai LIKE ?";

    $stmt = $this->conn->prepare($sql);
    if (!$stmt) {
        die("❌ Lỗi prepare SQL: " . $this->conn->error);
    }

    $like = "%$keyword%";
    $stmt->bind_param("ssss", $like, $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}
}
?>
