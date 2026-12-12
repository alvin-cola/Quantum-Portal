<?php

namespace Database\Factories;

use App\Models\Document;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->slug(3).'.pdf';

        return [
            'title' => ucfirst(fake()->words(3, true)),
            'type' => fake()->randomElement(config('portal.document_types')),
            'description' => fake()->sentence(),
            'path' => 'documents/'.$name,
            'original_name' => $name,
            'size' => fake()->numberBetween(20_000, 2_000_000),
        ];
    }
}
