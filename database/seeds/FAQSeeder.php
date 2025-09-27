<?php

namespace Database\Seeders;

use App\Models\FAQ;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FAQSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $arr = [];
        array_push(
            $arr, 
            array(
                "question" => "What platforms in ProBridge on ?", 
                'answer'=> 'Only the web', 
                'rating' => 10
            )
        );

        array_push(
            $arr, 
            ['question' => 'Is my personal data safe and secure when using ProBridge?', "answer"=> 'Communication on ProBridge is encrypted, therefore safe', "rating" => 35]
        );

        array_push(
            $arr,
            ['question' => 'Who do I contact if I have questions or need support?', "answer"=> 'Please Contact Our Support Number', "rating" => 100]
        );

        array_push(
            $arr,
            ['question' => 'How can i cancel my account?', "answer"=> 'Please Contact support', "rating" => 100]
        );

        array_push(
            $arr,
            ['question' => 'How can I report a bug to the developer?', "answer"=> 'Please Contact support', "rating" => 100]
        );

        array_push(
            $arr,
            ['question' => 'What can i use ProBridge for?', "answer"=> 'To manage your students enrollment, Acquire new student applicants', "rating" => 50]
        );

        array_push(
            $arr,
            ['question' => 'Do you have different subscription plans?', "answer"=> 'Yes, there are various plans suitable for your need', "rating" => 10]
        );

        array_push(
            $arr,
            ['question' => 'Can I use Probridge on multiple devices simulaneously?', "answer"=> 'Yes, probridge can be used on multiple devices', "rating" => 100]
        );

        array_push(
            $arr,
            ['question' => 'Can I share my account with others?', "answer"=> 'Yes, you can share your account with others as guided by our policy', "rating" => 100]
        );

        foreach($arr as $data){
            FAQ::create($data);
        }
    }
}
