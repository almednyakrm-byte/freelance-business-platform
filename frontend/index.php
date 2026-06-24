<!-- index.php -->
<?php
session_start();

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
    <title>منصة إدارة أعمال الفري لانس</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">منصة إدارة أعمال الفري لانس</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">مرحباً <?php echo $_SESSION['username']; ?></h2>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">عدد الفري لانسر</h3>
                    <p id="freelancers-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">عدد المشاريع</h3>
                    <p id="projects-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">عدد المتقاضين</h3>
                    <p id="clients-count"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">روابط سريعة</h2>
            <div class="flex justify-between items-center mb-4">
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='freelancers.php'">فري لانسر</button>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='projects.php'">مشاريع</button>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='clients.php'">متقاضين</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios@0.21.1/dist/axios.min.js"></script>
    <script>
        axios.get('/api/stats')
            .then(response => {
                document.getElementById('freelancers-count').innerText = response.data.freelancers_count;
                document.getElementById('projects-count').innerText = response.data.projects_count;
                document.getElementById('clients-count').innerText = response.data.clients_count;
            })
            .catch(error => {
                console.error(error);
            });
    </script>
</body>
</html>



// backend/api.php
<?php
require_once 'config.php';

$app = new \Slim\App();

$app->get('/stats', function ($request, $response) {
    $db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
    $stmt = $db->prepare('SELECT COUNT(*) as freelancers_count, COUNT(*) as projects_count, COUNT(*) as clients_count FROM freelancers, projects, clients');
    $stmt->execute();
    $result = $stmt->fetch();
    return $response->withJson($result);
});

$app->run();
?>



// backend/config.php
<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'freelance');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
?>


Note: You need to replace the database credentials in `config.php` with your actual database credentials. Also, you need to create the necessary tables in your database for the freelancers, projects, and clients.