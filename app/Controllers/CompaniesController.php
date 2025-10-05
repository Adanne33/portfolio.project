<?php

namespace App\Controllers;

use App\Models\Company;
use App\Requests\Request;
use App\Traits\HandlesFileUpload;

class CompaniesController
{
    use HandlesFileUpload;

    protected $company;

    public function __construct(Company $company)
    {
        $this->company = $company;
    }

    // List all companies
    public function index(Request $request)
    {
        $companies = $this->company->all();
        require_once dirname(__DIR__, 2) . '/templates/backend/companies/index.view.php';
    }

    // Show create form
    public function create(Request $request)
    {
        require_once dirname(__DIR__, 2) . '/templates/backend/companies/create.view.php';
    }

    // Store new company
    public function store(Request $request)
    {
        $name = $_POST['name'] ?? null;

        // Upload logo (to public/uploads/companies/)
        $upload = $this->handlePhotoUpload('logo', 'companies');
        $logoPath = $upload['path'] ?? null;

        $this->company->create($name, $logoPath);

        header('Location: /companies');
        exit();
    }

    // Show edit form
    public function edit(Request $request, array $params)
    {
        $id = $params['id'];
        $company = $this->company->find($id);

        if (!$company) {
            $_SESSION['error'] = "Company not found!";
            header('Location: /companies');
            exit();
        }

        require_once dirname(__DIR__, 2) . '/templates/backend/companies/edit.view.php';

    }

    // Update company
    public function update(Request $request, array $params)
    {
        $id = $params['id'];
        $name = $_POST['name'] ?? null;

        $company = $this->company->find($id);
        if (!$company) {
            $_SESSION['error'] = "Company not found!";
            header('Location: /companies');
            exit();
        }

        // Handle logo upload
        $upload = $this->handlePhotoUpload('logo', 'companies');
        $logoPath = $upload['path'] ?? $company['logo']; // keep old logo if none uploaded

        $this->company->update($id, $name, $logoPath);

        header('Location: /companies');
        exit();
    }

    // Delete company
    public function delete(Request $request, array $params)
    {
        $id = $params['id'];
        $this->company->delete($id);

        header('Location: /companies');
        exit();
    }
}

