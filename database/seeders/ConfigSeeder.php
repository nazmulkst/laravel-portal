<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Config;

class ConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $keyArray = [
            'api_url' => 'https://sample.com',
            'api_key' => '123-test',
            'api_password' => 'hello-pass',
            'template_url' => 'http://laravel.hww/files/uploads/template.csv',
        ];
        foreach ($keyArray as $key=>$item) {
            Config::create([
                'config_key' => $key,
                'config_value' => $item
            ]);
        }
    }
}
