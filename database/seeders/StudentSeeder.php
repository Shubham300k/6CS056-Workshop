<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

/**
 * Workshop 5: adds sample students so pagination has several pages.
 * Run with: php artisan db:seed --class=StudentSeeder
 */
class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['Aarav Shrestha', '9801000001', 'Kathmandu'],
            ['Anisha Gurung', '9801000002', 'Pokhara'],
            ['Bikash Tamang', '9801000003', 'Lalitpur'],
            ['Binita Rai', '9801000004', 'Dharan'],
            ['Dipesh Karki', '9801000005', 'Bhaktapur'],
            ['Kritika Thapa', '9801000006', 'Butwal'],
            ['Manish Adhikari', '9801000007', 'Chitwan'],
            ['Nisha Maharjan', '9801000008', 'Kirtipur'],
            ['Prakash Basnet', '9801000009', 'Biratnagar'],
            ['Rojina Magar', '9801000010', 'Hetauda'],
            ['Sagar Poudel', '9801000011', 'Kathmandu'],
            ['Sushma KC', '9801000012', 'Pokhara'],
            ['John Smith', '9801000013', 'Lalitpur'],
            ['Johnny Lama', '9801000014', 'Kathmandu'],
            ['Yubraj Khadka', '9801000015', 'Janakpur'],
        ];

        foreach ($students as [$name, $phone, $address]) {
            $email = strtolower(str_replace(' ', '.', $name)) . '@example.com';

            Student::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'phone' => $phone, 'address' => $address],
            );
        }
    }
}
