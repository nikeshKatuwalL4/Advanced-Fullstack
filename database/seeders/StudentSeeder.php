<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

/**
 * Workshop 5: sample students, so the student page has several pages
 * to test pagination and search with.
 *
 * Run it with:  php artisan db:seed --class=StudentSeeder
 * Running it again does not create duplicates (matched by email).
 */
class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['Aarav Shrestha', 'Lalitpur', '2004-02-15'],
            ['Aayusha Karki', 'Kathmandu', '2003-07-21'],
            ['Bibek Thapa', 'Bhaktapur', '2002-11-03'],
            ['Bipana Gurung', 'Pokhara', '2004-05-09'],
            ['Dipesh Adhikari', 'Kathmandu', '2001-09-18'],
            ['Kabita Rai', 'Dharan', '2003-01-27'],
            ['Kiran Maharjan', 'Lalitpur', '2002-04-12'],
            ['Manisha Tamang', 'Kathmandu', '2004-08-30'],
            ['Nabin Poudel', 'Chitwan', '2001-12-05'],
            ['Niruta Basnet', 'Kathmandu', '2003-03-14'],
            ['Prabin Shakya', 'Lalitpur', '2002-06-22'],
            ['Pratiksha Joshi', 'Bhaktapur', '2004-10-01'],
            ['Rajan Bhandari', 'Butwal', '2001-02-08'],
            ['Rojina Magar', 'Pokhara', '2003-09-25'],
            ['Sagar Khadka', 'Kathmandu', '2002-01-17'],
            ['Sanjana Pandey', 'Biratnagar', '2004-04-04'],
            ['Sujan Lama', 'Kathmandu', '2003-11-11'],
            ['Sushma Ghimire', 'Lalitpur', '2002-08-19'],
            ['Suraj Bhattarai', 'Hetauda', '2001-05-29'],
            ['Trishna Koirala', 'Kathmandu', '2004-12-13'],
            ['Ujjwal Dahal', 'Bhaktapur', '2003-06-07'],
            ['Yamuna Sapkota', 'Kathmandu', '2002-03-23'],
            ['Yogesh Neupane', 'Pokhara', '2001-10-16'],
            ['Anjali Shrestha', 'Kathmandu', '2004-07-02'],
        ];

        foreach ($students as $index => [$name, $address, $dateOfBirth]) {
            // e.g. "Aarav Shrestha" -> aarav.shrestha@example.com
            $email = strtolower(str_replace(' ', '.', $name)) . '@example.com';

            Student::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'phone' => '98' . str_pad((string) (41000100 + $index * 137), 8, '0', STR_PAD_LEFT),
                    'address' => $address,
                    'date_of_birth' => $dateOfBirth,
                ]
            );
        }
    }
}
