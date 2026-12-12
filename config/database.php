<?php
class Database {
    private static $host = "localhost";   // Máy chủ MySQL
    private static $user = "root";        // Tài khoản MySQL
    private static $pass = "";            // Mật khẩu MySQL
    private static $dbname = "nhathuoc_eaut"; // Tên cơ sở dữ liệu

    private static $conn = null;

    // Hàm lấy kết nối
    public static function getConnection() {
        if (self::$conn == null) {
            self::$conn = new mysqli(self::$host, self::$user, self::$pass, self::$dbname);

            if (self::$conn->connect_error) {
                die("Kết nối thất bại: " . self::$conn->connect_error);
            }

            self::$conn->set_charset("utf8");
        }
        return self::$conn;
    }

    // Hàm đóng kết nối (nếu cần)
    public static function closeConnection() {
        if (self::$conn != null) {
            self::$conn->close();
            self::$conn = null;
        }
    }
}
?>
