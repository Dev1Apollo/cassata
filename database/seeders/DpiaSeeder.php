<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DpiaQuestion;
use DB;
class DpiaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('dpia_questions')->delete();
        $items = [
            [
                'step' => 1,
                'question' => 'Will the project/process or its output involve the processing of personal information?',
                'explanation'  => 'Personal information is information about people who can be identified from that information or in combination with other information. If YES please give details i.e. whose and what categories of personal data (PHI OR PII). Processing includes storing data as well as collecting, accessing, updating, sharing, destroying etc.',
            ],
            [
                'step' => 1,
                'question' => 'Will the project involve processing confidential information that is not personal data?',
                'explanation'  => 'Examples include, but are not confined to:
                    <ul>
                        <li>Unpublished research data that has been received or created under conditions of confidentiality or would if lost or disclosed significantly impact on the success of a research project</li>
                        <li>Information received in confidence e.g., legal advice from solicitors, trade secrets and other proprietary information received from contractors, suppliers, and partners e.g., under a non-disclosure agreement</li>
                        <li>Information that would substantially prejudice the organization or another party’s intellectual property rights, commercial interests, or competitive edge if it were disclosed</li>
                    </ul>',
            ],
            [
                'step' => 1,
                'question' => 'Will the project involve the use of an external contractor or supplier (i.e., not a member of the organization Group) to process personal data or other confidential information? This includes hosting or maintaining IT systems and applications.',
                'explanation'  => 'If YES and you have already identified a potential supplier or suppliers please give details and confirmation that the following safeguard is in place: The organisation processing the data has agreed to sign the organization data processor or data controller/data controller data sharing agreement or one that has been endorsed by the DPO/Compliance Manager as having equivalent assurance for the rights of data subjects.',
            ],[
                'step' => 1,
                'question' => 'Will the project involve transfers of personal data outside of the UAE, to organisations that are not members of the organization Group?',
                'explanation'  => 'If YES please indicate which country and seek advice from the DPO/Compliance Manager.',
            ],[
                'step' => 1,
                'question' => 'Will the project involve processing special categories of personal data?',
                'explanation'  => 'Special categories of data means personal data about one of the following: racial or ethnic origin; political opinions; religious or philosophical beliefs; trade union membership; physical or mental health; sex life or sexual orientation; proven or alleged offences.',
            ],[
                'step' => 1,
                'question' => 'Will the project involve processing other high risk personal data?',
                'explanation'  => 'High risk personal data includes the following:
                    <ul>
                        <li>Information that could be used to commit identity fraud such as payment card, personal bank account and other financial information and national identifiers, such as national insurance numbers and copies of passports and visas</li>
                        <li>Personal information relating to vulnerable adults and children</li>
                        <li>Detailed profiles of individuals; including information about work performance, salaries or personal life that would cause significant damage or distress to that person if disclosed</li>
                        <li>Spreadsheets with PHI obtained by health partners, information about individual cases of patient medical history</li>
                        <li>Sensitive employee-related negotiations which could adversely affect staff’s privacy</li>
                        <li>Security information that would compromise the safety of individuals if disclosed</li>
                        <li>Any other personal information that would cause damage or distress to individuals if disclosed without their consent</li>
                    </ul>',
            ],
            [
                'step' => 1,
                'question' => 'Will the project involve the collection of any new categories of personal information about individuals that we don’t already collect about them?',
                'explanation'  => 'If YES please give details such as any new type of data that is needed for the project or must be collected to meet the business case or working of the application as required by the organization or DOH. If not sure please give details of your query to DPO.',
            ],
            [
                'step' => 1,
                'question' => 'Will the project compel individuals to provide personal information about themselves (e.g., to receive a service or if participation is not voluntary)?',
                'explanation'  => 'If YES please give details. If not sure please give details of your query here.',
            ],
            [
                'step' => 1,
                'question' => 'Will information about individuals be disclosed to organisations or people who have not previously had routine access to the information?',
                'explanation'  => 'If YES please give details. If not sure please give details of your query here.',
            ],
            [
                'step' => 1,
                'question' => 'Are you using information about individuals for a purpose it is not currently used for, or in a way not currently used?',
                'explanation'  => 'If YES please give details. If not sure please give details of your query here.',
            ],
            [
                'step' => 1,
                'question' => 'Does the project involve you using technology which might be perceived as being privacy intrusive (e.g., the use of biometrics or facial recognition)?',
                'explanation'  => 'If YES please give details. If not sure please give details of your query here.',
            ],
            [
                'step' => 1,
                'question' => 'Will the project result in organization making decisions or taking action against individuals in ways which can have a significant impact on them (e.g., a decision on an employee that could affect the outcome of their job or analytics on patient data that could adversely impact their medical decisions)?',
                'explanation'  => 'If YES please give details. If not sure please give details of your query here.',
            ],
            [
                'step' => 2,
                'ref' => '',
                'requirement'  => 'Step 1: Describe the information flows',
                'dropdown_show' => 0
            ],
            [
                'step' => 2,
                'ref' => 'REQ 01',
                'requirement'  => 'A flow diagram must be included to explain the data flows. Is such diagram available?',
            ],
            [
                'step' => 2,
                'ref' => 'REQ 02',
                'requirement'  => 'Why will the information be collected/used?'
            ],
            [
                'step' => 2,
                'ref' => 'REQ 03',
                'requirement'  => 'What information will be processed?'
            ],
            [
                'step' => 2,
                'ref' => 'REQ 04',
                'requirement'  => 'What number of individuals will have their data processed (approximately)?'
            ],
            [
                'step' => 2,
                'ref' => 'REQ 05',
                'requirement'  => 'How will the information be obtained (e.g. provided by individual, collected on behalf of the ADHDS Group)?'
            ],
            [
                'step' => 2,
                'ref' => 'REQ 06',
                'requirement'  => 'If the data is to be processed by a contractor, partner or other third party on behalf of the ADHDS please provide copies of the following:',
                'dropdown_show' => 0
            ],
            [
                'step' => 2,
                'ref' => 'REQ 06/A',
                'requirement'  => 'Signed data processor/data sharing agreement or NDA or one conforming to equivalent DOH standards;'
            ],[
                'step' => 2,
                'ref' => 'REQ 06/B',
                'requirement'  => 'Details of relevant security certifications held by the contractor (e.g. PCI-DSS, ISO 27001 or ISO 27701 as/if applicable);'
            ],[
                'step' => 2,
                'ref' => 'REQ 06/C',
                'requirement'  => 'Contractor’s information security and privacy policies'
            ],[
                'step' => 2,
                'ref' => 'REQ 07',
                'requirement'  => 'Describe how the information will be collected (e.g. electronically, on paper or both)?'
            ],[
                'step' => 2,
                'ref' => 'REQ 08',
                'requirement'  => 'Describe the security controls to be applied to the process of collection (e.g. secure document upload, secure portal).'
            ],[
                'step' => 2,
                'ref' => 'REQ 09',
                'requirement'  => 'How will information be secured in transit?'
            ],[
                'step' => 2,
                'ref' => 'REQ 10',
                'requirement'  => 'How will the information be stored (e.g. IT system used, database, filing cabinet)?'
            ],[
                'step' => 2,
                'ref' => 'REQ 11',
                'requirement'  => 'How will the information be destroyed (e.g. secure erasure, cross cut shredder, confidential waste disposal)?'
            ],[
                'step' => 2,
                'ref' => 'REQ 12',
                'requirement'  => 'Who will need to have access to the information (e.g. list individuals and staff groups)? In the answer include a description of the security controls to be applied to control access on a business need to see basis.'
            ],[
                'step' => 2,
                'ref' => 'REQ 13',
                'requirement'  => 'With whom will the data be shared (e.g. individuals, third parties)? In the answer include a description of the security controls to be applied to control access on a business need to see basis.'
            ],[
                'step' => 2,
                'ref' => 'REQ 14',
                'requirement'  => 'Step 2: Describe Stakeholders and Consultations',
                'dropdown_show' => 0
            ],[
                'step' => 2,
                'ref' => 'REQ 14',
                'requirement'  => 'List the details of the stakeholders involved during this DPIA process and their roles. Example, process owner, concerned IT contact, developers details if applicable, data owners and custodians.'
            ],[
                'step' => 2,
                'ref' => 'REQ 15',
                'requirement'  => 'Principle 1: Personal data shall be processed lawfully, fairly and in a way that is transparent to the data subject (“maintaining the lawfulness, fairness and transparency” (HAVE WE VALIDATED)',
                'heading' => 'Step 3: Assessing the Risks in Association with the Data Protection Principles'
            ],
            [
                'step' => 2,
                'ref' => 'REQ 15/A',
                'requirement'  => 'Will you tell individuals about the purpose of the project, the use of their personal data and who to contact if they want to find out more?'
            ],
            [
                'step' => 2,
                'ref' => 'REQ 15/B',
                'requirement'  => 'Does our existing privacy notice cover the scope of this data processing?'
            ],
            [
                'step' => 2,
                'ref' => 'REQ 15/C',
                'requirement'  => 'Are we relying on consent which has previously been given?'
            ],
            [
                'step' => 2,
                'ref' => 'REQ 16',
                'requirement'  => 'Principle 2: Personal data shall be collected for specified, explicit and legitimate purposes and not further processed in a manner that is incompatible with those purposes; (purpose limitation)',
                'dropdown_show' => 0
            ],
            [
                'step' => 2,
                'ref' => 'REQ 16/A',
                'requirement'  => 'Have we identified all the purposes for the data processing?'
            ],
            [
                'step' => 2,
                'ref' => 'REQ 16/B',
                'requirement'  => 'Have we identified potential new purposes as the scope of the project expands?'
            ],
            [
                'step' => 2,
                'ref' => 'REQ 16/C',
                'requirement'  => 'Do the privacy notices need to be reviewed periodically during the course of the project to reflect these changes?'
            ],
            [
                'step' => 2,
                'ref' => 'REQ 17',
                'requirement'  => 'Principle 3: Personal data shall be adequate, relevant and limited to what is necessary in relation to the purposes for which they are processed (data minimisation)',
                'dropdown_show' =>0
            ],
            [
                'step' => 2,
                'ref' => 'REQ 17/A',
                'requirement'  => 'Is the quality of the information good enough for the intended purposes?'
            ],
            [
                'step' => 2,
                'ref' => 'REQ 17/B',
                'requirement'  => 'Is all of the information necessary for the purpose?'
            ],
            [
                'step' => 2,
                'ref' => 'REQ 17/C',
                'requirement'  => 'How will you prevent function creep (i.e. the gradual widening of the use of a technology or system beyond the purpose for which it was originally intended)?'
            ],
            [
                'step' => 2,
                'ref' => 'REQ 18',
                'requirement'  => 'Principle 4: Personal data shall be accurate and, where necessary, kept up to date; every reasonable step must be taken to ensure that personal data that are inaccurate, having regard to the purposes for which they are processed, are erased or rectified without delay (accuracy)',
                'dropdown_show' =>0
            ],
            [
                'step' => 2,
                'ref' => 'REQ 18/A',
                'requirement'  => 'Can we trace all the steps and its evidence on changes done on the original data from the day of collection to deletion? (process allows you to amend data when necessary and retain any audit trail of changes)'
            ],
            [
                'step' => 2,
                'ref' => 'REQ 18/B',
                'requirement'  => 'Will you make it easy for individuals to update their data securely?'
            ],[
                'step' => 2,
                'ref' => 'REQ 19',
                'requirement'  => 'Principle 5: Personal data shall be kept in a form which permits identification of data subjects for no longer than is necessary for the purposes for which the personal data are processed; (storage limitation)',
                'dropdown_show' =>0
            ],[
                'step' => 2,
                'ref' => 'REQ 19/A',
                'requirement'  => 'Are the data retention requirements defined for the project/activity?'
            ],[
                'step' => 2,
                'ref' => 'REQ 19/B',
                'requirement'  => 'Can PII/PHI be anonymised or masked or encrypted if required during storage?'
            ],[
                'step' => 2,
                'ref' => 'REQ 20',
                'requirement'  => 'Principle 6: Personal data shall be processed in a manner that ensures appropriate security of the personal data, including protection against unauthorised or unlawful processing and against accidental loss, destruction or damage, using appropriate technical or organisational measures (integrity and confidentiality)',
                'dropdown_show' =>0
            ],[
                'step' => 2,
                'ref' => 'REQ 20/A',
                'requirement'  => 'Does the project/activity have implemented access controls to limit unauthorised access?'
            ],[
                'step' => 2,
                'ref' => 'REQ 20/B',
                'requirement'  => 'Is there a way to detect any data breach or related security incidents?'
            ],[
                'step' => 2,
                'ref' => 'REQ 20/C',
                'requirement'  => 'Have we considered backup process for data and is the storage location defined?'
            ]
        ];
        foreach($items as $item){
            $question = new DpiaQuestion;
            $question->step = $item['step'];
            if(isset($item['question'])){
                $question->question = $item['question'];
            }
            if(isset($item['explanation'])){
                $question->explanation = $item['explanation'];
            }
            if(isset($item['ref'])){
                $question->ref = $item['ref'];
            }
            if(isset($item['requirement'])){
                $question->requirement = $item['requirement'];
            }
            if(isset($item['dropdown_show'])){
                $question->dropdown_show = $item['dropdown_show'];
            }
            $question->save();
        }
    }
}
