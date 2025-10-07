@extends('user.layouts.layout')
@section('content')
<div class="page-header d-print-none">
	<div class="container-fluid">
		@include('user.partials.flash')
		<div class="row g-2 align-items-center">
			<div class="col">
				<h2 class="page-title">
				Design By Privacy
				</h2>
			</div>
		</div>
	</div>
</div>
<div class="container mt-4">
    <form id="SoaForm" action="javascript:;">
        @csrf
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>	
                    <th style="background-color: rgb(183, 132, 167); color: white; width: 37px;">PRINCIPLE</th>
                    <th style="background-color: rgb(183, 132, 167); color: white; width: 37px;">ASSESSMENT CRITERIA</th>
                    <th style="background-color: rgb(183, 132, 167); color: white; width: 37px;">ILLUSTRATIVE CONTROL ACTIVITIES</th>
                    <th style="background-color: rgb(183, 132, 167); color: white; width: 37px;">PROCESS OWNER</th>
                    <th style="background-color: rgb(183, 132, 167); color: white; width: 37px;">PRIVACY TEAM VALIDATED</th>
                    <th style="background-color: rgb(183, 132, 167); color: white; width: 37px;">NOTES</th>
                    <th style="background-color: rgb(183, 132, 167); color: white; width: 37px;">OVERALL PRINCIPLE PASS/FAIL STATUS</th>
                </tr>
            </thead>
            <tbody>
                {{-- start row  --}}
                <tr>
                    <td>
                        <strong>Principle 1:</strong>  Proactive not Reactive; Preventative not Remedial
                        <br>
                        <strong>Operational Guidance:</strong> 
                        <br>
                        Anticipate and prevent privacy-invasive events before they happen. 
                        Don’t wait for privacy risks to materialize – The goal is to prevent the breaches from occurring, identify the risks, then take steps to avoid them. 
                    </td>
                    <td>
                        <strong>1.1:</strong>Privacy Risk Management  Plan
                        <br>
                        A risk assessment strategy and process is used to establish a risk baseline and to, at least annually, identify new or changed risks to personal information. develop and update responses to such risks.
                    </td>
                    <td>
                        <strong>1.1.1:</strong> Privacy Risk Assessment Process
                        <br>
                        A process is in place to periodically assess the organization’s privacy practices, identify the risks to the organization’s personal information and implement mitigating controls. 

                        Such risks may be external (such as loss of information by vendors or failure to comply with regulatory requirements) or internal (such as emailing unprotected sensitive information). When new or changed risks are identified, the privacy risk assessment and the response strategies are updated. The process tracks the implementation of mitigating and corrective actions and reevaluates practices and risks in a closed loop fashion.
                    </td>
                    <td>
                        <select class="form-control" name="process_owner">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="privacy_team_validated">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <textarea class="form-control" name="notes"  rows="3" style="height: 90px; width: 100px;" placeholder="Enter notes here..."></textarea>
                    </td>
                    <td>
                        <select class="form-control" name="overall_principle_status">
                            <option value="">Please choose</option>
                            <option value="Pass">Pass</option>
                            <option value="Fail">Fail</option>
                        </select>
                    </td>
                </tr>
                {{-- end row  --}}
                {{-- start row  --}}
                <tr>
                    <td>
                        <strong>Principle 1:</strong> Proactive not Reactive; Preventative not Remedial
                        <br>
                        <strong>Operational Guidance:</strong> 
                        <br>
                        Anticipate and prevent privacy-invasive events before they happen. 
                        Don’t wait for privacy risks to materialize – The goal is to prevent the breaches from occurring, identify the risks, then take steps to avoid them.  
                    </td>
                    <td>
                        <strong>1.1:</strong>Privacy Risk Management  Plan
                        <br>
                        A risk assessment strategy and process is used to establish a risk baseline and to, at least annually, identify new or changed risks to personal information. develop and update responses to such risks.
                    </td>
                    <td>
                        <strong>1.1.2:</strong>Integration with Privacy Breach Management, Complaint Resolution and Monitoring
                        <br>
                        The process considers factors, such as experience with privacy incident management, the complaint and dispute resolution process, and monitoring activities.
                    </td>
                    <td>
                        <select class="form-control" name="process_owner">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="privacy_team_validated">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                    </td>
                    <td>
                        <select class="form-control" name="overall_principle_status">
                            <option value="">Please choose</option>
                            <option value="Pass">Pass</option>
                            <option value="Fail">Fail</option>
                        </select>
                    </td>
                </tr>
                {{-- end row  --}}
                {{-- 1 row completed  --}}



                {{-- 2nd row start  --}}

                  <tr>
                    <td>
                        <strong>Principle 2:</strong>  Privacy as the Default Setting
                        <br>
                        <strong>Operational Guidance:</strong> 
                        <br>
                        Seek to provide privacy assurance – delivering the maximum degree of privacy by ensuring that personal data are automatically protected in any given IT system or business practice. No action should be required on the part of the individual user to protect their privacy – it should be built into the system, automatically – by default.
                    </td>
                    <td>
                        <strong>2.1:</strong>Privacy Settings by Default
                        <br>
                        Privacy controls should default to the protected state rather than having to be activated or selected (i.e. controls are built in and automatically switched on).
                    </td>
                    <td>
                        <strong>2.1.2:</strong> Configuration Defaulted to the Privacy Protected State
                        <br>
                        The solution is configured such that the default settings protect user privacy (e.g. for a user facing application, prior to the collection of personal information, a user is provided notice/purpose of collection and prompted to consent to this collection utilizing an unchecked box, therefore requiring the user’s express, opt-in consent for the collection of his/her personal information).
                        Use of anonymous identifiers or de-identification techniques (e.g. masking).
                    </td>
                    <td>
                        <select class="form-control" name="process_owner">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="privacy_team_validated">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                    </td>
                    <td>
                        <select class="form-control" name="overall_principle_status">
                            <option value="">Please choose</option>
                            <option value="Pass">Pass</option>
                            <option value="Fail">Fail</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>
                        <strong>Principle 2:</strong> Privacy as the Default Setting
                        <br>
                        <strong>Operational Guidance:</strong> 
                        <br>
                        Seek to provide privacy assurance – delivering the maximum degree of privacy by ensuring that personal data are automatically protected in any given IT system or business practice. No action should be required on the part of the individual user to protect their privacy – it should be built into the system, automatically – by default.  
                    </td>
                    <td>
                        <strong>2.2:</strong>Data Minimization:  
                        <br>
                        Collection Limited to Identified Purpose
                    </td>
                    <td>
                        <strong>2.2.1:</strong>Systems and Procedures to Limit Collection
                        <br>
                        System and procedural controls and procedures are in place to specify the personal information essential for the purposes identified in the notice.

                        Example CCTV:  concerns that physical features of an individual can be viewed can be addressed through privacy filters that transform raw image into an outline in which only potential threats are highlighted.
                    </td>
                    <td>
                        <select class="form-control" name="process_owner">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="privacy_team_validated">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                    </td>
                    <td>
                        <select class="form-control" name="overall_principle_status">
                            <option value="">Please choose</option>
                            <option value="Pass">Pass</option>
                            <option value="Fail">Fail</option>
                        </select>
                    </td>
                </tr>
                {{-- 2rd row done  --}}

                {{-- 3rd row start --}}

                <tr>
                    <td>
                        <strong>Principle 3: </strong>  Privacy Embedded into Design
                        <br>
                        <strong>Operational Guidance:</strong> 
                        <br>
                        Embed privacy requirements into the design and architecture of IT systems and business practices. Do not bolt them on as add-ons, after the fact. Privacy should be an essential component of the core functionality being delivered.
                    </td>
                    <td>
                        <strong>3.1: </strong>Consideration of Privacy in Design Documentation
                        <br>
                        Privacy is considered during the technical/solution design.
                    </td>
                    <td>
                        <strong>3.1.1: </strong> Technical and Solution Design Documents
                        <br>
                        Technical design documents, architectural documents, or solution design documents show that privacy was a requirement at the design stage.
                    </td>
                    <td>
                        <select class="form-control" name="process_owner">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="privacy_team_validated">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                    </td>
                    <td>
                        <select class="form-control" name="overall_principle_status">
                            <option value="">Please choose</option>
                            <option value="Pass">Pass</option>
                            <option value="Fail">Fail</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>
                        <strong>Principle 3:</strong> Privacy Embedded into Design
                        <br>
                        <strong>Operational Guidance:</strong> 
                        <br>
                        Embed privacy requirements into the design and architecture of IT systems and business practices. Do not bolt them on as add-ons, after the fact. Privacy should be an essential component of the core functionality being delivered.
                    </td>
                    <td>
                        <strong>3.1:</strong>Consideration of Privacy in Design Documentation:  
                        <br>
                        Privacy is considered during the technical/solution design.
                    </td>
                    <td>
                        <strong>3.1.3:</strong>Scalability Requirements
                        <br>
                        Scalability requirements were considered to ensure privacy is maintained within the foreseeable volume of records held or processed.
                    </td>
                    <td>
                        <select class="form-control" name="process_owner">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="privacy_team_validated">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                    </td>
                    <td>
                        <select class="form-control" name="overall_principle_status">
                            <option value="">Please choose</option>
                            <option value="Pass">Pass</option>
                            <option value="Fail">Fail</option>
                        </select>
                    </td>
                </tr>
                {{-- 3rd row done  --}}

                {{-- 4th row start --}}
                <tr>
                    <td>
                        <strong>Principle 4: </strong>  Full Functionality  – Positive-Sum not Zero-Sum
                        <br>
                        <strong>Operational Guidance:</strong> 
                        <br>
                        Accommodate legitimate interests and objectives in a positive-sum, doubly-enabling (win/win) manner, not through a zero-sum (win/lose) approach, where unnecessary tradeoffs are made. Avoid the pretense of false dichotomies, such as privacy vs. security – substitute “and.” Demonstrate that it is indeed possible and preferable to have both functionalities.
                    </td>
                    <td>
                        <strong>4.1: </strong>Positive Sum
                        <br>
                        The organization can articulate and 
                        demonstrate the “positive sum” (e.g. no trade offs; win/win) characteristics of the solution, product or service.
                    </td>
                    <td>
                        <strong>4.1.3: </strong> Multi-Functional Solution
                        <br>
                        The organization can attest to the “positive sum” characteristics of the solution, product, or service, and in its development, identified that the broad spectrum of requirements have been met in favour of achieving multi-functional solutions. Avoid profiling and discrimination on the basis of images and templates, and creating large, centralized databases of biometric data through strong authentication and policy controls.
                    </td>
                    <td>
                        <select class="form-control" name="process_owner">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="privacy_team_validated">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                    </td>
                    <td>
                        <select class="form-control" name="overall_principle_status">
                            <option value="">Please choose</option>
                            <option value="Pass">Pass</option>
                            <option value="Fail">Fail</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>
                        <strong>Principle 4:</strong>  Full Functionality Positive-Sum not Zero-Sum
                        <br>
                        <strong>Operational Guidance:</strong> 
                        <br>
                        Accommodate legitimate interests and objectives in a positive-sum, doubly-enabling (win/win) manner, not through a zero-sum (win/lose) approach, where unnecessary tradeoffs are made. Avoid the pretense of false dichotomies, such as privacy vs. security – substitute “and.” Demonstrate that it is indeed possible and preferable to have both functionalities.
                    </td>
                    <td>
                        <strong>4.1 :</strong>Positive Sum 
                        <br>
                        The organization can articulate and 
                        demonstrate the “positive sum” (e.g. no trade offs; win/win) characteristics of the solution, product or service.
                    </td>
                    <td>
                        <strong>4.1.4:</strong>Limit Unnecessary Trade-Offs
                        <br>
                        The organization can attest to the “positive sum” characteristics of the solution, product, or service, and in its development, attests that all requirements have been satisfied to the greatest extent required by the organization and that unnecessary trade-offs between requirements were not made. For example, privacy was built into the architecture design with no sacrifice to usability, functionality, or security.
                    </td>
                    <td>
                        <select class="form-control" name="process_owner">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="privacy_team_validated">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                    </td>
                    <td>
                        <select class="form-control" name="overall_principle_status">
                            <option value="">Please choose</option>
                            <option value="Pass">Pass</option>
                            <option value="Fail">Fail</option>
                        </select>
                    </td>
                </tr>
                {{-- 4th row end  --}}

                {{-- 5th row start --}}
                <tr>
                    <td>
                        <strong>Principle 5:</strong> End-to-End Security – Full Lifecycle Protection
                        <br>
                        <strong>Operational Guidance:</strong>
                        <br>
                        Strong security is the key to privacy. Ensure cradle-to-grave, full lifecycle management of information, end-to-end, such that at the conclusion of the process, all the data are securely destroyed, in a timely fashion.
                    </td>
                    <td>
                        <strong>5.2:</strong> Safeguarding of Personal Information
                        <br>
                        Personal information is protected, from start to finish, using administrative, technical, and physical safeguards to prevent loss, misuse, unauthorized access, disclosure, alteration, and destruction.
                    </td>
                    <td>
                        <strong>5.2.1:</strong> Security Program
                        <br>
                        A security program has been developed, documented, approved, and implemented that includes administrative, technical, and physical safeguards. The organization’s security program and privacy program are reviewed together to avoid duplications or contradictions and identify key areas that require collaboration between the two programs (e.g., incident/breach management process).
                    </td>
                    <td>
                        <select class="form-control" name="process_owner">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="privacy_team_validated">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                    </td>
                    <td>
                        <select class="form-control" name="overall_principle_status">
                            <option value="">Please choose</option>
                            <option value="Pass">Pass</option>
                            <option value="Fail">Fail</option>
                        </select>
                    </td>
                </tr>
                   
                {{-- 5th session start  --}}
                        <!-- New Row 2 -->
                        <tr>
                            <td>
                                <strong>Principle 5:</strong> End-to-End Security – Full Lifecycle Protection
                                <br>
                                <strong>Operational Guidance:</strong> 
                                <br>
                                Strong security is the key to privacy. Ensure cradle-to-grave, full lifecycle management of information, end-to-end, such that at the conclusion of the process, all the data are securely destroyed, in a timely fashion.
                            </td>
                            <td>
                                <strong>5.2:</strong>5.3 Logical Access to Personal Information
                                <br>
                                Logical access to personal information is restricted by procedures that address the following matters: 
                
                                a. Authorizing and registering internal personnel and individuals. 
                
                                b. Identifying and authenticating internal personnel and individuals. 
                
                                c. Granting privileges and permissions for access to IT infrastructure components and personal information.
                            </td>
                            <td>
                                <strong>5.3.1:</strong> Need to Know” and “Least Privileges
                                <br>
                                Systems and procedures are in place to establish the level and nature of access that will be provided to users based on the sensitivity of the data and the user’s legitimate business need to access the personal information.database encryption and storage
                            </td>
                            <td>
                                <select class="form-control" name="process_owner">
                                    <option value="">Please choose</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </td>
                            <td>
                                <select class="form-control" name="privacy_team_validated">
                                    <option value="">Please choose</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </td>
                            <td>
                                <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                            </td>
                            <td>
                                <select class="form-control" name="overall_principle_status">
                                    <option value="">Please choose</option>
                                    <option value="Pass">Pass</option>
                                    <option value="Fail">Fail</option>
                                </select>
                            </td>
                        </tr>
                        {{-- row and  --}}
                
                        <!-- New Row 2 -->
                        <tr>
                            <td>
                                <strong>Principle 5:</strong> End-to-End Security – Full Lifecycle Protection
                                <br>
                                <strong>Operational Guidance:</strong> 
                                <br>
                                Strong security is the key to privacy. Ensure cradle-to-grave, full lifecycle management of information, end-to-end, such that at the conclusion of the process, all the data are securely destroyed, in a timely fashion.
                            </td>
                            <td>
                                <strong>5.3:</strong>  Logical Access to Personal Information
                                <br>
                                Logical access to personal information is restricted by procedures that address the following matters: 
                
                                a. Authorizing and registering internal personnel and individuals. 
                
                                b. Identifying and authenticating internal personnel and individuals. 
                
                                c. Granting privileges and permissions for access to IT infrastructure components and personal information.
                            </td>
                            <td>
                                <strong>5.3.2:</strong> User Authentication
                                <br>
                                Systems and procedures are in place to authenticate users, for example, by user name and password, certificate, external token, or biometrics before access is granted to systems handling personal information. 
                            </td>
                            <td>
                                <select class="form-control" name="process_owner">
                                    <option value="">Please choose</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </td>
                            <td>
                                <select class="form-control" name="privacy_team_validated">
                                    <option value="">Please choose</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </td>
                            <td>
                                <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                            </td>
                            <td>
                                <select class="form-control" name="overall_principle_status">
                                    <option value="">Please choose</option>
                                    <option value="Pass">Pass</option>
                                    <option value="Fail">Fail</option>
                                </select>
                            </td>
                        </tr>
                                {{-- row end  --}}
                        
                                <!-- New Row 2 -->
                                <tr>
                                    <td>
                                        <strong>Principle 5:</strong> End-to-End Security – Full Lifecycle Protection
                                        <br>
                                        <strong>Operational Guidance:</strong> 
                                        <br>
                                        Strong security is the key to privacy. Ensure cradle-to-grave, full lifecycle management of information, end-to-end, such that at the conclusion of the process, all the data are securely destroyed, in a timely fashion.
                                    </td>
                                    <td>
                                        <strong>5.3:</strong>  Logical Access to Personal Information
                                        <br>
                                        Logical access to personal information is restricted by procedures that address the following matters: 
                        
                                        a. Authorizing and registering internal personnel and individuals. 
                                        
                                        b. Identifying and authenticating internal personnel and individuals. 
                                        
                                        c. Granting privileges and permissions for access to IT infrastructure components and personal information.
                                    </td>
                                    <td>
                                        <strong>5.3.5:</strong> User Authorization Process
                                        <br>
                                        User authorization processes consider the following: (i) How the data is accessed (internal or external network), as well as the media and technology platform of storage; (ii) Access to paper and backup media containing personal information; and (iii) Denial of access to joint accounts without other methods to authenticate the actual individuals. Note: Some jurisdictions require stored data (at rest) to be encrypted or obfuscated 
                                    </td>
                                    <td>
                                        <select class="form-control" name="process_owner">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control" name="privacy_team_validated">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                                    </td>
                                    <td>
                                        <select class="form-control" name="overall_principle_status">
                                            <option value="">Please choose</option>
                                            <option value="Pass">Pass</option>
                                            <option value="Fail">Fail</option>
                                        </select>
                                    </td>
                                </tr>
                                {{-- row end  --}}
                        
                                <!-- New Row 2 -->
                                <tr>
                                    <td>
                                        <strong>Principle 5:</strong> End-to-End Security – Full Lifecycle Protection
                                        <br>
                                        <strong>Operational Guidance:</strong> 
                                        <br>
                                        Strong security is the key to privacy. Ensure cradle-to-grave, full lifecycle management of information, end-to-end, such that at the conclusion of the process, all the data are securely destroyed, in a timely fashion.
                                    </td>
                                    <td>
                                        <strong>5.3:</strong>  Logical Access to Personal Information
                                        <br>
                                        Logical access to personal information is restricted by procedures that address the following matters: 
                        
                                        a. Authorizing and registering internal personnel and individuals. 
                                        
                                        b. Identifying and authenticating internal personnel and individuals. 
                                        
                                        c. Granting privileges and permissions for access to IT infrastructure components and personal information.
                                    </td>
                                    <td>
                                        <strong>5.3.6:</strong> User Access Logs
                                        <br>
                                        User access (e.g. view, modify, delete access) is logged and monitored on a regular basis, and unauthorized access or suspicious user activity is flagged accordingly.
                                    </td>
                                    <td>
                                        <select class="form-control" name="process_owner">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control" name="privacy_team_validated">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                                    </td>
                                    <td>
                                        <select class="form-control" name="overall_principle_status">
                                            <option value="">Please choose</option>
                                            <option value="Pass">Pass</option>
                                            <option value="Fail">Fail</option>
                                        </select>
                                    </td>
                                </tr>
                                {{-- row end  --}}
                        
                                <!-- New Row 2 -->
                                <tr>
                                    <td>
                                        <strong>Principle 5:</strong> End-to-End Security – Full Lifecycle Protection
                                        <br>
                                        <strong>Operational Guidance:</strong> 
                                        <br>
                                        Strong security is the key to privacy. Ensure cradle-to-grave, full lifecycle management of information, end-to-end, such that at the conclusion of the process, all the data are securely destroyed, in a timely fashion.
                                    </td>
                                    <td>
                                        <strong>5.4:</strong> Physical Access Controls
                                        <br>
                                        Physical access is restricted to personal information in any form (including the components of the entity’s system(s) that contain or protect personal information).
                                    </td>
                                    <td>
                                        <strong>5.4.1:</strong> Physical Access to Personal Information
                                        <br>
                                        Systems and procedures are in place to manage logical and physical access to personal information, including hard copy, archival, and backup copies. 
                                    </td>
                                    <td>
                                        <select class="form-control" name="process_owner">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control" name="privacy_team_validated">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                                    </td>
                                    <td>
                                        <select class="form-control" name="overall_principle_status">
                                            <option value="">Please choose</option>
                                            <option value="Pass">Pass</option>
                                            <option value="Fail">Fail</option>
                                        </select>
                                    </td>
                                </tr>
                                {{-- row end --}}
                        
                        
                                <!-- New Row 2 -->
                                <tr>
                                    <td>
                                        <strong>Principle 5:</strong> End-to-End Security – Full Lifecycle Protection
                                        <br>
                                        <strong>Operational Guidance:</strong> 
                                        <br>
                                        Strong security is the key to privacy. Ensure cradle-to-grave, full lifecycle management of information, end-to-end, such that at the conclusion of the process, all the data are securely destroyed, in a timely fashion.
                                    </td>
                                    <td>
                                        <strong>5.4:</strong> Physical Access Controls
                                        <br>
                                        Physical access is restricted to personal information in any form (including the components of the entity’s system(s) that contain or protect personal information).
                                    </td>
                                    <td>
                                        <strong>5.4.2:</strong>Monitoring
                                        <br>
                                        Systems and procedures are in place to log and monitor access to personal information. 
                                    <td>
                                        <select class="form-control" name="process_owner">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control" name="privacy_team_validated">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                                    </td>
                                    <td>
                                        <select class="form-control" name="overall_principle_status">
                                            <option value="">Please choose</option>
                                            <option value="Pass">Pass</option>
                                            <option value="Fail">Fail</option>
                                        </select>
                                    </td>
                                </tr>
                                {{-- row end  --}}
                                        
                        
                                <!-- New Row 2 -->
                                <tr>
                                    <td>
                                        <strong>Principle 5:</strong> End-to-End Security – Full Lifecycle Protection
                                        <br>
                                        <strong>Operational Guidance:</strong> 
                                        <br>
                                        Strong security is the key to privacy. Ensure cradle-to-grave, full lifecycle management of information, end-to-end, such that at the conclusion of the process, all the data are securely destroyed, in a timely fashion.
                                    </td>
                                    <td>
                                        <strong>5.4:</strong>Physical Access Controls
                                        <br>
                                        Physical access is restricted to personal information in any form (including the components of the entity’s system(s) that contain or protect personal information).
                                    </td>
                                    <td>
                                        <strong>5.4.3:</strong> Unauthorized or Accidental Destruction
                                        <br>
                                        The security program includes documented and implemented safeguards to identify all types of personal information and the related processes, systems, and third parties that are involved in the handling of such information.
                                    </td>
                                    <td>
                                        <select class="form-control" name="process_owner">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control" name="privacy_team_validated">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                                    </td>
                                    <td>
                                        <select class="form-control" name="overall_principle_status">
                                            <option value="">Please choose</option>
                                            <option value="Pass">Pass</option>
                                            <option value="Fail">Fail</option>
                                        </select>
                                    </td>
                                </tr>
                                {{-- row end  --}}
                        
                                {{-- row start  --}}
                                <tr>
                                    <td>
                                        <strong>Principle 5:</strong> End-to-End Security – Full Lifecycle Protection
                                        <br>
                                        <strong>Operational Guidance:</strong> 
                                        <br>
                                        Strong security is the key to privacy. Ensure cradle-to-grave, full lifecycle management of information, end-to-end, such that at the conclusion of the process, all the data are securely destroyed, in a timely fashion.
                                    </td>
                                    <td>
                                        <strong>5.4:</strong> Physical Access Controls
                                        <br>
                                        Physical access is restricted to personal information in any form (including the components of the entity’s system(s) that contain or protect personal information).
                                    </td>
                                    <td>
                                        <strong>5.4.4:</strong>Breach Management
                                        <br>
                                        Systems and procedures are in place to investigate breaches and attempts to gain unauthorized access.
                                    </td>
                                    <td>
                                        <select class="form-control" name="process_owner">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control" name="privacy_team_validated">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                                    </td>
                                    <td>
                                        <select class="form-control" name="overall_principle_status">
                                            <option value="">Please choose</option>
                                            <option value="Pass">Pass</option>
                                            <option value="Fail">Fail</option>
                                        </select>
                                    </td>
                                </tr>
                        
                                {{-- row end --}}
                        
                                {{-- row start  --}}
                        
                                <!-- New Row 2 -->
                                <tr>
                                    <td>
                                        <strong>Principle 5:</strong> End-to-End Security – Full Lifecycle Protection
                                        <br>
                                        <strong>Operational Guidance:</strong> 
                                        <br>
                                        Strong security is the key to privacy. Ensure cradle-to-grave, full lifecycle management of information, end-to-end, such that at the conclusion of the process, all the data are securely destroyed, in a timely fashion.
                                    </td>
                                    <td>
                                        <strong>5.4:</strong> Physical Access Controls
                                        <br>
                                        Physical access is restricted to personal information in any form (including the components of the entity’s system(s) that contain or protect personal information).
                                    </td>
                                    <td>
                                        <strong>5.4.5:</strong> Reports Containing Personal Information
                                        <br>
                                        Systems and procedures are in place to maintain physical control over the distribution of reports containing personal information.
                                    </td>
                                    <td>
                                        <select class="form-control" name="process_owner">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control" name="privacy_team_validated">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                                    </td>
                                    <td>
                                        <select class="form-control" name="overall_principle_status">
                                            <option value="">Please choose</option>
                                            <option value="Pass">Pass</option>
                                            <option value="Fail">Fail</option>
                                        </select>
                                    </td>
                                </tr>
                                {{-- row end  --}}
                        
                        
                                {{-- row start --}}
                        
                                <!-- New Row 2 -->
                                <tr>
                                    <td>
                                        <strong>Principle 5:</strong> End-to-End Security – Full Lifecycle Protection
                                        <br>
                                        <strong>Operational Guidance:</strong> 
                                        <br>
                                        Strong security is the key to privacy. Ensure cradle-to-grave, full lifecycle management of information, end-to-end, such that at the conclusion of the process, all the data are securely destroyed, in a timely fashion.
                                    </td>
                                    <td>
                                        <strong>5.5:</strong>  Transmitted Personal  Information
                                        <br>
                                        Personal information collected and transmitted over the Internet, over public and other nonsecure networks, in the cloud and over wireless networks is protected.
                                    </td>
                                    <td>
                                        <strong>5.5.1:</strong> Encryption Procedures
                                        <br>
                                        Systems and procedures are in place to define minimum levels of encryption and controls. 
                                        Cryptographic techniques  to secure private objects (e.g. a face or body) so it may only be viewed by designated persons of authority, by unlocking encrypted object with a key
                                    </td>
                                    <td>
                                        <select class="form-control" name="process_owner">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control" name="privacy_team_validated">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                                    </td>
                                    <td>
                                        <select class="form-control" name="overall_principle_status">
                                            <option value="">Please choose</option>
                                            <option value="Pass">Pass</option>
                                            <option value="Fail">Fail</option>
                                        </select>
                                    </td>
                                </tr>
                        
                                {{-- row end  --}}
                        
                                {{-- row start --}}
                        
                                <!-- New Row 2 -->
                                <tr>
                                    <td>
                                        <strong>Principle 5:</strong> End-to-End Security – Full Lifecycle Protection
                                        <br>
                                        <strong>Operational Guidance:</strong> 
                                        <br>
                                        Strong security is the key to privacy. Ensure cradle-to-grave, full lifecycle management of information, end-to-end, such that at the conclusion of the process, all the data are securely destroyed, in a timely fashion.
                                    </td>
                                    <td>
                                        <strong>5.5:</strong>Transmitted Personal  Information
                                        <br>
                                        Personal information collected and transmitted over the Internet, over public and other nonsecure networks, in the cloud and over wireless networks is protected.
                                    </td>
                                    <td>
                                        <strong>5.5.3:</strong>Wireless Transmissions
                                        <br>
                                        Systems and procedures are in place to encrypt personal information collected and transmitted wirelessly to protect wireless networks from unauthorized access.
                                    </td>
                                    <td>
                                        <select class="form-control" name="process_owner">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control" name="privacy_team_validated">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                                    </td>
                                    <td>
                                        <select class="form-control" name="overall_principle_status">
                                            <option value="">Please choose</option>
                                            <option value="Pass">Pass</option>
                                            <option value="Fail">Fail</option>
                                        </select>
                                    </td>
                                </tr>
                        
                                {{-- row end  --}}
                        
                        
                                <!-- New Row 2 -->
                                <tr>
                                    <td>
                                        <strong>Principle 5:</strong> End-to-End Security – Full Lifecycle Protection
                                        <br>
                                        <strong>Operational Guidance:</strong> 
                                        <br>
                                        Strong security is the key to privacy. Ensure cradle-to-grave, full lifecycle management of information, end-to-end, such that at the conclusion of the process, all the data are securely destroyed, in a timely fashion.
                                    </td>
                                    <td>
                                        <strong>5.6:</strong>Retention and Storage of Personal Information
                                        <br>
                                        Personal information is retained for no longer than necessary to fulfill the stated purposes, unless a law or regulation specifically requires otherwise, and is stored securely.
                                    </td>
                                    <td>
                                        <strong>5.6.1:</strong> Retention and Destruction Procedures
                                        <br>
                                        The organization documents its retention policies and disposal procedures.
                                    </td>
                                    <td>
                                        <select class="form-control" name="process_owner">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control" name="privacy_team_validated">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                                    </td>
                                    <td>
                                        <select class="form-control" name="overall_principle_status">
                                            <option value="">Please choose</option>
                                            <option value="Pass">Pass</option>
                                            <option value="Fail">Fail</option>
                                        </select>
                                    </td>
                                </tr>
                        
                        
                                {{-- row end  --}}
                        
                                {{-- start row --}}
                        
                                <!-- New Row 2 -->
                                <tr>
                                    <td>
                                        <strong>Principle 5:</strong> End-to-End Security – Full Lifecycle Protection
                                        <br>
                                        <strong>Operational Guidance:</strong> 
                                        <br>
                                        Strong security is the key to privacy. Ensure cradle-to-grave, full lifecycle management of information, end-to-end, such that at the conclusion of the process, all the data are securely destroyed, in a timely fashion.
                                    </td>
                                    <td>
                                        <strong>5.6:</strong> Retention and Storage of Personal Information
                                        <br>
                                        Personal information is retained for no longer than necessary to fulfill the stated purposes, unless a law or regulation specifically requires otherwise, and is stored securely.
                                    </td>
                                    <td>
                                        <strong>5.6.2:</strong> Limit Retention
                                        <br>
                                        The organization ensures personal information is not kept beyond the standard retention time unless a justified business or legal reason for doing so exists.
                                    </td>
                                    <td>
                                        <select class="form-control" name="process_owner">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control" name="privacy_team_validated">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                                    </td>
                                    <td>
                                        <select class="form-control" name="overall_principle_status">
                                            <option value="">Please choose</option>
                                            <option value="Pass">Pass</option>
                                            <option value="Fail">Fail</option>
                                        </select>
                                    </td>
                                </tr>
                        
                                {{-- end row  --}}
                        
                                {{-- start row  --}}
                        
                        
                                <!-- New Row 2 -->
                                <tr>
                                    <td>
                                        <strong>Principle 5:</strong> End-to-End Security – Full Lifecycle Protection
                                        <br>
                                        <strong>Operational Guidance:</strong> 
                                        <br>
                                        Strong security is the key to privacy. Ensure cradle-to-grave, full lifecycle management of information, end-to-end, such that at the conclusion of the process, all the data are securely destroyed, in a timely fashion.
                                    </td>
                                    <td>
                                        <strong>5.6:</strong> Retention and Storage of Personal Information
                                        <br>
                                        Personal information is retained for no longer than necessary to fulfill the stated purposes, unless a law or regulation specifically requires otherwise, and is stored securely.
                                    </td>
                                    <td>
                                        <strong>5.6.3:</strong> Contractual Retention Requirements
                                        <br>
                                        The organization contractual requirements are considered when establishing retention practices when they may be exceptions to normal policies.
                                    </td>
                                    <td>
                                        <select class="form-control" name="process_owner">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control" name="privacy_team_validated">
                                            <option value="">Please choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                                    </td>
                                    <td>
                                        <select class="form-control" name="overall_principle_status">
                                            <option value="">Please choose</option>
                                            <option value="Pass">Pass</option>
                                            <option value="Fail">Fail</option>
                                        </select>
                                    </td>
                                </tr>
                                {{-- end row  --}}

                        {{-- 5th  Session  row end  --}}


                {{-- start 6th row  --}}
                <tr>
                    <td>
                        <strong>Principle 6:</strong>  Visibility and Transparency – Keep it Open
                        <br>
                        <strong>Operational Guidance:</strong> 
                        <br>
                        Stakeholders must be assured that whatever the business practice or technology involved, it is, in fact, transparent to the user, and operating according to the stated promises and objectives, subject to independent verification. Remember, it’s not your data – trust but verify. 
                    </td>
                    <td>
                        <strong>6.1:</strong>Openness
                        <br>
                        Information about an organization’s privacy policies and procedures, including the name of the DPO and their
                        responsibilities, are userfriendly, communicated and made readily available to the public, internal personnel and third parties who need them.
                    <td>
                        <strong>6.1.1:</strong> Transparency of Privacy Policies and Practices
                        <br>
                        There is a mechanism for individuals to acquire information about privacy policies and practices without unreasonable effort. This information is made available in a form that is generally
                        understandable.

                        Strong policies need to be implemented in conjunction with surveillance technologies to restrict access to decryption key to limit who may access the information

                        Protocols should be established governing video surveillance and whole body imaging activities (access for example only if crime has been committed or safety mishap occurred).
                    </td>
                    <td>
                        <select class="form-control" name="process_owner">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="privacy_team_validated">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                    </td>
                    <td>
                        <select class="form-control" name="overall_principle_status">
                            <option value="">Please choose</option>
                            <option value="Pass">Pass</option>
                            <option value="Fail">Fail</option>
                        </select>
                    </td>
                </tr> 
                {{-- end 6th rows --}}

                {{-- start 7th row  --}}
                <tr>
                    <td>
                        <strong>Principle 7:</strong>   End-to-End Security – Full Lifecycle Protection
                        <br>
                        <strong>Operational Guidance:</strong> 
                        <br>
                        Architects and operators must keep the interests of the individual uppermost by offering such measures as strong privacy defaults, appropriate notice and empowering user-friendly options. Keep it user-centric.
                    </td>
                    <td>
                        <strong>7.2:</strong>Consent and Notice

                        <br>
                        Individuals are informe  about 
                        (a) the choices available to them with
                        respect to the collection, use, and disclosure of personal information, and
                        (b) that implicit or explicit consent is required to collect, use, and disclose personal information, unless a law specifically requires or allows otherwise.
                    <td>
                        <strong>7.2.1:</strong> Clear and Concise Notice for Privacy Choices Available to Individuals
                        <br>
                        The organization’s privacy notices or privacy preferences/user settings describe, in a clear and concise manner, the choices available to the individual regarding the collection, use, and disclosure of personal information. The organization provides the individual with a summary of the applicable consent applied to them (i.e. consent receipt) after their information has been collected.
                    </td>
                    <td>
                        <select class="form-control" name="process_owner">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="privacy_team_validated">
                            <option value="">Please choose</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </td>
                    <td>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Enter notes here..."></textarea>
                    </td>
                    <td>
                        <select class="form-control" name="overall_principle_status">
                            <option value="">Please choose</option>
                            <option value="Pass">Pass</option>
                            <option value="Fail">Fail</option>
                        </select>
                    </td>
                </tr> 

                {{-- end 7th row --}}


    
            </tbody>
        </table> 
        <div class="card-footer bg-transparent mt-auto">
            <div class="btn-list justify-content-center">
                <button type="submit" class="btn btn-primary">
                Submit
                </button>
            </div>
        </div>   
    </form>
</div>
@stop

@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '#'; // Replace with your static URL if necessary
</script>
@include('user.iso_services.iso_27001.soa.partials.scripts')
@stop
