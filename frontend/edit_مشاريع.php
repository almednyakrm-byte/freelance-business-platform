**edit_مشاريع.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get project ID from URL
$id = $_GET['id'];

// Fetch project details via AJAX
$project = json_decode(file_get_contents('../backend/مشاريع.php?id=' . $id), true);

// Check if project exists
if (empty($project)) {
    echo 'Project not found';
    exit;
}

// Set page title and mod slug
$page_title = 'Edit Project';
$mod_slug = 'projects';

// Include header
include 'header.php';
?>

<!-- Page content -->
<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <h1 class="text-3xl font-bold mb-4"><?= $page_title ?></h1>
    <form id="edit-project-form" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name</label>
            <input type="text" id="name" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?= $project['name'] ?>">
        </div>
        <div class="mb-4">
            <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description</label>
            <textarea id="description" name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?= $project['description'] ?></textarea>
        </div>
        <div class="mb-4">
            <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Status</label>
            <select id="status" name="status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="active" <?= $project['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $project['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>
        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Update Project</button>
    </form>
</div>

<!-- Include footer -->
<?php include 'footer.php'; ?>

<script>
    // Fetch project details via GET
    fetch('../backend/مشاريع.php?id=' + <?= $id ?>)
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
            document.getElementById('status').value = data.status;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-project-form').addEventListener('submit', event => {
        event.preventDefault();

        // Send PUT request to update project
        fetch('../backend/مشاريع.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: <?= $id ?>,
                name: document.getElementById('name').value,
                description: document.getElementById('description').value,
                status: document.getElementById('status').value
            })
        })
            .then(response => response.json())
            .then(data => {
                // Redirect to list page on success
                window.location.href = 'list_' + <?= $mod_slug ?> + '.php';
            })
            .catch(error => console.error(error));
    });
</script>


**backend/مشاريع.php**

<?php
// Check if request method is PUT
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Get project ID from URL
    $id = $_GET['id'];

    // Update project in database
    $project = [
        'id' => $id,
        'name' => $_POST['name'],
        'description' => $_POST['description'],
        'status' => $_POST['status']
    ];

    // Save project to database
    // (Replace with your actual database logic)
    $db = new PDO('sqlite:projects.db');
    $db->exec('UPDATE projects SET name = :name, description = :description, status = :status WHERE id = :id', $project);
    $db = null;

    // Return success message
    echo json_encode(['message' => 'Project updated successfully']);
    exit;
}

// Check if request method is GET
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get project ID from URL
    $id = $_GET['id'];

    // Fetch project from database
    // (Replace with your actual database logic)
    $db = new PDO('sqlite:projects.db');
    $project = $db->query('SELECT * FROM projects WHERE id = :id', ['id' => $id])->fetch();
    $db = null;

    // Return project details
    echo json_encode($project);
    exit;
}