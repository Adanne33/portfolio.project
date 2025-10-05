<?php

namespace App\Controllers;

use PDO;
use App\Middleware\Auth;
use App\Requests\Request;
use App\Models\Faq;
use App\Traits\HandlesFileUpload;

class FaqController
{
    use HandlesFileUpload;

    private $model;

    public function __construct(PDO $db)
    {
        $this->model = new Faq($db);
    }

    public function index()
    {
        Auth::requireLogin();
        $faqs = $this->model->all();
        

        render('backend/faq/index.view.php', ['faqs' => $faqs]);
    }

    public function create()
    {
        Auth::requireLogin();
        require_once dirname(__DIR__, 2) . '/templates/backend/faq/create.view.php';
    }

    public function store(Request $request)
    {
        if ($request->method() === 'POST'){

            $question = $request->input('question'); 
            $answer = $request->input('answer');
            

            if (empty($question) || empty($answer)){
                $_SESSION['error'] = "All fields are required.";
                header('Location: /faqs/create');
                exit();
            }

            $this->model->store($question, $answer);

            $_SESSION['success'] = "Faq has been created successfully.";
            header('Location: /faqs');
            exit();

        }else{
            $_SESSION['error'] = "Invalid request method.";
            header('Location: /faqs/create');
            exit();
        }
    }

    
    

    public function edit(Request $request, array $vars)
    {
        Auth::requireLogin();

        $id = $vars['id'];
        $faq = $this->model->find($id);

        
        render('backend/faq/edit.view.php', ['faq' => $faq]);
    }

    public function update(Request $request, array $vars)
    {
        if ($request->method() === 'POST'){

            $question = $request->input('question'); 
            $answer = $request->input('answer');
            
            $id = $vars['id'];

            if (empty($question) || empty($answer)){
                $_SESSION['error'] = "All fields are required.";
                header("Location: /faqs/{$id}/edit");
                exit();
            }

            // Get existing faq
            $faq = $this->model->find($id);
            


            $this->model->update($id, $question, $answer);

            $_SESSION['success'] = "Faq data has been updated successfully.";

            header('Location: /faqs');
            exit();

        }else{
            $_SESSION['error'] = "Invalid request method.";
            header("Location: /faqs/{id}/edit");
            exit();
        }
    }

    
    public function destroy(Request $request, array $vars)
    {
        Auth::requireLogin();

        $id = $vars['id'];
        $this->model->delete($id);
        $_SESSION['success'] = "Faq data is deleted successfully.";
        header('Location: /faqs');
        exit();
    }

}

