<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Reference;
class ReferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $items = [
        	[
				'name' =>'Cybersecurity',
	        	'status' =>1,
	        	'items' => [
	        		[
			        	'name' =>'ISO 27001',
			        	'status' =>1,
	        		],
	        		[
			        	'name' =>'NIST SP 800-53',
			        	'status' =>1,
	        		],
	        		[
			        	'name' =>'NIST CSF',
			        	'status' =>1,
	        		],
	        		[
			        	'name' =>'PCI DSS',
			        	'status' =>1,
	        		],
	        		[
			        	'name' =>'HIPAA',
			        	'status' =>1,
	        		]
	        	]
        	],
        	[
				'name' =>'Data Privacy',
	        	'status' =>1,
	        	'items' => [
	        		[
			        	'name' =>'GDPR',
			        	'status' =>1,
	        		],
	        		[
			        	'name' =>'DPDPA',
			        	'status' =>1,
	        		],
	        		[
			        	'name' =>'PDPL',
			        	'status' =>1,
	        		],
	        		[
			        	'name' =>'ISO 27701',
			        	'status' =>1,
	        		]
	        	]
        	],
        	[
				'name' =>'OT Security',
	        	'status' =>1,
	        	'items' => [
	        		[
			        	'name' =>'ISA/IEC 62443',
			        	'status' =>1,
	        		],
	        		[
			        	'name' =>'NERC CIP',
			        	'status' =>1,
	        		],
	        		[
			        	'name' =>'EU DORA',
			        	'status' =>1,
	        		]
	        	]
        	],
        	[
				'name' =>'Risk Management',
	        	'status' =>1,
	        	'items' => [
	        		[
			        	'name' =>'ISO 27005',
			        	'status' =>1,
	        		],
	        		[
			        	'name' =>'NIST SP 800-30',
			        	'status' =>1,
	        		]
	        	]
        	]
        ];

        foreach($items as $item){
        	$ref = new Reference;
        	$ref->parent_id = NULL;
        	$ref->name = $item['name'];
        	$ref->status = $item['status'];
        	$ref->save();
        	foreach($item['items'] as $subitem){
        		$subref = new Reference;
	        	$subref->parent_id = $ref->id;
	        	$subref->name = $subitem['name'];
	        	$subref->status = $subitem['status'];
	        	$subref->save();
        	}
        }
    }
}
