<?php

    



$conn = mysqli_connect("localhost", "root", "", "aad");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// تنفيذ عملية الحذف إذا تم إرسال معرف السجل
if (isset($_GET['delete_id']));{
   $id=intval($_GET['delete_id']);
   $delete="DELETE FROM jop WHERE id = $id";
   mysqli_query($conn, $delete);}









// جلب البيانات من قاعدة البيانات
$sql = "SELECT * FROM jop";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>عرض البيانات</title>
    <style>
        body {
            background-color: #f2f2f2;
            font-family: Tahoma;
            padding: 20px;
        }
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background-color: white;
        }
        th, td {
            padding: 12px;
            border: 1px solid #444;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        .delete-btn {
            background-color: red;
            color: white;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
            border-radius: 4px;
        }
        .delete-btn:hover {
            background-color: darkred;
        }
    </style>
</head>
<body>

<h2 style="text-align: center;">جدول البيانات</h2>

<table>
    <tr>
        <th>الرقم</th>
        <th>الاسم</th>
        <th>الإيميل</th>
        <th>الحذف</th>
    </tr>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['location']) ?></td>
                <td>
                    <form method="get" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                        <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                        <button type="submit" class="delete-btn">حذف</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">لا توجد بيانات</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>