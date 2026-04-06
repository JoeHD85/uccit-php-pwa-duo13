<?php

namespace Database\Seeders;

use App\Models\FacultyMember;
use Illuminate\Database\Seeder;

class FacultyMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'name' => 'Mr. Otis Osbourne',
                'title' => 'Head of Department, Information Technology',
                'phone' => '(876) 578-0804',
                'email' => 'ithod@ucc.edu.jm',
                'photo' => 'images/faculty/otis.jpg',
            ],
            [
                'name' => 'Mr. Joel Dawkins',
                'title' => 'IT Programme Officer',
                'phone' => '(876) 555-0102',
                'email' => 'jdawkins12@stu.ucc.edu.jm',
                'photo' => 'images/faculty/joel.jpg',
            ],
            [
                'name' => 'Mr. Craig Wilmot',
                'title' => 'IT Programme Officer',
                'phone' => '(876) 906-3937',
                'email' => 'itprogofficer4@ucc.edu.jm',
                'photo' => 'images/faculty/craig.jpg',
            ],
            [
                'name' => 'Mr. Elvis Wright',
                'title' => 'IT Programme Coordinator',
                'phone' => '(876) 906-0104',
                'email' => 'ewright10@stu.ucc.edu.jm',
                'photo' => 'images/faculty/elvis.jpg',
            ],
        ];

        foreach ($members as $member) {
            FacultyMember::updateOrCreate(
                ['email' => $member['email']],
                $member
            );
        }
    }
}
