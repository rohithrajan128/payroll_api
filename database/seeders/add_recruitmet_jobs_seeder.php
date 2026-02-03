<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class add_recruitmet_jobs_seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('recruitment_jobs')->insert([
            [
                'job_title' => 'Vue.js Developer',
                'description' => 'We are seeking a dedicated Vue.js front-end developer to join our growing company. You will work as part of a team to develop fast, well-tested, and performant code for various web and mobile applications using Vue.js. As a Vue.js front-end developer, you will be expected to work with standard programming tools such as version control and deployment software, follow industry best practices, write tests for the code you write, and follow all applicable coding guidelines.',
                'no_of_vacancies' => 5,
                'slug' => 'vuejs-developer',
            ],
            [
                'job_title' => 'Laravel Developer',
                'description' => 'We are searching for a Laravel developer to build web applications for our company. In this role, you will design and create projects using Laravel framework and PHP, and assist the team in delivering high-quality web applications, services, and tools for our business.',
                'no_of_vacancies' => 3,
                'slug' => 'laravel-developer',
            ],
            [
                'job_title' => 'Oracle Developer',
                'description' => 'Oracle developer tasks are to perform the design and development of Oracle applications permitting to project requirements. Typically, the design, code, and sustain the Oracle systems based on established standards.They develop Oracle reports, modifying existing codes to optimize Oracle applications and develop database procedures. In addition, they provide technical support to other Developers as needed from analyzing and troubleshooting system issues timely.',
                'no_of_vacancies' => 4,
                'slug' => 'oracle-developer',
            ],
            [
                'job_title' => 'ReactJS Developer',
                'description' => 'A React developer is responsible for the design and implementation of user interfaces (UIs) and UI components using React, a front-end JavaScript library. They develop and maintain UIs for web and mobile apps. They must have high-level expertise using React and a deep understanding of all stages of the software development life cycle.They should have significant experience using JavaScript or Typescript, strong math skills, and a good working knowledge of debugging tools.',
                'no_of_vacancies' => 3,
                'slug' => 'react-developer',
            ],
            [
                'job_title' => 'Systems Administrator',
                'description' => 'The Systems Administrator will maintain, upgrade and provide support for clients software, hardware, and networks. The Systems Administrator needs to be able to diagnose and resolve problems quickly be available to respond to help desk requests after hours. The individual should be able easily to communicate technical concerns and solutions to many different people with varying degrees of technical knowledge as well as work with individuals in all department to help solve their technical issues.',
                'no_of_vacancies' => 1,
                'slug' => 'systems-administrator',
            ],
           
           
        ]);
    }
}
