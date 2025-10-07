<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $items = [
        	[
        		'id' =>1,
        		'type' =>'document',
        		'name' =>'Policy',
        		'status' =>1,
        		'color_code' =>'#642e4c',
        		'created_by' =>1,
        		'created_at' => date('Y-m-d H:i:s'),
	        	'updated_at' => date('Y-m-d H:i:s')
        	],
        	[
        		'id' =>2,
        		'type' =>'document',
        		'name' =>'Procedure',
        		'status' =>1,
        		'color_code' =>'#5fb56c',
        		'created_by' =>1,
        		'created_at' => date('Y-m-d H:i:s'),
	        	'updated_at' => date('Y-m-d H:i:s')
        	],
        	[
        		'id' =>3,
        		'type' =>'document',
        		'name' =>'Process',
        		'status' =>1,
        		'color_code' =>'#8aa428',
        		'created_by' =>1,
        		'created_at' => date('Y-m-d H:i:s'),
	        	'updated_at' => date('Y-m-d H:i:s')
        	],
        	[
        		'id' =>4,
        		'type' =>'document',
        		'name' =>'SOP',
        		'status' =>1,
        		'color_code' =>'#d73e4a',
        		'created_by' =>1,
        		'created_at' => date('Y-m-d H:i:s'),
	        	'updated_at' => date('Y-m-d H:i:s')
        	],
        	[
        		'id' =>5,
        		'type' =>'document',
        		'name' =>'Guideline',
        		'status' =>1,
        		'color_code' =>'#bcbcfa',
        		'created_by' =>1,
        		'created_at' => date('Y-m-d H:i:s'),
	        	'updated_at' => date('Y-m-d H:i:s')
        	],
        	[
        		'id' =>6,
        		'type' =>'document',
        		'name' =>'Agreements',
        		'status' =>1,
        		'color_code' =>'#b68293',
        		'created_by' =>1,
        		'created_at' => date('Y-m-d H:i:s'),
	        	'updated_at' => date('Y-m-d H:i:s')
        	],
        	[
        		'id' =>7,
        		'type' =>'document',
        		'name' =>'Contracts',
        		'status' =>1,
        		'color_code' =>'#b47e0d',
        		'created_by' =>1,
        		'created_at' => date('Y-m-d H:i:s'),
	        	'updated_at' => date('Y-m-d H:i:s')
        	],
        	[
        		'id' =>8,
        		'type' =>'document',
        		'name' =>'Audit Report',
        		'status' =>1,
        		'color_code' =>'#628d70',
        		'created_by' =>1,
        		'created_at' => date('Y-m-d H:i:s'),
	        	'updated_at' => date('Y-m-d H:i:s')
        	],
        	[
        		'id' =>9,
        		'type' =>'document',
        		'name' =>'Notice',
        		'status' =>1,
        		'color_code' =>'#51cbc8',
        		'created_by' =>1,
        		'created_at' => date('Y-m-d H:i:s'),
	        	'updated_at' => date('Y-m-d H:i:s')
        	],
        	[
        		'id' =>10,
        		'type' =>'document',
        		'name' =>'Statement of Applicability',
        		'status' =>1,
        		'color_code' =>'#0B615E',
        		'created_by' =>1,
        		'created_at' => date('Y-m-d H:i:s'),
	        	'updated_at' => date('Y-m-d H:i:s')
        	],
        	[
        		'id' =>11,
        		'type' =>'document',
        		'name' =>'Minutes of Meeting',
        		'status' =>1,
        		'color_code' =>'#F5A9A9',
        		'created_by' =>1,
        		'created_at' => date('Y-m-d H:i:s'),
	        	'updated_at' => date('Y-m-d H:i:s')
        	]
        ];
        Category::insert($items);
    }
}
