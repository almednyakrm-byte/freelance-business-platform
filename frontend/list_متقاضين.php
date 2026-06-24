**list_متقاضين.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متقاضين</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
        }
        .bg-emerald-600 {
            background-color: #0d9488;
        }
        .text-teal-500 {
            color: #0097a7;
        }
    </style>
</head>
<body class="bg-emerald-600">
    <div class="container mx-auto p-4 mt-4">
        <div class="flex justify-between items-center">
            <a href="index.php" class="text-teal-500 hover:text-white">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-teal-500 mr-2">مرحباً <?= $_SESSION['username'] ?></span>
                <a href="logout.php" class="text-white hover:text-teal-500">تسجيل الخروج</a>
            </div>
        </div>
        <div class="mt-4">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_متقاضين.php'">إضافة جديد</button>
        </div>
        <div class="mt-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600" placeholder="بحث...">
        </div>
        <div class="mt-4">
            <table class="w-full border-collapse border border-gray-400">
                <thead>
                    <tr>
                        <th class="border border-gray-400 p-2">المسمى</th>
                        <th class="border border-gray-400 p-2">الإجراءات</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <!-- Records will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const recordsTable = document.getElementById('records');

        searchInput.addEventListener('input', function() {
            const searchQuery = searchInput.value.toLowerCase();
            const records = recordsTable.children;
            for (let i = 0; i < records.length; i++) {
                const record = records[i].children;
                if (record[0].textContent.toLowerCase().includes(searchQuery)) {
                    records[i].style.display = '';
                } else {
                    records[i].style.display = 'none';
                }
            }
        });

        async function loadRecords() {
            try {
                const response = await fetch('../backend/متقاضين.php');
                const data = await response.json();
                recordsTable.innerHTML = '';
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${record.المسمى}</td>
                        <td>
                            <a href="edit_متقاضين.php?id=${record.id}" class="text-teal-500 hover:text-white">تعديل</a>
                            <button class="text-red-500 hover:text-white" onclick="deleteRecord(${record.id})">حذف</button>
                        </td>
                    `;
                    recordsTable.appendChild(row);
                });
            } catch (error) {
                console.error(error);
            }
        }

        loadRecords();

        async function deleteRecord(id) {
            try {
                const response = await fetch('../backend/متقاضين.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id })
                });
                if (response.ok) {
                    loadRecords();
                } else {
                    console.error('Error deleting record');
                }
            } catch (error) {
                console.error(error);
            }
        }
    </script>
</body>
</html>


**backend/متقاضين.php**

<?php
// Assuming you have a database connection established
// and a table named 'متقاضين' with columns 'id', 'المسمى'

// Get all records
$records = array();
$query = "SELECT * FROM متقاضين";
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $records[] = $row;
}

// Output records in JSON format
header('Content-Type: application/json');
echo json_encode($records);


Note: This code assumes you have a database connection established and a table named 'متقاضين' with columns 'id' and 'المسمى'. You should replace the database connection and query with your own implementation.