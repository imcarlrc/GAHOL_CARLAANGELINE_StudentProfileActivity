<?php

namespace App\Controllers\Api;

use App\Models\StudentInfoModel;

class StudentsController extends BaseApiController
{
    private StudentInfoModel $studentModel;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->studentModel = new StudentInfoModel();
    }

    // ── GET /api/v1/students ──────────────────────────────────────────────────
    public function index()
    {
        if (! $this->hasTeacherAccess()) {
            return $this->forbidden('Only teachers and admins can list students.');
        }

        // Kunin ang lahat ng data. 
        // Siguraduhin na sa StudentInfoModel, protected $table = 'students';
        $students = $this->studentModel->findAll();

        return $this->ok($students);
    }

    // ── GET /api/v1/students/{id} ─────────────────────────────────────────────
    public function show($id = null)
    {
        if (! $this->hasTeacherAccess()) {
            return $this->forbidden('Only teachers and admins can view student profiles.');
        }

        $student = $this->studentModel->find($id);

        if (! $student) {
            return $this->notFound("Student #{$id} not found.");
        }

        return $this->ok($student);
    }

    private function hasTeacherAccess(): bool
    {
        // Ang 'role' === 1 ay para sa Admin/Teacher
        return $this->apiUser && (int)$this->apiUser['role'] === 1;
    }
}