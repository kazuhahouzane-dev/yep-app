<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Board;

class BoardSeeder extends Seeder
{
    public function run()
    {
        Board::create(['name' => 'Media', 'slug' => 'media', 'type' => 'yep']);
        Board::create(['name' => 'Advice', 'slug' => 'advice', 'type' => 'yep']);
        Board::create(['name' => 'Roundtable', 'slug' => 'roundtable', 'type' => 'yep']);
        Board::create(['name' => 'Nope', 'slug' => 'nope', 'type' => 'nope']);
    }
}