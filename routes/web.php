<?php

use FastRoute\RouteCollector;
use App\Controllers\HomeController;
use App\Controllers\IntroController;
use App\Controllers\SocialController;
use App\Controllers\LoginController;
use App\Controllers\LogoutController;
use App\Controllers\ContactController;
use App\Controllers\RegisterController;
use App\Controllers\DashboardController;
use App\Controllers\TestimonialController;
use App\Controllers\FaqController;
use App\Controllers\WorkController;
use App\Controllers\Frontend\IntroController as FrontendIntroController;
use App\Controllers\Frontend\SocialController as FrontendSocialController;
use App\Controllers\CompaniesController;
use App\Controllers\ServiceController;


return function (RouteCollector $r) {

    $r->addRoute('GET', '/', [HomeController::class, 'index']);
    $r->addRoute('GET', '/dashboard', [DashboardController::class, 'index']);

    $r->addRoute('GET', '/register', [RegisterController::class, 'index']);
    $r->addRoute('POST', '/register', [RegisterController::class, 'register']);
    $r->addRoute('GET', '/login', [LoginController::class, 'index']);
    $r->addRoute('POST', '/login', [LoginController::class, 'login']);
    $r->addRoute('GET', '/logout', [LogoutController::class, 'logout']);

    // Testimonial routes
    $r->addRoute('GET', '/testimonials', [TestimonialController::class, 'index']);
    $r->addRoute('GET', '/testimonials/create', [TestimonialController::class, 'create']);
    $r->addRoute('POST', '/testimonials/store', [TestimonialController::class, 'store']);
    $r->addRoute('GET', '/testimonials/{id}/show', [TestimonialController::class, 'show']);
    $r->addRoute('GET', '/testimonials/{id}/edit', [TestimonialController::class, 'edit']);
    $r->addRoute('POST', '/testimonials/update/{id}', [TestimonialController::class, 'update']);
    $r->addRoute('POST', '/testimonials/delete/{id}', [TestimonialController::class, 'destroy']);

    // Intro route
    $r->addRoute('GET', '/intro/{id}/edit', [IntroController::class, 'edit']);
    $r->addRoute('POST', '/intro/update/{id}', [IntroController::class, 'update']);

    // Social route
    $r->addRoute('GET', '/social/{id:\d+}/edit', [SocialController::class, 'edit']);
    $r->addRoute('POST', '/social/update/{id:\d+}', [SocialController::class, 'update']);

    // Service routes
    $r->addRoute('GET', '/services', [ServiceController::class, 'index']);
    $r->addRoute('GET', '/services/create', [ServiceController::class, 'create']);
    $r->addRoute('POST', '/services/store', [ServiceController::class, 'store']);
    $r->addRoute('GET', '/services/{id}/edit', [ServiceController::class, 'edit']);
    $r->addRoute('POST', '/services/update/{id}', [ServiceController::class, 'update']);

    // Faq route
    $r->addRoute('GET', '/faqs', [FaqController::class, 'index']);
    $r->addRoute('GET', '/faqs/create', [FaqController::class, 'create']);
    $r->addRoute('POST', '/faqs/store', [FaqController::class, 'store']);
    $r->addRoute('GET', '/faqs/{id}/edit', [FaqController::class, 'edit']);
    $r->addRoute('POST', '/faqs/update/{id}', [FaqController::class, 'update']);
    $r->addRoute('POST', '/faqs/delete/{id}', [FaqController::class, 'destroy']);
    

     // Contact routes
    $r->addRoute('POST', '/', [ContactController::class, 'store']);
    $r->addRoute('GET', '/contacts', [ContactController::class, 'index']);
    $r->addRoute('POST', '/contacts/delete/{id}', [ContactController::class, 'destroy']);

    
    // Companies routes
    $r->addRoute('GET', '/companies', [CompaniesController::class, 'index']); // list all companies
    $r->addRoute('GET', '/companies/create', [CompaniesController::class, 'create']); // show create form
    $r->addRoute('POST', '/companies/store', [CompaniesController::class, 'store']); // store new company
    $r->addRoute('GET', '/companies/{id}/edit', [CompaniesController::class, 'edit']); // show edit form
    $r->addRoute('POST', '/companies/{id}/update', [CompaniesController::class, 'update']); // update company
    $r->addRoute('POST', '/companies/{id}/delete', [CompaniesController::class, 'delete']); // delete company

    // Works routes
    $r->addRoute('GET', '/works', [WorkController::class, 'index']); // list all works
    $r->addRoute('GET', '/works/create', [WorkController::class, 'create']); // show create form
    $r->addRoute('POST', '/works/store', [WorkController::class, 'store']); // store new work
    $r->addRoute('GET', '/works/{id}/edit', [WorkController::class, 'edit']); // show edit form
    $r->addRoute('POST', '/works/{id}/update', [WorkController::class, 'update']); // update work
    $r->addRoute('POST', '/works/{id}/delete', [WorkController::class, 'delete']); // delete work
};