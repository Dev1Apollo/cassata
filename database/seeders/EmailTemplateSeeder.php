<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EmailTemplate;
class EmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $template = new EmailTemplate;
        $template->name = "Send Welcome Tenant Email";
        $template->subject = "Welcome to [app_name] - Verify Your Email and Create Your Password";
        $template->body = "<p>Hi [tenant_manager],</p>
		
		<p>Thank you for signing up for [app_name]! We're excited to welcome you on board. Your username is :</p>
		<p><b>Username : [tenant_manager_username]</b></p>
		<p>To get started, PLEASE verify your email address and create a password.</p>
		[verification_link]

		
		<p>Once you've verified your email, you can create a secure password for your [app_name] account. Your password will be used to log in and access all subscribed features of the application.</p>
		<p> We appreciate your prompt verification and password creation to ensure security of your account.<p>
		<p>Here are some tips for creating a strong password:</p>

		<p>Length: Your password must be at least 9 characters long.
		Complexity: It should include a mix of:
			Uppercase letters (A-Z)
			Lowercase letters (a-z)
			Numbers (0-9)
			Special characters (e.g., !, @, #, $, %)<p>
		
		<p>Confirm Your Password:
			Re-enter your password to confirm it.<p>
		
		<p>Avoid using easily guessable information such as your name, birthday, or common words.
		Consider using a passphrase<p>

		<p>Let's Get Started!</p>

		<p>Sincerely,</p>

		<p>The [app_name] Team </p>";
		$template->variables = "[app_name],[tenant_manager],[master_tenant_username],[verification_link],[master_user_email]";
		$template->save();

		$template = new EmailTemplate;
        $template->name = "Send Welcome User Email";
        $template->subject = "Welcome to [app_name] - Verify Your Email and Create Your Password";
        $template->body = "<p>Hello [tenant_user_name],</p>

			<p>Your [tenant_name] Manager, [tenant_manager] , provisioned your access to [app_name].</p>
			<p>Your username is :[username]</p>
			<p>To get started, PLEASE verify your email address and create a password.</p>

			[verification_link]

		<p>Once you've verified your email, you can create a secure password for your [app_name] account. Your password will be used to log in and access all subscribed features of the application.</p>
		<p> We appreciate your prompt verification and password creation to ensure security of your account.<p>
		<p>Here are some tips for creating a strong password:</p>

		<p>Length: Your password must be at least 9 characters long.
		Complexity: It should include a mix of:
			Uppercase letters (A-Z)
			Lowercase letters (a-z)
			Numbers (0-9)
			Special characters (e.g., !, @, #, $, %)<p>
		
		<p>Confirm Your Password:
			Re-enter your password to confirm it.<p>
		
		<p>Avoid using easily guessable information such as your name, birthday, or common words.
		Consider using a passphrase<p>

			<p>Let's Get Started!</p>

			<p>Sincerely,</p>

			<p>The [app_name] Team </p>";
		$template->variables = "[name],[tenant_user_name],[tenant_master_name],[verification_link],[username]";
		$template->save();

		$template = new EmailTemplate;
        $template->name = "Verification Code Email";
        $template->subject = "Verification Code";
        $template->body = "<p>Hi [username],</p>
        <p>Your Verification Code: [code]</p>

		<p>Sincerely,</p>

		<p>The [app_name] Team </p>";
		$template->variables = "[app_name],[code],[username]";
		$template->save();

		$template = new EmailTemplate;
        $template->name = "Document Owner Assigned";
        $template->subject = "You are now a 'Document Owner' [document_id] ([version])";
        $template->body = "<p>Hi [owner],</p>
		<p>[from_user] has uploaded a document ([document_name]) and select you as a owner</p>
		<p>[review_link]</p>

		<p>I hope this email finds you well.<p>
		<p>I am writing to inform you that the attached document, [document_name] has been now uploaded and you're assigned as the owner of this document. Please review / update for accuracy & completeness and take it forward for next course of action.<p>


		<p>Sincerely,</p>

		<p>The [app_name] Team </p>";
		$template->variables = "[app_name],[document_id],[version][from_user],[owner],[review_link],[document_name]";
		$template->save();

		$template = new EmailTemplate;
        $template->name = "Document Reviewer Assigned";
        $template->subject = "Review Document [document_id] ([version])";
        $template->body = "<p>Hi [user_reviewer],</p>

		<p>I hope this email finds you well.<p>
		<p>[from_user] has selected you as reviewer for the document ([document_name]). Please review and provide your inputs to improve the document or pursue approval, as needed. Please click on below link for more details </p>
		<p>[review_link]</p>

		<p>Sincerely,</p>

		<p>The [app_name] Team </p>";
		$template->variables = "[app_name],[document_id],[version][from_user],[user_reviewer],[review_link],[document_name]";
		$template->save();

		$template = new EmailTemplate;
        $template->name = "Document Sent for Approval";
        $template->subject = "Approve / Reject Document [document_id] ([version])";
        $template->body = "<p>Hi [user_approver],</p>
		<p>I hope this email finds you well.
 <p>[from_user_reviewer] has selected you as approver for the document ([document_name]). Please review and provide your inputs to improve the document or approve, as you see fit.  Please click on below link for more details </p>
		<p>[review_link]</p>

		<p>Sincerely,</p>

		<p>The [app_name] Team </p>

";
		$template->variables = "[app_name],[document_id],[version][from_user],[user_approver],[review_link],[document_name]";
		$template->save();

		$template = new EmailTemplate;
        $template->name = "Document Approved";
        $template->subject = "Document Appoved successfully [document_id] ([version])";
        $template->body = "<p>Hi [user_owner],</p>
		<p>I hope this email finds you well.<p> 
		<p>CONGRATULATIONS. Document ([document_name]) has been successfully approved and it will be published on [effective_date]. </p>
		
		<p>Please discuss with appropriate stakeholders if there is a need to change the 'effective date', the date on which this document will be published automatically to wider audience.<p>
		<p>Sincerely,</p>

		<p>The [app_name] Team </p>";
		$template->variables = "[app_name],[document_id],[version],[user_owner],[document_name],[effective_date]";
		$template->save();

		$template = new EmailTemplate;
        $template->name = "Document Published";
        $template->subject = "Document Published successfully [document_id] ([version])";
        $template->body = "<p>Hi [user_owner],</p>
		<p>I hope this email finds you well.<p> 
		<p>CONGRATULATIONS. Document ([document_name]) has been successfully published. </p>
		<p>Sincerely,</p>

		<p>The [app_name] Team </p>";
		$template->variables = "[app_name],[document_id],[version],[owner],[document_name]";
		$template->save();

		$template = new EmailTemplate;
        $template->name = "Document Rejected";
        $template->subject = "Document Rejected [document_id] ([version])";
        $template->body = "<p>Hi [user],</p>
		<p>Document ([document_name]) has been rejected by [rejected_user] </p>
		<p>Comments from [rejected_user]: [comments]</p>
		<p>[review_link]</p>
		<p>Sincerely,</p>

		<p>The [app_name] Team </p>";
		$template->variables = "[app_name],[document_id],[version],[user],[document_name],[rejected_user],[comments],[review_link]";
		$template->save();


		$template = new EmailTemplate;
        $template->name = "Reset Password Link";
        $template->subject = "Reset Password Link Requested";
        $template->body = "<p>Hi [username],</p>
        <p>Please click on below link to reset your new password.</p>
        <p>[reset_password_link]</p>
		<p>Sincerely,</p>

		<p>The [app_name] Team </p>";
		$template->variables = "[app_name],[reset_password_link],[username]";
		$template->save();

		$template = new EmailTemplate;
        $template->name = "Approval Request for MRR";
        $template->subject = "Approval Request received for MRR";
        $template->body = "<p>Hi [username],</p>
        <p>Please click on below link to approve the MRR</p>
        <p>[approval_link]</p>
		<p>Sincerely,</p>

		<p>The [app_name] Team </p>";
		$template->variables = "[app_name],[approval_link],[username]";
		$template->save();

		$template = new EmailTemplate;
        $template->name = "Asset Owner Email";
        $template->subject = "Assignment as Asset Owner for [asset_class]";
        $template->body = "<p>Hi [username],</p>
        <p>I hope this message finds you well. As part of our ongoing risk management efforts, we are in the process of formally assigning asset owners to ensure that each asset is managed with the appropriate level of oversight and accountability.</p>
        <p>I am writing to inform you that you have been identified as the most suitable candidate to take on the role of Asset Owner for [asset_class]. Your responsibility will include overseeing the asset's lifecycle, ensuring it aligns with our risk management policies, and maintaining its integrity and security.</p>
        <p>Please click on below link to update the Business Impact Assessment</p>
        <p>[link]</p>
        <p>Thank you for your cooperation and commitment to maintaining the security and integrity of our assets.</p>
		<p>Sincerely,</p>
		<p>The [app_name] Team </p>";
		$template->variables = "[app_name],[link],[username]";
		$template->save();


		$template = new EmailTemplate;
        $template->name = "PBD Assign Email";
        $template->subject = "Assignment of Privacy by Design (PBD) Task #[pbd_assessment_id]";
        $template->body = "<p>Hi [username],</p>
        <p>[from_username] has assigned you the Privacy by Design (PBD), which is critical to ensuring that our project aligns with privacy and data protection standards from the outset. Please review the task and start implementing the necessary measures to integrate privacy into the design and architecture of the system.</p>
        <p>[link]</p>
        <p>Feel free to reach out if you need any further details or clarification regarding this assignment.</p>
        <p>Thank you for taking this on!</p>
		<p>Sincerely,</p>
		<p>The [app_name] Team </p>";
		$template->variables = "[app_name],[link],[username],[from_username],][pbd_assessment_id],[link]";
		$template->save();

		$template = new EmailTemplate;
        $template->name = "DPIA Assign Email";
        $template->subject = "Assignment of DPIA Task #[pbd_assessment_id]";
        $template->body = "<p>Hi [username],</p>
        <p>[from_username] has assigned you the DPIA), which is critical to ensuring that our project aligns with privacy and data protection standards from the outset. Please review the task and start implementing the necessary measures to integrate privacy into the design and architecture of the system.</p>
        <p>[link]</p>
        <p>Feel free to reach out if you need any further details or clarification regarding this assignment.</p>
        <p>Thank you for taking this on!</p>
		<p>Sincerely,</p>
		<p>The [app_name] Team </p>";
		$template->variables = "[app_name],[link],[username],[from_username],][pbd_assessment_id],[link]";
		$template->save();
    }
}
