<?php

use App\Models\ScrapingFrequency;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ScrapingFrequencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    private $frequencies = [
        [1, '1 day week'],
        [2, '3 days week'],
        [3, '5 days week'],
    ];

    private function truncate()
    {
        Schema::disableForeignKeyConstraints();
        ScrapingFrequency::truncate();
        Schema::enableForeignKeyConstraints();
    }

    public function run()
    {
        $this->truncate();
        $scarpingFrequency = new ScrapingFrequency();
        foreach ($this->frequencies as $frequency) {

            // Insert the record
            $scarpingFrequency->create([
                'id' => $frequency[0],
                'label' => $frequency[1],
            ]);
        }
    }
}
