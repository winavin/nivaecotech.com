<?php

namespace Database\Seeders;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Super Administrator
        $superAdmin = User::updateOrCreate(
            ['email' => 'super-admin@nivaecotech.com'],
            [
                'name' => 'Super Administrator',
                'password' => bcrypt('password'),
                'status' => UserStatus::Active,
            ]
        );
        $superAdmin->assignRole('super-administrator');

        // 2. All Personnel from Organization Chart PDF
        $orgChartUsers = [
            // Executive & Direct Reports
            ['name' => 'Ajay Ramesh Mundada', 'email' => 'ajaymundada@nivaecotech.com'],
            ['name' => 'Vandana Mundada', 'email' => 'vandanamundada@nivaecotech.com'],
            ['name' => 'Sagar Sanjeev Dabhade', 'email' => 'hrd@nivaecotech.com'],
            ['name' => 'Deepak Gokuldas Mundada', 'email' => 'deepak@nivaecotech.com'],
            ['name' => 'Vikash Shevde', 'email' => 'vikas@nivaecotech.com'],
            ['name' => 'Sushil Patil', 'email' => 'sushil@nivaecotech.com'],
            ['name' => 'Aniruddha Pandit', 'email' => 'aniruddhapandit@nivaecotech.com'],
            ['name' => 'Jyotiprasad Shinde'],
            ['name' => 'Raj Raju Pandit', 'email' => 'raj@nivaecotech.com'],
            ['name' => 'Ayush Agrawal', 'email' => 'ayushagrawal@nivaecotech.com'],
            ['name' => 'Pravesh Rajesh Bhargava', 'email' => 'praveshbhargava@nivaecotech.com'],
            ['name' => 'Acharan Bhanu Chandel', 'email' => 'acharan@nivaecotech.com'],
            ['name' => 'Shashank Sapre', 'email' => 'shashank@nivaecotech.com'],
            ['name' => 'Raghav Kabra', 'email' => 'raghavkabra@nivaecotech.com'],
            ['name' => 'Santosh Kadu', 'email' => 'santoshk@nivaecotech.com'],
            ['name' => 'Santosh Joshi', 'email' => 'santoshjoshi@nivaecotech.com'],

            // Under Deepak Gokuldas Mundada (Operation Head)
            ['name' => 'Devsing Rathod', 'email' => 'dev@nivaecotech.com'],
            ['name' => 'Santosh Deoraoji', 'email' => 'santosh@nivaecotech.com'],
            ['name' => 'Vivek Dattatraya'],
            ['name' => 'Dinesh Dattatray'],
            ['name' => 'Prashant Limbaji'],
            ['name' => 'Abdul Samad Yondage'],
            ['name' => 'Rahul Dattatray'],
            ['name' => 'Vikram Vijaykumar'],
            ['name' => 'Ganesh Rajendra'],
            ['name' => 'Ankush Narayan'],
            ['name' => 'Om Vijay Kokare'],
            ['name' => 'Sudhir Shinde', 'email' => 'sudhir@nivaecotech.com'],
            ['name' => 'Sambhaji Shivaji'],
            ['name' => 'Mahesh Pralhad'],
            ['name' => 'Tushar Sanjay Howal'],
            ['name' => 'Somnath Pandit'],
            ['name' => 'Aniket Vaman Shinde', 'email' => 'aniket@nivaecotech.com'],
            ['name' => 'Sandipakumar'],
            ['name' => 'Gaibee Balu Sutar'],
            ['name' => 'Sudhir Balaso Dhage'],
            ['name' => 'Ajit Shrimant Khandekar'],
            ['name' => 'Amar Balbhim Metkari'],
            ['name' => 'Akshay Ghule'],
            ['name' => 'Akshay Kamble'],
            ['name' => 'Tushar Mali'],
            ['name' => 'Ankush Namdev Dodake'],
            ['name' => 'Abhishek Mane'],
            ['name' => 'Shrikant Jayant Gove'],
            ['name' => 'Vijay Vikas Lokhande'],
            ['name' => 'Kundlik Uttam Solanakar'],
            ['name' => 'Mahesh Mohan Hembade'],
            ['name' => 'Digambar Mayappa Yedave'],

            // Under Sushil Patil (Chief Financial Officer)
            ['name' => 'Pooja Kundan Virkar'],
            ['name' => 'Pradnya Shirke'],
            ['name' => 'Amol Shantaram'],
            ['name' => 'Shantanu Bamane'],
            ['name' => 'Rahul Balu Jadhav'],
            ['name' => 'Vijay Balasaheb'],
            ['name' => 'Deeksha Dileep'],
            ['name' => 'Jayesh', 'email' => 'jayesh@nivaecotech.com'],
            ['name' => 'Shriram', 'email' => 'sriram@nivaecotech.com'],

            // Under Ayush Agrawal (Operation Head)
            ['name' => 'Praphulla Purandare', 'email' => 'praphulla@nivaecotech.com'],
            ['name' => 'Sahil Ashok Kamble', 'email' => 'sahil@nivaecotech.com'],
            ['name' => 'Dharmendra Bahadur'],
            ['name' => 'Laljee Singh Yadav'],
            ['name' => 'Akshay Anant Patil'],
            ['name' => 'Umesh Uddhavrao'],
        ];

        foreach ($orgChartUsers as $userData) {
            User::updateOrCreate(
                ['name' => $userData['name']],
                [
                    'name' => $userData['name'],
                    'email' => $userData['email'] ?? null,
                    'mobile' => $userData['mobile'] ?? null,
                    'password' => bcrypt('password'),
                    'status' => UserStatus::Active,
                ]
            );
        }
    }
}
