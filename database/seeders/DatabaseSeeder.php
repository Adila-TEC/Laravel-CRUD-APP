<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         //Seed 100 students linked to that user
        Student::factory(100)->create();

        //student seed for scores
        Student::whereNull('score')->each(function($student){
        $student->score = fake()->numberBetween(0, 100);
        $student->save();
        });
       
        // Create 50 users

        $users = User::factory(50)->create();

        // Seed 100 students linked to that user
        // Student::factory(1)->create([
        //     //'user_id' => $users->id, //user is a collection not single user so this can not be used
        //     'user_id'=>fn()=>$users->random()->id, //grab individual user in a collection of user at a time
        // ]);
        

        //update scores column because i added it later and i need to keep existing records
        Teacher::whereNull('score')->each(function ($teacher) {
        $teacher->score = fake()->numberBetween(0, 100);
        $teacher->save();
        });
        //OR I could also use update() instead of each loop
        // Teacher::whereNull('score')->update([
        // 'score' => fake()->numberBetween(0, 100),
        // ]);

        Teacher::factory(50)->create();
        // Create one user (or more if you like)

        

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);      
       

    }
}
