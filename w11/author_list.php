<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ระบบจัดการผู้เขียน</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        .orange-theme { background-color: #f97316; color: white; }
        .table-orange thead { background-color: #ffedd5; }
    </style>
</head>
<body class="bg-orange-50">        
    <div class="container mx-auto p-4">
        <div class="row mb-4"> 
            <div class="p-8 rounded-lg orange-theme">
                <?php include 'topbanner.php';?>
            </div>
        </div>
        <div class="mb-4">
            <?php include 'menu.php';?>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="col-span-1 bg-white p-4 shadow rounded">
                <p class="font-bold text-orange-600">Login Area</p>
            </div>  
            <div class="col-span-3 bg-white p-6 shadow rounded">
                <h2 class="text-2xl font-bold text-orange-700 mb-4">จัดการข้อมูลผู้เขียน</h2>
                <a href="author_add.php" class="inline-block mb-4 px-4 py-2 bg-orange-500 text-white rounded hover:bg-orange-600">+ เพิ่มผู้เขียน</a>
                
                <table class="min-w-full border-collapse border border-orange-200">
                    <thead class="bg-orange-100">
                        <tr>
                            <th class="border p-2">รหัส</th>
                            <th class="border p-2">ชื่อ-นามสกุล</th>
                            <th class="border p-2">อีเมล</th>
                            <th class="border p-2">มหาวิทยาลัย</th>
                            <th class="border p-2">จัดการ</th>
                        </tr>                
                    </thead>
                    <tbody>
                        <?php
                            include 'connectdb.php';
                            $sql = 'SELECT * FROM author ORDER BY id DESC';
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                                echo "<tr class='hover:bg-orange-50'>";
                                echo "<td class='border p-2 text-center'>{$row['id']}</td>";
                                echo "<td class='border p-2'>{$row['title_name']}{$row['first_name']} {$row['last_name']}</td>";
                                echo "<td class='border p-2'>{$row['email']}</td>";
                                echo "<td class='border p-2'>{$row['university']}</td>";
                                echo "<td class='border p-2 text-center'>";
                                echo "<a href='author_edit.php?id={$row['id']}' class='text-blue-600 mr-2'>แก้ไข</a>";
                                echo "<a href=\"JavaScript:if(confirm('ยืนยันการลบ?')==true){window.location='author_delete.php?id={$row['id']}';}\" class='text-red-600'>ลบ</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                            mysqli_close($conn);
                        ?>
                    </tbody>    
                </table>
            </div>    
        </div>
    </div>    
</body>
</html>