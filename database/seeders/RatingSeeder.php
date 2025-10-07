<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RatingDetail;

class RatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $ratings  = [
            'risk_rating' => [
                'display_name' => 'Risk Rating',
                'sort' => 5,
                'values' => [
                    [
                        'value' => '21 to 25',
                        'display_value' => 'Critical',
                        'color_code' => '#640000'
                    ],
                    [
                        'value' => '16 to 20',
                        'display_value' => 'High',
                        'color_code' => '#FF0000'
                    ],
                    [
                        'value' => '6 to 15',
                        'display_value' => 'Moderate',
                        'color_code' => '#FFC000'
                    ],
                    [
                        'value' => '1 to 5',
                        'display_value' => 'Low',
                        'color_code' => '#008000'
                    ]
                ]
            ],
            'impact_rating' => [
                'display_name' => 'Impact Rating',
                'sort' => 1,
                'values' => [
                    [
                        'value' => 5,
                        'display_value' => 'Critical',
                        'color_code' => '#FF0000',
                        'description' => 'Severe / highest impact if the confidentiality/ integrity/ availability of the asset is compromised. It would most probably result in very high business / financial loss, which may be disastrous'
                    ],
                    [
                        'value' => 4,
                        'display_value' => 'Major',
                        'color_code' => '#ED7D31',
                        'description' => 'Significant impact if the confidentiality/ integrity/ availability of the asset is compromised. It would probably result in significant business / financial loss'
                    ],
                    [
                        'value' => 3,
                        'display_value' => 'Moderate',
                        'color_code' => '#FFC000',
                        'description' => 'Considerable impact if the confidentiality/ integrity/ availability of the asset is compromised. It may result in considerable level of business / financial loss, if disclosed to unauthorized users'
                    ],
                    [
                        'value' => 2,
                        'display_value' => 'Minor',
                        'color_code' => '#A9D0BE',
                        'description' => 'Limited impact if the confidentiality/ integrity/ availability of the asset is compromised.'
                    ],
                    [
                        'value' => 1,
                        'display_value' => 'Low',
                        'color_code' => '#008000',
                        'description' => 'Insignificant impact if the confidentiality/ integrity/ availability of the asset is compromised.'
                    ]
                ]
            ],
            'likelihood_rating' => [
                'display_name' => 'Likelihood Rating',
                'sort' => 3,
                'values' => [
                    [
                        'value' => 5,
                        'display_value' => 'Almost Certain',
                        'color_code' => '#FF0000',
                        'description' => 'Exploitation requires very minimal resources where there is maximum opportunity and hence the risk is almost certain to occur. The event is expected to occur more than once per year'
                    ],
                    [
                        'value' => 4,
                        'display_value' => 'High',
                        'color_code' => '#ED7D31',
                        'description' => 'Exploitation required minimal resources where there is maximum opportunity and hence the risk is likely to occur. The event is expected to occur once in a 2 year range'
                    ],
                    [
                        'value' => 3,
                        'display_value' => 'Medium',
                        'color_code' => '#FFC000',
                        'description' => 'Exploitation required minimal resources where there is little opportunity and hence there is a possible chance that the risk will occur. The event is expected to occur once in 2-5 year range'
                    ],
                    [
                        'value' => 2,
                        'display_value' => 'Low',
                        'color_code' => '#A9D0BE',
                        'description' => 'Exploitation requires a high degree of resources where there is minimal opportunity and hence is unlikely to occur. The event is expected to occur once in 5-10 year range'
                    ],
                    [
                        'value' => 1,
                        'display_value' => 'Almost Impossible',
                        'color_code' => '#008000',
                        'description' => 'Exploitation requires a very high degree of resources where there is minimal opportunity and hence extremely unlikely to occur. The event is expected to occur once in 10-15 year range'
                    ]
                ]
            ],
            'threat_rating' => [
                'display_name' => 'Threat Rating',
                'sort' => 2,
                'values' => [
                    [
                        'value' => 5,
                        'display_value' => '5',
                        'color_code' => '#FF0000',
                        'description' => 'Successful exploitation by a threat actor could result to disruption of a business operation for prolonged periods of time which may lead to reputation loss'
                    ],
                    [
                        'value' => 4,
                        'display_value' => '4',
                        'color_code' => '#ED7D31',
                        'description' => 'Successful exploitation by a threat actor could result to disruption of a business operation for prolonged periods of time'
                    ],
                    [
                        'value' => 3,
                        'display_value' => '3',
                        'color_code' => '#FFC000',
                        'description' => 'Successful exploitation by a threat actor could disrupt normal business operations for a short period of time'
                    ],
                    [
                        'value' => 2,
                        'display_value' => '2',
                        'color_code' => '#A9D0BE',
                        'description' => 'Successful exploitation by a threat actor would result to productivity degradation or inconvenience to a business'
                    ],
                    [
                        'value' => 1,
                        'display_value' => '1',
                        'color_code' => '#008000',
                        'description' => 'Successful exploitation by a threat actor will not impact the business'
                    ]
                ]
            ],
            'vulnerability_rating' => [
                'name' => 'vulnerability_rating',
                'display_name' => 'Vulnerability Rating',
                'sort' => 4,
                'values' => [
                    [
                        'value' => 5,
                        'display_value' => '5',
                        'color_code' => '#FF0000',
                        'description' => '1. No documentation
                            2. No standard practices followed
                            3. No awareness among users / actioners'
                    ],
                    [
                        'value' => 4,
                        'display_value' => '4',
                        'color_code' => '#ED7D31',
                        'description' => '1. Standard practice is being followed; however, it is neither documented nor approved.
                            2. No record maintenance
                            3. No review and audit'
                    ],
                    [
                        'value' => 3,
                        'display_value' => '3',
                        'color_code' => '#FFC000',
                        'description' => '1. Process is defined and documented
                            2. No proper communication
                            3. No regular and updated record maintenance
                            4. No review and audit'
                    ],
                    [
                        'value' => 2,
                        'display_value' => '2',
                        'color_code' => '#A9D0BE',
                        'description' => '1. Process is defined (Formal) and documented, communicated and records are being maintained properly
                            2. No review and audit
                            3. No improvement shown during the last period'
                    ],
                    [
                        'value' => 1,
                        'display_value' => '1',
                        'color_code' => '#008000',
                        'description' => '1. Process is defined (Formal) and documented, Communicated and Records are being maintained properly, Reviewed and audited,
                            2. Initiated the process to improve upon the same'
                    ]
                ]
            ]
        ];

        foreach ($ratings as $key => $rating) {
            foreach ($rating['values'] as $ratingVal) {
                $rating_detail = new RatingDetail;
                $rating_detail->nice_name = $rating['display_name'];
                $rating_detail->key = $key;
                $rating_detail->value = $ratingVal['value'];
                $rating_detail->display_value = $ratingVal['display_value'];
                $rating_detail->color_code = $ratingVal['color_code'];
                $rating_detail->sort = $rating['sort'];
                if (isset($ratingVal['description'])) {
                    $rating_detail->description = $ratingVal['description'];
                }
                $rating_detail->save();
            }
        }
    }
}
