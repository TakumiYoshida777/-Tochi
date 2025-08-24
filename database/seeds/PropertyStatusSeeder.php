<?php

use Carbon\Carbon;
use App\Models\PropertyStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class PropertyStatusSeeder extends Seeder {

    // All property statuses
    private $statuses = [
        [ 1, 'APPROVAL_PENDING', '承認待ち' ],
        [ 2, 'PUBLISHED', '掲載' ],
        [ 3, 'PUBLICATION_LIMITED', '掲載(限定)' ],
        [ 4, 'NOT_POSTED', '非掲載' ],
        [ 5, 'FINISH_PUBLISH', '掲載終了' ],
        [ 6, 'PARTLY_PUBLISHED', '掲載(一部終了)' ],
    ];

    // Truncate the table
    private function truncate(){
        Schema::disableForeignKeyConstraints();
        PropertyStatus::truncate();
        Schema::enableForeignKeyConstraints();
    }

    // Run the seeder
    public function run(){

        // Truncate the table
        $this->truncate();

        $propertyStatus = new PropertyStatus();
        foreach( $this->statuses as $status ){

            // Insert the record
            $propertyStatus->insert([
                'id' => $status[0],
                'name' => $status[1],
                'label' => $status[2],
            ]);
        }
    }
}
