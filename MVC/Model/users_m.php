<?php
class users_m extends connectDB {
    function __construct() {
        parent::__construct();
    }
    function users_selectAll() {
        $sql = "SELECT * FROM users WHERE role != 'admin' ORDER BY id ASC";
        return mysqli_query($this->con, $sql);
    }
    
    function users_searchByName($q) {
        $q = mysqli_real_escape_string($this->con, $q);
        $sql = "SELECT * FROM users WHERE role != 'admin' AND full_name LIKE '%$q%' ORDER BY id ASC";
        return mysqli_query($this->con, $sql);
    }
    
    function users_delete($id) {
        $sql = "DELETE FROM users WHERE id=$id";
        return mysqli_query($this->con, $sql);
    }
    
    public function users_insert_default($full_name, $email, $phone, $password, $google_id, $avatar, $province, $district, $ward, $address) {
   
    $full_name = mysqli_real_escape_string($this->con, $full_name);
    $email     = mysqli_real_escape_string($this->con, $email);
    $phone     = mysqli_real_escape_string($this->con, $phone);
    $password  = mysqli_real_escape_string($this->con, $password); 
    

    $check_email = "SELECT id FROM users WHERE email = '$email' LIMIT 1";
    $rs_email = mysqli_query($this->con, $check_email);
    if (mysqli_num_rows($rs_email) > 0) {
        return "EMAIL_EXISTED"; 
    }

    $check_phone = "SELECT id FROM users WHERE phone = '$phone' LIMIT 1";
    $rs_phone = mysqli_query($this->con, $check_phone);
    if (mysqli_num_rows($rs_phone) > 0) {
        return "PHONE_EXISTED"; 
    }

    $sql = "INSERT INTO users (full_name, email, phone, password, google_id, avatar, province_code, district_code, ward_code, address_detail) 
            VALUES ('$full_name', '$email', '$phone', '$password', '$google_id', '$avatar', '$province', '$district', '$ward', '$address')";
    
    $insert_result = mysqli_query($this->con, $sql);

    if ($insert_result) {
        return true; 
    } else {
        return false; 
    }
}
    function users_checkLogin($email) {
        $sql = "SELECT * FROM users WHERE email = '$email' ";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result); 
    }
    public function getUserByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result);
    }
    
    public function getUserById($id) {
        $id = mysqli_real_escape_string($this->con, $id);
        $sql = "SELECT * FROM users WHERE id = '$id'";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result);
    }
    public function users_getOrderHistory($user_id) {
        $user_id = mysqli_real_escape_string($this->con, $user_id);
      
        $sql = "SELECT id, total_money, payment_method, status, created_at 
                FROM orders 
                WHERE user_id = '$user_id' 
                ORDER BY created_at DESC";
        return mysqli_query($this->con, $sql);
    }
}