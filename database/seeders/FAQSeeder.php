<?php

namespace Database\Seeders;

use App\Models\FAQ;
use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FAQSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hrDept = Department::where('name', 'Human Resources')->first();
        $itDept = Department::where('name', 'Information Technology')->first();
        $safetyDept = Department::where('name', 'Safety & Security')->first();

        $faqs = [
            // HR FAQs - English
            [
                'department_id' => $hrDept->id,
                'question' => 'How do I apply for annual leave?',
                'answer' => 'You can apply for annual leave through the HR portal or by submitting a leave application form to your supervisor at least 7 days in advance.',
                'language' => 'en',
            ],
            [
                'department_id' => $hrDept->id,
                'question' => 'What are the working hours?',
                'answer' => 'Standard working hours are 8:00 AM to 5:00 PM, Monday to Friday. Lunch break is from 12:00 PM to 1:00 PM.',
                'language' => 'en',
            ],
            // HR FAQs - Bahasa Malaysia
            [
                'department_id' => $hrDept->id,
                'question' => 'Bagaimana cara memohon cuti tahunan?',
                'answer' => 'Anda boleh memohon cuti tahunan melalui portal HR atau dengan mengemukakan borang permohonan cuti kepada penyelia anda sekurang-kurangnya 7 hari lebih awal.',
                'language' => 'ms',
            ],
            // IT FAQs - English
            [
                'department_id' => $itDept->id,
                'question' => 'How do I reset my password?',
                'answer' => 'You can reset your password by clicking "Forgot Password" on the login page or contact IT helpdesk at ext. 1234.',
                'language' => 'en',
            ],
            [
                'department_id' => $itDept->id,
                'question' => 'Who do I contact for technical support?',
                'answer' => 'Contact the IT helpdesk at ext. 1234 or email support@company.com for any technical issues.',
                'language' => 'en',
            ],
            // Safety FAQs - English
            [
                'department_id' => $safetyDept->id,
                'question' => 'What should I do in case of fire emergency?',
                'answer' => 'In case of fire: 1) Sound the fire alarm, 2) Evacuate immediately using nearest exit, 3) Proceed to assembly point, 4) Do not use elevators.',
                'language' => 'en',
            ],
            [
                'department_id' => $safetyDept->id,
                'question' => 'Apa yang perlu dilakukan semasa kecemasan kebakaran?',
                'answer' => 'Semasa kebakaran: 1) Bunyikan penggera kebakaran, 2) Berundur serta-merta menggunakan pintu keluar terdekat, 3) Pergi ke titik perhimpunan, 4) Jangan gunakan lif.',
                'language' => 'ms',
            ],
        ];

        foreach ($faqs as $faq) {
            FAQ::create($faq);
        }
    }
}
