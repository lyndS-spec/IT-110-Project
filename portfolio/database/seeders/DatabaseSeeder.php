<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => config('portfolio.owner_email')],
            ['name' => 'Lyndy Fe B. Salise', 'password' => config('portfolio.owner_password')]
        );

        $projects = [
            ['The Moon: Superstitious Belief', 'A trifold brochure on a superstition about planting crops by moon phases, with the related scientific evidence.', 'Brochure', 'Canva, Graphic Design, Research', 'https://canva.link/zypw67yiydtv84h', '/images/moon.png'],
            ['Umbrellago', 'A brochure for an umbrella rental service at CSU Main Campus.', 'Brochure', 'Canva, Brand Design, Print Layout', 'https://canva.link/egiadaov1wc9a2v', '/images/umbrellago.png'],
            ['Tech Waste', 'An infographic on e-waste and ways people can help reduce it.', 'Infographic', 'Canva, Infographic Design, Data Research', 'https://canva.link/rsqg6vsx6lovi19', '/images/tcw.png'],
        ];

        foreach ($projects as [$title, $description, $category, $tools, $url, $image]) {
            Project::updateOrCreate(['title' => $title], [
                'description' => $description,
                'category' => $category,
                'tools' => $tools,
                'project_url' => $url,
                'image' => $image,
            ]);
        }
    }
}