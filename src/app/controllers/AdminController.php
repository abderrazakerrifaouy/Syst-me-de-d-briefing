<?php

namespace App\Controllers;

use Core\View;

class AdminController
{
    public function index()
    {
        View::render('admin.index');
    }
    public function manage_classes()
    {
        $data = [
            'userName' => 'Abderrazake',
            'role'     => 'Administrateur',
            'classes'  => [
                ['name' => 'DWWM 2024', 'teacher_name' => 'Karim Benali', 'student_count' => 18, 'active_sprint' => 'Sprint 3'],
                ['name' => 'CDA 2023', 'teacher_name' => 'Sara Idrissi', 'student_count' => 12, 'active_sprint' => 'Terminé'],
                ['name' => 'Mobile Dev', 'teacher_name' => 'Marc Durand', 'student_count' => 15, 'active_sprint' => 'Sprint 1'],
            ],
            'teachers' => [
                ['id' => 1, 'name' => 'Karim Benali'],
                ['id' => 2, 'name' => 'Sara Idrissi'],
                ['id' => 3, 'name' => 'Marc Durand'],
            ]
        ];
        View::render('admin.manage_classes' , $data);
    }
}
