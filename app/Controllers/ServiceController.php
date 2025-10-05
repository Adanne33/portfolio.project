<?php

namespace App\Controllers;

use PDO;
use App\Middleware\Auth;
use App\Requests\Request;
use App\Models\Service;
use App\Traits\HandlesFileUpload;

class ServiceController
{
    use HandlesFileUpload;

    private $db;
    private $model;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->model = new Service($db);
    }

    // -------- FRONTEND --------
    public function services()
    {
        $serviceModel = new Service($this->db);

        // Fetch service ID 1: Marketing
        $marketing = $serviceModel->find(6) ?: [
            'title'       => 'Marketing',
            'description' => 'We help your brand reach the right audience through innovative marketing strategies.',
            'icon'        => 'fas fa-paper-plane',
            'image'       => '/assets/frontend/images/services/service-1.png',
            'button_text' => 'Learn More',
            'button_link' => '#'
        ];

        // Fetch service ID 2: Web Development
        $webDev = $serviceModel->find(2) ?: [
            'title'       => 'Web Development',
            'description' => 'We build responsive, scalable, and secure web applications tailored to your business.',
            'icon'        => 'fas fa-code',
            'image'       => '/assets/frontend/images/services/service-2.png',
            'button_text' => 'Learn More',
            'button_link' => '#'
        ];

        // Fetch service ID 3: Cloud Hosting
        $cloud = $serviceModel->find(4) ?: [
            'title'       => 'Cloud Hosting',
            'description' => 'Host your applications and data securely on the cloud with 99.9% uptime.',
            'icon'        => 'fas fa-cloud-upload-alt',
            'image'       => '/assets/frontend/images/services/service-3.png',
            'button_text' => 'Learn More',
            'button_link' => '#'
        ];

        // Pass only these 3 services to your frontend
        require __DIR__ . '/../../templates/frontend/service.view.php';
    }

    // -------- BACKEND --------
    public function index()
    {
        Auth::requireLogin();
        $services = $this->model->all();
        render('backend/service/index.view.php', ['services' => $services]);
    }

    public function create()
    {
        Auth::requireLogin();
        require_once dirname(__DIR__, 2) . '/templates/backend/service/create.view.php';
    }

    public function store(Request $request)
    {
        if ($request->method() === 'POST') {
            $title       = $request->input('title');
            $description = $request->input('description');

            if (empty($title) || empty($description)) {
                $_SESSION['error'] = "All fields are required.";
                header('Location: /services/create');
                exit();
            }

            $this->model->store($title, $description);

            $_SESSION['success'] = "Service has been created successfully.";
            header('Location: /services');
            exit();
        }

        $_SESSION['error'] = "Invalid request method.";
        header('Location: /services/create');
        exit();
    }

    public function edit(Request $request, array $vars)
    {
        Auth::requireLogin();
        $id = $vars['id'];
        $service = $this->model->find($id);

        if (!$service) {
            $_SESSION['error'] = "Service not found.";
            header("Location: /services");
            exit();
        }

        render('backend/service/edit.view.php', ['service' => $service]);
    }

    public function update(Request $request, array $vars)
    {
        if ($request->method() === 'POST') {
            $id          = $vars['id'];
            $title       = $request->input('title');
            $description = $request->input('description');

            if (empty($title) || empty($description)) {
                $_SESSION['error'] = "All fields are required.";
                header("Location: /services/{$id}/edit");
                exit();
            }

            $service = $this->model->find($id);
            if (!$service) {
                $_SESSION['error'] = "Service not found.";
                header("Location: /services");
                exit();
            }

            $this->model->update($id, $title, $description);

            $_SESSION['success'] = "Service data has been updated successfully.";
            header('Location: /services');
            exit();
        }

        $_SESSION['error'] = "Invalid request method.";
        header("Location: /services/{$vars['id']}/edit");
        exit();
    }
}

