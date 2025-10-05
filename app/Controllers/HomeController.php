<?php

namespace App\Controllers;

use PDO;
use App\Models\Intro;
use App\Models\Social;
use App\Models\Testimonial;
use App\Models\Company;
use App\Models\Service;
use App\Models\Faq;
use App\Models\Work;

class HomeController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function index()
    {
        // Intro model
        $introModel = new Intro($this->db);
        $intro = $introModel->find(1);

        // Social model
        $socialModel = new Social($this->db);
        $social = $socialModel->find(1);

        // Testimonial model
        $testimonialModel = new Testimonial($this->db);
        $testimonials = $testimonialModel->all();

        // Service model
       
        $serviceModel = new Service($this->db);

        // Fetch specific services by ID
        $marketing = $serviceModel->find(6);
        $webDev = $serviceModel->find(2);
        $cloud = $serviceModel->find(4);


        // Faq model
        $faqModel = new Faq($this->db);
        $faqs = $faqModel->all();

        // Company model
        $companyModel = new Company($this->db);
        $companies = $companyModel->all();

        // Work model
        $workModel = new Work($this->db);
        $works = $workModel->all();




        // Render frontend home view
        render('frontend/home/home.view.php', [
    'intro' => $intro,
    'social' => $social,
    'testimonials' => $testimonials,
    'services' => $services,
    'faqs' => $faqs,
    'companies' => $companies,
    'works' => $works,
    'marketing' => $marketing,
    'webDev' => $webDev,
    'cloud' => $cloud



        ]);
    }
}

