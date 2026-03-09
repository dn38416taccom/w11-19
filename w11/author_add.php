<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>เพิ่มข้อมูลผู้เขียน</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-orange-50">        
    <div class="container mx-auto p-4">
        <div class="bg-white p-8 rounded shadow-lg max-w-2xl mx-auto">
            <h4 class="text-xl font-bold text-orange-600 mb-6">เพิ่มข้อมูลผู้เขียนบทความ</h4>
            <?php
                if(isset($_POST['submit'])){
                    include 'connectdb.php';
                    $title = $_POST['title_name'];
                    $fname = $_POST['first_name'];
                    $lname = $_POST['last_name'];
                    $email = $_POST['email'];
                    $phone = $_POST['phone'];
                    $uni   = $_POST['university'];
                    
                    $sql = "INSERT INTO author (title_name, first_name, last_name, email, phone, university) 
                            VALUES ('$title', '$fname', '$lname', '$email', '$phone', '$uni')";
                   
                    if (mysqli_query($conn, $sql)) {
                        echo "<div class='p-4 mb-4 bg-green-100 text-green-700 rounded'>บันทึกสำเร็จ! <a href='author_list.php' class='underline'>กลับหน้าหลัก</a></div>";
                    } else {
                        echo "Error: " . mysqli_error($conn);
                    }
                    mysqli_close($conn);                            
                }
            ?>
            <form action="" method="post" class="space-y-4">
                <div>
                    <label class="block text-gray-700">คำนำหน้าชื่อ</label>
                    <input type="text" name="title_name" class="w-full border border-orange-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-orange-500" placeholder="เช่น นาย, นางสาว, ดร." required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700">ชื่อ</label>
                        <input type="text" name="first_name" class="w-full border border-orange-300 p-2 rounded" required>
                    </div>
                    <div>
                        <label class="block text-gray-700">นามสกุล</label>
                        <input type="text" name="last_name" class="w-full border border-orange-300 p-2 rounded" required>
                    </div>
                </div>
                <div>
                    <label class="block text-gray-700">อีเมล</label>
                    <input type="email" name="email" class="w-full border border-orange-300 p-2 rounded">
                </div>
                <div>
                    <label class="block text-gray-700">โทรศัพท์</label>
                    <input type="text" name="phone" class="w-full border border-orange-300 p-2 rounded">
                </div>
                <div>
                    <label class="block text-gray-700">มหาวิทยาลัย</label>
                    <input type="text" name="university" class="w-full border border-orange-300 p-2 rounded">
                </div>
                <div class="pt-4">
                    <button type="submit" name="submit" class="bg-orange-500 text-white px-6 py-2 rounded hover:bg-orange-600">บันทึกข้อมูล</button>
                    <a href="author_list.php" class="ml-4 text-gray-500">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>    
</body>
</html>