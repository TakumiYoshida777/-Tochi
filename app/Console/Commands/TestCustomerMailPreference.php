<?php

namespace App\Console\Commands;

use App\Models\Customer;
use Illuminate\Console\Command;

class TestCustomerMailPreference extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:customerMailPreference';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        // 1. Create Dummy Customer
        $customerLastId = Customer::orderBy('id', 'desc')->first()->id;

        $customer = new Customer();
        $customer->insert([
            [
                'company_users_id' 			=> 3,
                'name'      				=> 'customer A',
                'email'      				=> 'customer_a_' . ($customerLastId + 1) . '@tochi-s.net',
                'password'      			=> bcrypt('12345678'),
                'is_customer_news_enabled'  => 1,
            ],
            [
                'company_users_id' 			=> 3,
                'name'      				=> 'customer B',
                'email'      				=> 'customer_b_' . ($customerLastId + 2) . '@tochi-s.net',
                'password'      			=> bcrypt('12345678'),
                'is_customer_news_enabled'  => 0,
            ],
            [
                'company_users_id' 			=> 3,
                'name'      				=> 'customer C',
                'email'      				=> 'customer_c_' . ($customerLastId + 3) . '@tochi-s.net',
                'password'      			=> bcrypt('12345678'),
                'is_customer_news_enabled'  => 1,
            ],
        ]);
        $this->info('3 Dummy Customer Created');
    }
}
