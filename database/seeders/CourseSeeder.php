<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['code' => 'ITT116', 'name' => 'Computer Essentials & Troubleshooting I', 'credits' => 3, 'prerequisites' => 'ITT107', 'description' => 'Focuses on hardware components, operating system installation, systematic diagnostic techniques, preventative maintenance, and fundamental network connectivity.'],
            ['code' => 'ITT107', 'name' => 'Computer Information Essentials ', 'credits' => 3, 'prerequisites' => 'None', 'description' => 'Covers hardware architecture, software fundamentals, data management, cloud computing concepts, and the role of information technology in modern business environments.'],
            ['code' => 'ITT103', 'name' => 'Programming Techniques', 'credits' => 3, 'prerequisites' => 'ITT107', 'description' => 'Focuses on program logic, pseudocode development, control structures, modular programming, data types, and fundamental debugging strategies.'],
            ['code' => 'ITT200', 'name' => 'Object Oriented Programming using C++', 'credits' => 3, 'prerequisites' => 'ITT103', 'description' => 'Explores object-oriented programming concepts using C++. It introduces classes and objects, encapsulation, inheritance, polymorphism, memory management, and the development of reusable software components using C++.'],
            ['code' => 'ITT211', 'name' => 'Computer Data Analysis', 'credits' => 3, 'prerequisites' => 'None', 'description' => 'Examines data analysis techniques, data visualization, and the use of software tools for data manipulation and reporting.'],
            ['code' => 'ITT201', 'name' => 'Data Communication & Networks I', 'credits' => 3, 'prerequisites' => 'ITT107', 'description' => 'Studies data transmission, network protocols, and the fundamentals of networking hardware and software.'],
            ['code' => 'ITT210', 'name' => 'Database Management Systems', 'credits' => 3, 'prerequisites' => 'ITT103', 'description' => 'Focuses on relational databases, SQL, normalization, data modelling, database design principles and managing secure and efficient data storage systems.'],
            ['code' => 'ITT302', 'name' => 'Operating Systems', 'credits' => 3, 'prerequisites' => 'None', 'description' => 'Explores process management, memory allocation, file systems, concurrency, and the interface between hardware and software across various operating system architectures.'],
            ['code' => 'ITT310', 'name' => 'Systems Analysis and Design', 'credits' => 3, 'prerequisites' => 'ITT210', 'description' => 'Covers requirements gathering, modelling, system design, prototyping, and software project documentation.'],
            ['code' => 'ITT401', 'name' => 'Information Assurance and Security', 'credits' => 3, 'prerequisites' => 'Completion of ITT208 & ITT210', 'description' => 'Explores security principles, risk management, cryptographic foundations, network defense strategies, and the legal and ethical frameworks governing information protection.'],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(
                ['code' => $course['code']],
                $course
            );
        }
    }
}
