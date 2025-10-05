<?php

namespace App\Controllers;

use PDO;
use App\Models\Work;
use App\Requests\Request;

class WorkController
{
    protected $work;

    // Accept PDO directly and create Work model inside
    public function __construct(PDO $db)
    {
        $this->work = new Work($db);
    }

    // List all works
    public function index(Request $request)
    {
        $works = $this->work->all();
        require_once dirname(__DIR__, 2) . '/templates/backend/works/index.view.php';
    }

    // Show create form
    public function create(Request $request)
    {
        require_once dirname(__DIR__, 2) . '/templates/backend/works/create.view.php';
    }

    // Store new work
    
    public function store(Request $request)
    {
    $title = $_POST['title'] ?? null;
    $category = $_POST['category'] ?? null;

    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = dirname(__DIR__, 2) . '/public/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $image = '/uploads/' . $imageName;
        } else {
            echo "❌ File upload failed!";
            exit;
        }
    }

    if (empty($title) || empty($category)) {
        die("Title and Category are required!");
    }

    // ✅ Save to database now
    $this->work->create($title, $category, $image);

    header('Location: /works');
    exit();
    }

    // Show edit form
    public function edit(Request $request, array $params)
    {
        $id = $params['id'];
        $work = $this->work->find($id);

        if (!$work) {
            $_SESSION['error'] = "Work not found!";
            header('Location: /works');
            exit();
        }

        require_once dirname(__DIR__, 2) . '/templates/backend/works/edit.view.php';
    }

    // Update work
    public function update(Request $request, array $params)
    {
        $id = $params['id'];
        $title = $_POST['title'] ?? null;
        $category = $_POST['category'] ?? null;
        $image = $_POST['image'] ?? null;


        $work = $this->work->find($id);
        if (!$work) {
            $_SESSION['error'] = "Work not found!";
            header('Location: /works');
            exit();
        }

        $this->work->update($id, $title, $category, $image);

        header('Location: /works');
        exit();
    }

    // Delete work
    public function delete(Request $request, array $params)
    {
        $id = $params['id'];
        $this->work->delete($id);

        header('Location: /works');
        exit();
    }
}

