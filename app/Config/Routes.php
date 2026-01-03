<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
// Route untuk daftar & detail quiz (sudah ada sebelumnya)
$routes->get('quizzes', 'QuizController::index');
$routes->get('quizzes/(:num)', 'QuizController::show/$1');

// Route untuk memulai quiz
$routes->get('quizzes/(:num)/start', 'QuizController::start/$1');

// Route untuk attempt (menampilkan soal per attempt)
$routes->get('attempts/(:num)/question/(:num)', 'AttemptController::showQuestion/$1/$2');
$routes->post('attempts/(:num)/answer', 'AttemptController::saveAnswer/$1');
$routes->get('attempts/(:num)/complete', 'AttemptController::complete/$1');
$routes->post('attempts/(:num)/finish', 'AttemptController::finishAttempt/$1');

// app/Config/Routes.php (tambah di dalam file, biasanya setelah $routes = Services::routes();)
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], ['filter' => 'isAdmin'], function ($routes) {
    // List & pagination
    $routes->get('quiz', 'AdminQuiz::index');

    // Create
    $routes->get('quiz/create', 'AdminQuiz::create');
    $routes->post('quiz/store', 'AdminQuiz::store');

    // Show single
    $routes->get('quiz/show/(:segment)', 'AdminQuiz::show/$1');

    // Edit / Update
    $routes->get('quiz/edit/(:segment)', 'AdminQuiz::edit/$1');
    // mengirim via POST (bisa diganti ke put jika form method spoofing dipakai)
    $routes->post('quiz/update/(:segment)', 'AdminQuiz::update/$1');

    // Soft delete
    // Jika ingin pakai method POST untuk keamanan CSRF (direkomendasikan)
    $routes->post('quiz/delete/(:num)', 'AdminQuiz::delete/$1');

    // atau lebih aman: $routes->post('quiz/delete/(:segment)', 'AdminQuiz::delete/$1');

    // Restore soft-deleted quiz
    $routes->post('quiz/restore/(:segment)', 'AdminQuiz::restore/$1');

    // API (JSON)
    $routes->get('quiz/api', 'AdminQuiz::apiIndex');
});

$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], ['filter' => 'isAdmin'], function ($routes) {
    $routes->get('question/create', 'AdminQuestion::create'); // ?quiz_id=1
    $routes->post('question/store', 'AdminQuestion::store');
    $routes->get('question/edit/(:segment)', 'AdminQuestion::edit/$1');
    $routes->put('question/update/(:segment)', 'AdminQuestion::update/$1');
    $routes->get('question/show/(:segment)', 'AdminQuestion::show/$1');
    $routes->delete('question/delete/(:segment)', 'AdminQuestion::delete/$1');
    $routes->post('uploads/ckeditor', 'AdminQuestion::ckeditor');
    $routes->post('uploads/ckeditor', 'AdminQuestion::ckeditor');
});

$routes->get('editor', function () {
    // Pastikan Anda memuat 'helper' (seperti 'form' atau 'url')
    // di BaseController agar csrf_token() berfungsi, atau muat di sini.
    helper('security'); // Memuat helper security untuk CSRF
    return view('editor'); // Tampilkan view app/Views/editor.php
});

/**
 * Rute untuk menangani request POST upload dari Summernote
 */
$routes->post('upload/summernote', 'UploadController::summernote');

$routes->group('admin', ['filter' => 'isAdmin'], function ($routes) {
    $routes->get('users', 'Admin\UserController::index');
    $routes->get('user/create', 'Admin\UserController::create');
    $routes->post('user/store', 'Admin\UserController::store');
    $routes->get('user/edit/(:num)', 'Admin\UserController::edit/$1');
    $routes->post('user/update/(:num)', 'Admin\UserController::update/$1');
    $routes->delete('user/delete/(:num)', 'Admin\UserController::delete/$1');
    $routes->get('user/toggle/(:num)', 'Admin\UserController::toggleActive/$1');
    $routes->get('user/create', 'Admin\UserController::create');
    $routes->post('user/store', 'Admin\UserController::store');
});
