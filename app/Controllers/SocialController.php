<?php

namespace App\Controllers;

use PDO;
use App\Middleware\Auth;
use App\Requests\Request;
use App\Models\Social;

class SocialController
{
    private $model;

    public function __construct(PDO $db)
    {
        $this->model = new Social($db);
    }

    public function edit(Request $request, array $vars)
    {
        Auth::requireLogin();

        $id = $vars['id'];
        $Social = $this->model->find($id);

        
        
        render('backend/social/edit.view.php', ['social' => $Social]);
    }

    public function update(Request $request, array $vars)
    {
        if ($request->method() === 'POST'){

            $facebook = $request->input('facebook'); 
            $twitter = $request->input('twitter');
            $github = $request->input('github');
            $linkedin = $request->input('linkedin');
            $instagram = $request->input('instagram'); 
            $id = $vars['id'];

            if (empty($facebook) || empty($twitter) || empty($github) || empty($linkedin) || empty($instagram)){
                $_SESSION['error'] = "All fields are required.";
                header("Location: /social/{$id}/edit");
                exit();
            }

            $this->model->update($id, $facebook, $twitter, $github, $linkedin, $instagram);

            $_SESSION['success'] = "Social data has been updated successfully.";
            header("Location: /social/{$id}/edit");
            exit();

        }else{
            $_SESSION['error'] = "Invalid request method.";
            header('Location: /social/{$id}/edit');
            exit();
        }
    }



}

