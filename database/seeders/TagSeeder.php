<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name'=> 'Web Design'
            ],
            [
                'name'=> 'HTML'
            ],
            [
                'name'=> 'CSS'
            ],
            [
                'name'=> 'JavaScript'
            ],
            [
                'name'=> 'PHP'
            ],
            [
                'name'=> 'Larave'
            ],
            [
                'name'=> 'React JS'
            ],
            [
                'name'=> 'Note JS'
            ]
        ];
        foreach($data as $record){
            Tag::create($record);
        }
    }
}
