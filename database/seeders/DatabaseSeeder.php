<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ResumeProfile;
use App\Models\Education;
use App\Models\WorkExperience;
use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Skill::truncate();
        WorkExperience::truncate();
        Education::truncate();
        ResumeProfile::truncate();
        User::truncate();
        Schema::enableForeignKeyConstraints();

        $users = [
            [
                'user' => [
                    'name'     => 'John Doe',
                    'email'    => 'john@example.com',
                    'password' => Hash::make('password'),
                ],
                'profiles' => [
                    [
                        'first_name'  => 'John',
                        'last_name'   => 'Doe',
                        'job_title'   => 'Senior Laravel Developer',
                        'phone'       => '+1 212 555 0101',
                        'address'     => '45 Broadway Ave',
                        'city'        => 'New York',
                        'zip_code'    => '10006',
                        'dob_day'     => '15',
                        'dob_month'   => 'March',
                        'dob_year'    => '1990',
                        'place_of_birth' => 'Boston, MA',
                        'driving_license' => 'Class A',
                        'gender'      => 'Male',
                        'nationality' => 'American',
                        'marital_status' => 'Single',
                        'linkedin'    => 'https://linkedin.com/in/johndoe',
                        'website'     => 'https://johndoe.dev',
                        'summary'     => 'Senior Laravel developer with 6+ years of experience building scalable web applications. Passionate about clean code, RESTful APIs, and agile development.',
                        'education' => [
                            [
                                'school_name'    => 'Massachusetts Institute of Technology',
                                'degree'         => 'Bachelor of Science',
                                'field_of_study' => 'Computer Science',
                                'start_date'     => '2008-09-01',
                                'end_date'       => '2012-06-30',
                                'description'    => 'Graduated with honors. Focused on software engineering and distributed systems.',
                            ],
                        ],
                        'work_experience' => [
                            [
                                'company_name'     => 'TechCorp Solutions',
                                'position'         => 'Senior Laravel Developer',
                                'start_date'       => '2019-03-01',
                                'end_date'         => null,
                                'responsibilities' => 'Lead backend development for a SaaS platform serving 50,000+ users. Architected RESTful APIs and optimized database queries reducing load time by 40%.',
                            ],
                            [
                                'company_name'     => 'Webify Agency',
                                'position'         => 'PHP Developer',
                                'start_date'       => '2016-06-01',
                                'end_date'         => '2019-02-28',
                                'responsibilities' => 'Developed and maintained client websites using Laravel and Vue.js. Collaborated with designers to implement pixel-perfect UIs.',
                            ],
                        ],
                        'skills' => [
                            ['skill_name' => 'Laravel',      'proficiency_level' => 'Expert'],
                            ['skill_name' => 'PHP',          'proficiency_level' => 'Expert'],
                            ['skill_name' => 'Vue.js',       'proficiency_level' => 'Advanced'],
                            ['skill_name' => 'MySQL',        'proficiency_level' => 'Advanced'],
                            ['skill_name' => 'REST APIs',    'proficiency_level' => 'Expert'],
                            ['skill_name' => 'Git',          'proficiency_level' => 'Advanced'],
                            ['skill_name' => 'Docker',       'proficiency_level' => 'Intermediate'],
                        ],
                    ],
                    [
                        'first_name'  => 'John',
                        'last_name'   => 'Doe',
                        'job_title'   => 'Full Stack Engineer',
                        'phone'       => '+1 212 555 0101',
                        'address'     => '45 Broadway Ave',
                        'city'        => 'New York',
                        'zip_code'    => '10006',
                        'dob_day'     => '15',
                        'dob_month'   => 'March',
                        'dob_year'    => '1990',
                        'place_of_birth' => 'Boston, MA',
                        'driving_license' => 'Class A',
                        'gender'      => 'Male',
                        'nationality' => 'American',
                        'marital_status' => 'Single',
                        'linkedin'    => 'https://linkedin.com/in/johndoe',
                        'website'     => 'https://johndoe.dev',
                        'summary'     => 'Full stack engineer with expertise in both frontend and backend development. Experienced in building end-to-end web solutions from database design to UI implementation.',
                        'education' => [
                            [
                                'school_name'    => 'Massachusetts Institute of Technology',
                                'degree'         => 'Bachelor of Science',
                                'field_of_study' => 'Computer Science',
                                'start_date'     => '2008-09-01',
                                'end_date'       => '2012-06-30',
                                'description'    => 'Graduated with honors. Focused on software engineering and distributed systems.',
                            ],
                        ],
                        'work_experience' => [
                            [
                                'company_name'     => 'StartupHub Inc.',
                                'position'         => 'Full Stack Engineer',
                                'start_date'       => '2020-01-01',
                                'end_date'         => null,
                                'responsibilities' => 'Built and deployed full stack features using Laravel, React, and Tailwind CSS. Managed CI/CD pipelines and AWS infrastructure.',
                            ],
                        ],
                        'skills' => [
                            ['skill_name' => 'Laravel',       'proficiency_level' => 'Expert'],
                            ['skill_name' => 'React',         'proficiency_level' => 'Advanced'],
                            ['skill_name' => 'Tailwind CSS',  'proficiency_level' => 'Advanced'],
                            ['skill_name' => 'PostgreSQL',    'proficiency_level' => 'Intermediate'],
                            ['skill_name' => 'AWS',           'proficiency_level' => 'Intermediate'],
                            ['skill_name' => 'TypeScript',    'proficiency_level' => 'Intermediate'],
                        ],
                    ],
                ],
            ],
            [
                'user' => [
                    'name'     => 'Jane Smith',
                    'email'    => 'jane@example.com',
                    'password' => Hash::make('password'),
                ],
                'profiles' => [
                    [
                        'first_name'  => 'Jane',
                        'last_name'   => 'Smith',
                        'job_title'   => 'Lead Frontend Developer',
                        'phone'       => '+1 310 555 0198',
                        'address'     => '820 Sunset Blvd',
                        'city'        => 'Los Angeles',
                        'zip_code'    => '90028',
                        'dob_day'     => '22',
                        'dob_month'   => 'July',
                        'dob_year'    => '1988',
                        'place_of_birth' => 'San Francisco, CA',
                        'driving_license' => 'Class B',
                        'gender'      => 'Female',
                        'nationality' => 'American',
                        'marital_status' => 'Married',
                        'linkedin'    => 'https://linkedin.com/in/janesmith',
                        'website'     => 'https://janesmith.io',
                        'summary'     => 'Lead frontend developer with 8+ years of experience crafting beautiful and performant user interfaces. Specialist in Vue.js and React ecosystems.',
                        'education' => [
                            [
                                'school_name'    => 'Stanford University',
                                'degree'         => 'Bachelor of Arts',
                                'field_of_study' => 'Human-Computer Interaction',
                                'start_date'     => '2006-09-01',
                                'end_date'       => '2010-06-15',
                                'description'    => 'Specialized in UI/UX design principles and frontend technologies.',
                            ],
                            [
                                'school_name'    => 'Stanford University',
                                'degree'         => 'Master of Science',
                                'field_of_study' => 'Computer Science',
                                'start_date'     => '2010-09-01',
                                'end_date'       => '2012-06-15',
                                'description'    => 'Research focused on web performance optimization and accessibility.',
                            ],
                        ],
                        'work_experience' => [
                            [
                                'company_name'     => 'PixelPerfect Studios',
                                'position'         => 'Lead Frontend Developer',
                                'start_date'       => '2018-04-01',
                                'end_date'         => null,
                                'responsibilities' => 'Lead a team of 5 frontend developers building a design system used across 3 products. Improved Lighthouse performance scores from 62 to 95.',
                            ],
                            [
                                'company_name'     => 'Creative Digital Co.',
                                'position'         => 'Frontend Developer',
                                'start_date'       => '2014-07-01',
                                'end_date'         => '2018-03-31',
                                'responsibilities' => 'Developed interactive UIs for e-commerce platforms. Implemented animations and micro-interactions using GSAP and CSS.',
                            ],
                        ],
                        'skills' => [
                            ['skill_name' => 'Vue.js',        'proficiency_level' => 'Expert'],
                            ['skill_name' => 'React',         'proficiency_level' => 'Expert'],
                            ['skill_name' => 'Tailwind CSS',  'proficiency_level' => 'Expert'],
                            ['skill_name' => 'JavaScript',    'proficiency_level' => 'Expert'],
                            ['skill_name' => 'TypeScript',    'proficiency_level' => 'Advanced'],
                            ['skill_name' => 'Figma',         'proficiency_level' => 'Advanced'],
                            ['skill_name' => 'GSAP',          'proficiency_level' => 'Intermediate'],
                        ],
                    ],
                    [
                        'first_name'  => 'Jane',
                        'last_name'   => 'Smith',
                        'job_title'   => 'UI/UX Designer & Developer',
                        'phone'       => '+1 310 555 0198',
                        'address'     => '820 Sunset Blvd',
                        'city'        => 'Los Angeles',
                        'zip_code'    => '90028',
                        'dob_day'     => '22',
                        'dob_month'   => 'July',
                        'dob_year'    => '1988',
                        'place_of_birth' => 'San Francisco, CA',
                        'driving_license' => 'Class B',
                        'gender'      => 'Female',
                        'nationality' => 'American',
                        'marital_status' => 'Married',
                        'linkedin'    => 'https://linkedin.com/in/janesmith',
                        'website'     => 'https://janesmith.io',
                        'summary'     => 'UI/UX designer and developer bridging the gap between design and engineering. Experienced in creating user-centered designs backed by research and data.',
                        'education' => [
                            [
                                'school_name'    => 'Stanford University',
                                'degree'         => 'Bachelor of Arts',
                                'field_of_study' => 'Human-Computer Interaction',
                                'start_date'     => '2006-09-01',
                                'end_date'       => '2010-06-15',
                                'description'    => 'Specialized in UI/UX design principles and frontend technologies.',
                            ],
                        ],
                        'work_experience' => [
                            [
                                'company_name'     => 'DesignFlow Agency',
                                'position'         => 'UI/UX Designer & Developer',
                                'start_date'       => '2020-06-01',
                                'end_date'         => null,
                                'responsibilities' => 'Conducted user research, created wireframes and prototypes in Figma, and implemented designs in Vue.js. Reduced user drop-off rate by 30%.',
                            ],
                        ],
                        'skills' => [
                            ['skill_name' => 'Figma',         'proficiency_level' => 'Expert'],
                            ['skill_name' => 'Adobe XD',      'proficiency_level' => 'Expert'],
                            ['skill_name' => 'Vue.js',        'proficiency_level' => 'Advanced'],
                            ['skill_name' => 'CSS Animations','proficiency_level' => 'Advanced'],
                            ['skill_name' => 'User Research', 'proficiency_level' => 'Advanced'],
                            ['skill_name' => 'Prototyping',   'proficiency_level' => 'Expert'],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($users as $userData) {
            $user = User::create($userData['user']);

            foreach ($userData['profiles'] as $profileData) {
                $profile = ResumeProfile::create([
                    'user_id'         => $user->id,
                    'first_name'      => $profileData['first_name'],
                    'last_name'       => $profileData['last_name'],
                    'job_title'       => $profileData['job_title'],
                    'email'           => $user->email,
                    'phone'           => $profileData['phone'],
                    'address'         => $profileData['address'],
                    'city'            => $profileData['city'],
                    'zip_code'        => $profileData['zip_code'],
                    'dob_day'         => $profileData['dob_day'],
                    'dob_month'       => $profileData['dob_month'],
                    'dob_year'        => $profileData['dob_year'],
                    'place_of_birth'  => $profileData['place_of_birth'],
                    'driving_license' => $profileData['driving_license'],
                    'gender'          => $profileData['gender'],
                    'nationality'     => $profileData['nationality'],
                    'marital_status'  => $profileData['marital_status'],
                    'linkedin'        => $profileData['linkedin'],
                    'website'         => $profileData['website'],
                    'summary'         => $profileData['summary'],
                ]);

                foreach ($profileData['education'] as $edu) {
                    Education::create([
                        'resume_profile_id' => $profile->id,
                        'school_name'       => $edu['school_name'],
                        'degree'            => $edu['degree'],
                        'field_of_study'    => $edu['field_of_study'],
                        'start_date'        => $edu['start_date'],
                        'end_date'          => $edu['end_date'],
                        'description'       => $edu['description'],
                    ]);
                }

                foreach ($profileData['work_experience'] as $work) {
                    WorkExperience::create([
                        'resume_profile_id' => $profile->id,
                        'company_name'      => $work['company_name'],
                        'position'          => $work['position'],
                        'start_date'        => $work['start_date'],
                        'end_date'          => $work['end_date'],
                        'responsibilities'  => $work['responsibilities'],
                    ]);
                }

                foreach ($profileData['skills'] as $skill) {
                    Skill::create([
                        'resume_profile_id' => $profile->id,
                        'skill_name'        => $skill['skill_name'],
                        'proficiency_level' => $skill['proficiency_level'],
                    ]);
                }
            }
        }
    }
}