<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GeneratePropertyType extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'append:db';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Append Table or Seed Database';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $this->call('migrate', [
            '--path' => '/database/migrations/2021_09_21_171259_create_property_type_table.php'
        ]);
        $this->call('db:seed', [
            '--class' => 'PropertyTypeSeeder'
        ]);
        $this->call('migrate');
    }
}
