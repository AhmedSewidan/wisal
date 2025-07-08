<?php

namespace Modules\User\Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Modules\Category\Entities\Category;

class ClientDatabaseSeeder extends Seeder
{
    public function run()
    {
        DB::beginTransaction();
        try {
            $faker = Faker::create();
            $currentTimestamp = Carbon::now();

            // Step 1: Prepare clients data
            $clientsData = [];
            for ($i = 0; $i < 100; $i++) {
                $clientsData[] = [
                    'name'       => $faker->name,
                    'email'      => $faker->unique()->safeEmail,
                    'phone'      => $faker->unique()->phoneNumber(),
                    'phone_code' => '+20',
                    'password'   => Hash::make('123456'),
                    'status'     => true,
                    'is_verified'=> true,
                    'created_at' => $currentTimestamp,
                    'updated_at' => $currentTimestamp,
                ];
            }

            DB::table('clients')->insert($clientsData);
            $clientIds = DB::table('clients')->orderBy('id', 'desc')->take(100)->pluck('id')->toArray();

            // Step 3: Create category and values
            $category = Category::create([
                'title'             => 'اهتماماتك',
                'question'          => 'ما هي اهتماماتك؟',
                'max_num_choices'   => 3,
                'show_in_register'  => true,
                'show_in_filter'    => true,
            ]);

            $categoryValuesData = [
                ['category_id' => $category->id, 'value' => json_encode(['ar' => 'كرة القدم', 'en' => 'Football'])],
                ['category_id' => $category->id, 'value' => json_encode(['ar' => 'السباحة', 'en' => 'Swimming'])],
                ['category_id' => $category->id, 'value' => json_encode(['ar' => 'ركوب الخيل', 'en' => 'Horse Riding'])],
                ['category_id' => $category->id, 'value' => json_encode(['ar' => 'الشطرنج', 'en' => 'Chess'])],
                ['category_id' => $category->id, 'value' => json_encode(['ar' => 'الأكل', 'en' => 'Eating'])],
            ];
            DB::table('category_values')->insert($categoryValuesData);

            // Step 5: Fetch category values IDs
            $categoryValues = $category->categoryValues()->pluck('id')->toArray();
            $maxNumChoices = $category->max_num_choices;

            // Step 6: Prepare profiles and answers data
            $profilesData = [];
            $answersData = [];
            foreach ($clientIds as $clientId) {
                $profilesData[] = [
                    'client_id'    => $clientId,
                    'state_id'     => null,
                    'length'       => $faker->randomFloat(2, 150, 190),
                    'national_id'  => $faker->numerify('##########'),
                    'age'          => $faker->numberBetween(18, 30),
                    'gender'       => $faker->randomElement(['male', 'female']),
                    'education'    => $faker->randomElement(['High School', 'Bachelor', 'Master', 'PhD']),
                    'bio'          => $faker->paragraph,
                    'likes_count'  => $faker->numberBetween(0, 1000),
                    'image_status' => $faker->boolean,
                    'created_at'   => $currentTimestamp,
                    'updated_at'   => $currentTimestamp,
                ];

                for ($i = 0; $i < $maxNumChoices; $i++) {
                    $answersData[] = [
                        'client_id'         => $clientId,
                        'category_value_id' => $faker->randomElement($categoryValues),
                        'created_at'        => $currentTimestamp,
                        'updated_at'        => $currentTimestamp,
                    ];
                }
            }

            // Log data for debugging
            Log::info('Profiles Data: ', $profilesData);
            Log::info('Answers Data: ', $answersData);

            // Step 7: Batch insert profiles and answers
            DB::table('profiles')->insert($profilesData);
            DB::table('category_value_client')->insert($answersData);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            dd($e->getMessage());
        }
    }
}
