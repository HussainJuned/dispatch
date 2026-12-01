<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

/** The paper's six sections, in menu order. */
class CategorySeeder extends Seeder
{
    public const SECTIONS = [
        'world' => ['World', 'News from beyond our borders: politics, diplomacy and the people they affect.'],
        'business' => ['Business', 'Markets, companies, work and the cost of living.'],
        'technology' => ['Technology', 'How the tools we use every day are changing, and who they change.'],
        'science' => ['Science', 'Discoveries, research and what they mean for the rest of us.'],
        'sports' => ['Sports', 'Results, stories and the people behind them.'],
        'culture' => ['Culture', 'Books, film, music, museums and the places they happen.'],
    ];

    public function run(): void
    {
        $position = 0;
        foreach (self::SECTIONS as $slug => [$name, $description]) {
            Category::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'description' => $description,
                'position' => ++$position,
            ]);
        }
    }
}
