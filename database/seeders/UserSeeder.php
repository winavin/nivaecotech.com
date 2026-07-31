<?php

namespace Database\Seeders;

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
            ]
        );
        $superAdmin->assignRole('super-administrator');

        // 2. All Personnel from Organization Chart PDF
        $orgChartUsers = [
            // Executive & Direct Reports
            ['name' => 'Ajay Ramesh Mundada', 'email' => 'ajaymundada@nivaecotech.com'],
            ['name' => 'Sagar Sanjeev Dabhade', 'email' => 'hrd@nivaecotech.com'],
            ['name' => 'Deepak Gokuldas Mundada', 'email' => 'deepak@nivaecotech.com'],
            ['name' => 'Sushil Patil', 'email' => 'billtoniva@gmail.com'],
            ['name' => 'Aniruddha Pandit', 'email' => 'aniruddhapandit@nivaecotech.com'],
            ['name' => 'Jyotiprasad Shinde'],
            ['name' => 'Raj Raju Pandit', 'email' => 'raj@nivaecotech.com'],
            ['name' => 'Ayush Agrawal', 'email' => 'ayushagrawal@nivaecotech.com'],
            ['name' => 'Pravesh Rajesh Bhargava', 'email' => 'praveshbhargava@nivaecotech.com'],
            ['name' => 'Acharan Bhanu Chandel', 'email' => 'acharan@nivaecotech.com'],

            // Under Deepak Gokuldas Mundada (Operation Head)
            ['name' => 'Devsing Rathod', 'email' => 'dev@nivaecotech.com'],
            ['name' => 'Santosh Deoraoji', 'email' => 'santosh@nivaecotech.com'],
            ['name' => 'Vivek Dattatraya'],
            ['name' => 'Dinesh Dattatray'],
            ['name' => 'Prashant Limbaji', 'email' => 'prashant.limbaji@nivaecotech.com'],
            ['name' => 'Abdul Samad Yondage', 'email' => 'abdul.samad@nivaecotech.com'],
            ['name' => 'Rahul Dattatray', 'email' => 'rahul.dattatray@nivaecotech.com'],
            ['name' => 'Vikram Vijaykumar', 'email' => 'vikram.vijaykumar@nivaecotech.com'],
            ['name' => 'Ganesh Rajendra', 'email' => 'ganesh.rajendra@nivaecotech.com'],
            ['name' => 'Ankush Narayan', 'email' => 'ankush.narayan@nivaecotech.com'],
            ['name' => 'Om Vijay Kokare', 'email' => 'om.kokare@nivaecotech.com'],
            ['name' => 'Sudhir Shinde', 'email' => 'sudhir.shinde@nivaecotech.com'],
            ['name' => 'Sambhaji Shivaji', 'email' => 'sambhaji.shivaji@nivaecotech.com'],
            ['name' => 'Mahesh Pralhad', 'email' => 'mahesh.pralhad@nivaecotech.com'],
            ['name' => 'Tushar Sanjay Howal', 'email' => 'tushar.howal@nivaecotech.com'],
            ['name' => 'Somnath Pandit', 'email' => 'somnath.pandit@nivaecotech.com'],
            ['name' => 'Aniket Vaman Shinde', 'email' => 'aniket.shinde@nivaecotech.com'],
            ['name' => 'Sandipakumar', 'email' => 'sandipakumar@nivaecotech.com'],
            ['name' => 'Gaibee Balu Sutar', 'email' => 'gaibee.sutar@nivaecotech.com'],
            ['name' => 'Sudhir Balaso Dhage', 'email' => 'sudhir.dhage@nivaecotech.com'],
            ['name' => 'Ajit Shrimant Khandekar', 'email' => 'ajit.khandekar@nivaecotech.com'],
            ['name' => 'Amar Balbhim Metkari', 'email' => 'amar.metkari@nivaecotech.com'],
            ['name' => 'Akshay Ghule', 'email' => 'akshay.ghule@nivaecotech.com'],
            ['name' => 'Akshay Kamble', 'email' => 'akshay.kamble@nivaecotech.com'],
            ['name' => 'Tushar Mali', 'email' => 'tushar.mali@nivaecotech.com'],
            ['name' => 'Ankush Namdev Dodake', 'email' => 'ankush.dodake@nivaecotech.com'],
            ['name' => 'Abhishek Mane', 'email' => 'abhishek.mane@nivaecotech.com'],
            ['name' => 'Shrikant Jayant Gove', 'email' => 'shrikant.gove@nivaecotech.com'],
            ['name' => 'Vijay Vikas Lokhande', 'email' => 'vijay.lokhande@nivaecotech.com'],
            ['name' => 'Kundlik Uttam Solanakar', 'email' => 'kundlik.solanakar@nivaecotech.com'],
            ['name' => 'Mahesh Mohan Hembade', 'email' => 'mahesh.hembade@nivaecotech.com'],
            ['name' => 'Digambar Mayappa Yedave', 'email' => 'digambar.yedave@nivaecotech.com'],

            // Under Sushil Patil (Chief Financial Officer)
            ['name' => 'Pooja Kundan Virkar', 'email' => 'pooja.virkar@nivaecotech.com'],
            ['name' => 'Pradnya Shirke', 'email' => 'pradnya.shirke@nivaecotech.com'],
            ['name' => 'Amol Shantaram', 'email' => 'amol.shantaram@nivaecotech.com'],
            ['name' => 'Shantanu Bamane', 'email' => 'shantanu.bamane@nivaecotech.com'],
            ['name' => 'Rahul Balu Jadhav', 'email' => 'rahul.jadhav@nivaecotech.com'],
            ['name' => 'Vijay Balasaheb', 'email' => 'vijay.balasaheb@nivaecotech.com'],
            ['name' => 'Deeksha Dileep', 'email' => 'deeksha.dileep@nivaecotech.com'],
            ['name' => 'Jayesh', 'email' => 'jayesh@nivaecotech.com'],
            ['name' => 'Shriram', 'email' => 'shriram@nivaecotech.com'],

            // Under Ayush Agrawal (Operation Head)
            ['name' => 'Praphulla Purandare', 'email' => 'praphulla.purandare@nivaecotech.com'],
            ['name' => 'Sahil Ashok Kamble', 'email' => 'sahil.kamble@nivaecotech.com'],
            ['name' => 'Dharmendra Bahadur', 'email' => 'dharmendra.bahadur@nivaecotech.com'],
            ['name' => 'Laljee Singh Yadav', 'email' => 'laljee.yadav@nivaecotech.com'],
            ['name' => 'Akshay Anant Patil', 'email' => 'akshay.patil@nivaecotech.com'],
            ['name' => 'Umesh Uddhavrao', 'email' => 'umesh.uddhavrao@nivaecotech.com'],
        ];

        foreach ($orgChartUsers as $userData) {
            User::updateOrCreate(
                ! empty($userData['email']) ? ['email' => $userData['email']] : ['name' => $userData['name']],
                [
                    'name' => $userData['name'],
                    'email' => $userData['email'] ?? null,
                    'mobile' => $userData['mobile'] ?? null,
                    'password' => bcrypt('password'),
                ]
            );
        }
    }
}
