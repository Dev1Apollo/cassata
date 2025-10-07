<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class iso27001soaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('iso_27001_soas')->insert([
            [
                'id' => 1,
                'control_category' => 'Organizational Controls',
                'control_no' => '5.100',
                'control_name' => 'Policies for information security',
                'controls_description' => 'Information security policy and topic-specific policies shall be defined, approved by management, published, communicated to and acknowledged by relevant personnel and relevant interested parties, and reviewed at planned intervals and if significant changes occur.',
                'type_of_control' => 'Preventive',
                'control_confidentiality' => 'Yes',
                'preserve_integrity' => 'Yes',
                'ensure_availability' => 'Yes',
                'applicability' => '',
                'justification' => '',
                'implementation_status' => '',
                'compensatory_controls' => '',
                'policy' => 'ISMS policies',
                'process' => '',
                'procedure' => '',
                'template' => '',
            ],
            [
                'id' => 2,
                'control_category' => 'Organizational Controls',
                'control_no' => '5.200',
                'control_name' => 'Information security roles and responsibilities',
                'controls_description' => 'Information security roles and responsibilities shall be defined and allocated according to the organization needs.',
                'type_of_control' => 'Preventive',
                'control_confidentiality' => 'Yes',
                'preserve_integrity' => 'Yes',
                'ensure_availability' => 'Yes',
                'applicability' => '',
                'justification' => '',
                'implementation_status' => '',
                'compensatory_controls' => '',
                'policy' => 'Information Security Policy',
                'process' => '',
                'procedure' => '',
                'template' => '',
            ],
            // Continue with all other controls in the same format...
            // Control 3
            [
                'id' => 3,
                'control_category' => 'Organizational Controls',
                'control_no' => '5.300',
                'control_name' => 'Segregation of duties',
                'controls_description' => 'Conflicting duties and conflicting areas of responsibility shall be segregated.',
                'type_of_control' => 'Preventive',
                'control_confidentiality' => 'Yes',
                'preserve_integrity' => 'Yes',
                'ensure_availability' => 'Yes',
                'applicability' => '',
                'justification' => '',
                'implementation_status' => '',
                'compensatory_controls' => '',
                'policy' => 'Information Security Policy',
                'process' => '',
                'procedure' => '',
                'template' => '',
            ],
            // Control 4
            [
                'id' => 4,
                'control_category' => 'Organizational Controls',
                'control_no' => '5.400',
                'control_name' => 'Management responsibilities',
                'controls_description' => 'Management shall require all personnel to apply information security in accordance with the established information security policy, topic-specific policies and procedures of the organization.',
                'type_of_control' => 'Preventive',
                'control_confidentiality' => 'Yes',
                'preserve_integrity' => 'Yes',
                'ensure_availability' => 'Yes',
                'applicability' => '',
                'justification' => '',
                'implementation_status' => '',
                'compensatory_controls' => '',
                'policy' => 'Information Security Policy',
                'process' => '',
                'procedure' => '',
                'template' => '',
            ],
            // Control 5
            [
                'id' => 5,
                'control_category' => 'Organizational Controls',
                'control_no' => '5.500',
                'control_name' => 'Contact with authorities',
                'controls_description' => 'The organization shall establish and maintain contact with organization and relevant legal, regulatory and supervisory authorities.',
                'type_of_control' => 'Preventive, corrective',
                'control_confidentiality' => 'Yes',
                'preserve_integrity' => 'Yes',
                'ensure_availability' => 'Yes',
                'applicability' => '',
                'justification' => '',
                'implementation_status' => '',
                'compensatory_controls' => '',
                'policy' => 'Information Security Policy',
                'process' => '',
                'procedure' => '',
                'template' => '',
            ],
            // Continue with all remaining controls...
            // Control 93 (last one)
            [
                'id' => 93,
                'control_category' => 'Technological Controls',
                'control_no' => '8.340',
                'control_name' => 'Protection of information systems during audit testing',
                'controls_description' => 'Audit tests and other assurance activities involving assessment of operational systems shall be planned and agreed between the tester and appropriate management.',
                'type_of_control' => 'Preventive',
                'control_confidentiality' => 'Yes',
                'preserve_integrity' => 'Yes',
                'ensure_availability' => 'Yes',
                'applicability' => '',
                'justification' => '',
                'implementation_status' => '',
                'compensatory_controls' => '',
                'policy' => 'Software Development Policy',
                'process' => 'Protection of information systems process',
                'procedure' => 'Software Development procedure',
                'template' => '',
            ]
        ]);
    }
}
