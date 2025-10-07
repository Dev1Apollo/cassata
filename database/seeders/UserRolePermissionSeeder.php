<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class UserRolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Permission::create(['name' => 'tenants_view', 'url' => 'user/tenants']);
        Permission::create(['name' => 'tenants_create', 'url' => 'user/tenants/create']);
        Permission::create(['name' => 'tenants_edit', 'url' => 'user/tenants/{tenant}/edit']);
        Permission::create(['name' => 'tenants_delete', 'url' => 'user/tenants/{tenant}']);
        Permission::create(['name' => 'tenants_login', 'url' => 'user/tenants/{tenant}/login']);

        Permission::create(['name' => 'roles_view', 'url' => 'user/roles']);
        Permission::create(['name' => 'roles_create', 'url' => 'user/roles/create']);
        Permission::create(['name' => 'roles_edit', 'url' => 'user/roles/{role}/edit']);
        Permission::create(['name' => 'roles_delete', 'url' => 'user/roles/{role}']);

        Permission::create(['name' => 'users_view', 'url' => 'user/users']);
        Permission::create(['name' => 'users_create', 'url' => 'user/users/create']);
        Permission::create(['name' => 'users_edit', 'url' => 'user/users/{user}/edit']);
        Permission::create(['name' => 'users_delete', 'url' => 'user/users/{user}']);

        Permission::create(['name' => 'users_import', 'url' => 'user/import-users']);
        Permission::create(['name' => 'smtp_settings', 'url' => 'user/smtp-settings']);

        Permission::create(['name' => 'groups_view', 'url' => 'user/groups']);
        Permission::create(['name' => 'groups_create', 'url' => 'user/groups/create']);
        Permission::create(['name' => 'groups_edit', 'url' => 'user/groups/{group}/edit']);
        Permission::create(['name' => 'groups_delete', 'url' => 'user/groups/{group}']);

        Permission::create(['name' => 'departments_view', 'url' => 'user/departments']);
        Permission::create(['name' => 'departments_create', 'url' => 'user/departments/create']);
        Permission::create(['name' => 'departments_edit', 'url' => 'user/departments/{department}/edit']);
        Permission::create(['name' => 'departments_delete', 'url' => 'user/departments/{department}']);

        Permission::create(['name' => 'documents_view', 'url' => 'user/documents']);
        Permission::create(['name' => 'documents_create', 'url' => 'user/documents/create']);
        Permission::create(['name' => 'documents_upload', 'url' => 'user/documents/upload']);
        Permission::create(['name' => 'documents_review', 'url' => 'user/documents/review']);

        Permission::create(['name' => 'threat_profile_view', 'url' => 'user/threat/profiles']);
        Permission::create(['name' => 'threat_profile_edit', 'url' => 'user/threat/profile/update']);
        Permission::create(['name' => 'business_impact_assessment', 'url' => 'user/business-impact-assessment']);

        Permission::create(['name' => 'threat_definition_view', 'url' => 'user/threat/defination']);
        Permission::create(['name' => 'threat_definition_edit', 'url' => 'user/threat/defination/update']);

        Permission::create(['name' => 'risk_matrix_view', 'url' => 'user/risk/matrix']);

        Permission::create(['name' => 'risk_register_view', 'url' => 'user/risk/register']);
        Permission::create(['name' => 'risk_register_create', 'url' => 'user/register/create']);
        Permission::create(['name' => 'risk_register_edit', 'url' => 'user/register/update']);

        Permission::create(['name' => 'iso_27001_soa_view', 'url' => 'user/iso27001/soa']);
        Permission::create(['name' => 'iso_27001_mrr_view', 'url' => 'user/iso27001/mrr']);
        Permission::create(['name' => 'iso_27001_mrr_create', 'url' => 'user/iso27001/mrr/create']);

        Permission::create(['name' => 'iso_27701_soa_view', 'url' => 'user/iso27701/soa']);
        Permission::create(['name' => 'iso_27701_mrr_view', 'url' => 'user/iso27701/mrr']);
        Permission::create(['name' => 'iso_27701_mrr_create', 'url' => 'user/iso27701/mrr/create']);
        Permission::create(['name' => 'iso_22301_soa_view', 'url' => 'user/iso22301/soa']);
        Permission::create(['name' => 'iso_22301_mrr_view', 'url' => 'user/iso22301/mrr']);
        Permission::create(['name' => 'iso_22301_mrr_create', 'url' => 'user/iso22301/mrr/create']);

        Permission::create(['name' => 'iso_22301_internalaudit_view', 'url' => 'user/iso22301/internalaudit']);
        Permission::create(['name' => 'iso_22301_internalaudit_create', 'url' => 'user/iso22301/internalaudit/create']);
        Permission::create(['name' => 'iso_22301_internalaudit_edit', 'url' => 'user/iso22301/internalaudit/{internalaudit}/edit']);

        Permission::create(['name' => 'iso_27001_internalaudit_view', 'url' => 'user/iso27001/internalaudit']);
        Permission::create(['name' => 'iso_27001_internalaudit_create', 'url' => 'user/iso27001/internalaudit/create']);
        Permission::create(['name' => 'iso_27001_internalaudit_edit', 'url' => 'user/iso27001/internalaudit/{internalaudit}/edit']);

        Permission::create(['name' => 'iso_27701_internalaudit_view', 'url' => 'user/iso27701/internalaudit']);
        Permission::create(['name' => 'iso_27701_internalaudit_create', 'url' => 'user/iso27701/internalaudit/create']);
        Permission::create(['name' => 'iso_27701_internalaudit_edit', 'url' => 'user/iso27701/internalaudit/{internalaudit}/edit']);

        Permission::create(['name' => 'privacy_services_compliance_internalaudit_view', 'url' => 'user/privacy-services/compliance/internalaudit']);
        Permission::create(['name' => 'privacy_services_compliance_internalaudit_create', 'url' => 'user/privacy-services/compliance/internalaudit/create']);
        Permission::create(['name' => 'privacy_services_compliance_internalaudit_edit', 'url' => 'user/privacy-services/compliance/internalaudit/{internalaudit}/edit']);

        //new permission 

        // New permissions
        Permission::create(['name' => 'privacy_framework_dpdp_view', 'url' => 'user/iso27001/soa']);
        Permission::create(['name' => 'privacy_framework_pdp_view', 'url' => 'user/iso27001/mrr']);
        Permission::create(['name' => 'privacy_data_management_view', 'url' => 'user/data_management']);
        Permission::create(['name' => 'privacy_data_inventory_view', 'url' => 'user/data_management/inventory']);
        Permission::create(['name' => 'privacy_data_classification_view', 'url' => 'user/data_management/classification']);
        Permission::create(['name' => 'privacy_risk_assessment_view', 'url' => 'user/risk_assessment']);
        Permission::create(['name' => 'privacy_dpia_view', 'url' => 'user/risk_assessment/dpia']);
        Permission::create(['name' => 'privacy_tra_view', 'url' => 'user/risk_assessment/tra']);
        Permission::create(['name' => 'privacy_raa_view', 'url' => 'user/risk_assessment/raa']);
        Permission::create(['name' => 'privacy_tia_view', 'url' => 'user/risk_assessment/tia']);
        Permission::create(['name' => 'privacy_pbd_view', 'url' => 'user/privacy-services/risk-assessment/pbd']);
        Permission::create(['name' => 'privacy_pbd_create', 'url' => 'user/privacy-services/risk-assessment/pbd/create']);
        Permission::create(['name' => 'privacy_pbd_edit', 'url' => 'user/privacy-services/risk-assessment/pbd/{pbd}/edit']);
        Permission::create(['name' => 'privacy_compliance_view', 'url' => 'user/compliance']);
        Permission::create(['name' => 'privacy_internal_audit_view', 'url' => 'user/compliance/audit']);
        Permission::create(['name' => 'privacy_ropa_view', 'url' => 'user/compliance/ropa']);
        Permission::create(['name' => 'privacy_consent_management_view', 'url' => 'user/compliance/consent']);
        Permission::create(['name' => 'privacy_website_dsar_view', 'url' => 'user/compliance/dsar/website']);
        Permission::create(['name' => 'privacy_email_dsar_view', 'url' => 'user/compliance/dsar/email']);
        Permission::create(['name' => 'privacy_breach_management_view', 'url' => 'user/compliance/breach']);

        Permission::create(['name' => 'incident_record_view', 'url' => '']);
        Permission::create(['name' => 'incident_breach_management_view', 'url' => '']);

        Permission::create(['name' => 'privacy_framework_managment_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_create_framework_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_soa27001_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_mrr27001_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_internal_audit27001_view', 'url' => '']);

        Permission::create(['name' => 'privacy_framework_managment_dgl_ksa_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_dgl_ksa_soa27001_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_dgl_ksa_mrr27001_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_internal_dgl_ksa_audit27001_view', 'url' => '']);

        // 
        Permission::create(['name' => 'privacy_framework_managment_dpindia_india_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_dpindia_india_soa27001_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_dpindia_india_mrr27001_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_internal_dpindia_india_audit27001_view', 'url' => '']);


        Permission::create(['name' => 'privacy_framework_managment_hipa_usa_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_hipa_usa_soa27001_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_hipa_usa_mrr27001_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_internal_hipa_usa_audit27001_view', 'url' => '']);


        Permission::create(['name' => 'privacy_framework_managment_pdpl_ksa_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_pdpl_ksa_soa27001_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_pdpl_ksa_mrr27001_view', 'url' => '']);
        Permission::create(['name' => 'privacy_framework_managment_internal_pdpl_ksa_audit27001_view', 'url' => '']);


        Permission::create(['name' => 'privacy_services_compliance_dsar_view', 'url' => 'user/privacy-services/compliance/dsar']);
        Permission::create(['name' => 'privacy_services_compliance_dsar_create', 'url' => 'user/privacy-services/compliance/dsar/create']);
        Permission::create(['name' => 'privacy_services_compliance_dsar_edit', 'url' => 'user/privacy-services/compliance/dsar/{dsar}/edit']);
        Permission::create(['name' => 'privacy_services_compliance_dsar_delete', 'url' => 'user/privacy-services/compliance/dsar/{dsar}']);

        Permission::create(['name' => 'users_dashboard', 'url' => 'users/dashboard']);
        Permission::create(['name' => 'documents_dashboard', 'url' => 'documents/dashboard']);

        Permission::create(['name' => 'ksa_compliance_dmf_view', 'url' => 'user/ksa-compliance/dmf']);
        Permission::create(['name' => 'ksa_compliance_csf_view', 'url' => 'user/ksa-compliance/csf']);
        Permission::create(['name' => 'package_masters_view', 'url' => 'package_masters']);
        Permission::create(['name' => 'package_masters_create', 'url' => 'package_masters/create']);
        Permission::create(['name' => 'package_masters_edit', 'url' => 'package_masters/{id}/edit']);
        Permission::create(['name' => 'asset_management_view', 'url' => '']);
        Permission::create(['name' => 'breach_management_view', 'url' => '']);
        Permission::create(['name' => 'change_management_view', 'url' => '']);
        Permission::create(['name' => 'committee_councils_view', 'url' => '']);

        Permission::create(['name' => 'third_party_risk_management_view', 'url' => '']);
        Permission::create(['name' => 'access_review_management_view', 'url' => '']);
        Permission::create(['name' => 'indian_compliance_view', 'url' => '']);
        Permission::create(['name' => 'qatar_compliance_view', 'url' => '']);
        Permission::create(['name' => 'sebi_cs_framework_view', 'url' => '']);
        Permission::create(['name' => 'idrai_mandates_view', 'url' => '']);
        Permission::create(['name' => 'rbi_mandates_view', 'url' => '']);
        Permission::create(['name' => 'trai_mandates_view', 'url' => '']);
        Permission::create(['name' => 'dia_view', 'url' => '']);
        Permission::create(['name' => 'qdb_mandates_view', 'url' => '']);
        Permission::create(['name' => 'asset_management_software_view', 'url' => '']);
        Permission::create(['name' => 'asset_management_hardware_view', 'url' => '']);
        Permission::create(['name' => 'iso_27001_dashboard_view', 'url' => 'user/iso27001/dashboard']);
        Permission::create(['name' => 'iso_27001_dashboard_data_Policy_view', 'url' => '']);
        Permission::create(['name' => 'iso_27001_dashboard_Policy_view', 'url' => 'user/iso27001/dashboard']);
        Permission::create(['name' => 'iso_27001_dashboard_Procedure_view', 'url' => '']);
        Permission::create(['name' => 'iso_27001_dashboard_Document_view', 'url' => '']);
        Permission::create(['name' => 'iso_22301_dashboard_view', 'url' => 'iso22301/dashboard']);
        Permission::create(['name' => 'iso_22301_dashboard_Policy_view', 'url' => '']);
        Permission::create(['name' => 'iso_22301_dashboard_data_Policy_view', 'url' => '']);
        Permission::create(['name' => 'iso_22301_dashboard_Procedure_view', 'url' => '']);
        Permission::create(['name' => 'iso_22301_dashboard_Document_view', 'url' => '']);
        Permission::create(['name' => 'technical_support_view', 'url' => '']);
        Permission::create(['name' => 'technical_support_create', 'url' => '']);
        Permission::create(['name' => 'technical_support_edit', 'url' => '']);
        Permission::create(['name' => 'technical_support_delete', 'url' => '']);
        Permission::create(['name' => 'account_support_view', 'url' => '']);
        Permission::create(['name' => 'account_support_create', 'url' => '']);
        Permission::create(['name' => 'account_support_edit', 'url' => '']);
        Permission::create(['name' => 'account_support_delete', 'url' => '']);
        Permission::create(['name' => 'hierarchy_view', 'url' => 'user/hierarchy/index']);
        Permission::create(['name' => 'vapt_view', 'url' => 'user/indian-compliance/vapt']);
        Permission::create(['name' => 'testing_and_assessment_view', 'url' => '']);
        Permission::create(['name' => 'questionnaire_view', 'url' => 'user/questionnaire/index']);
        Permission::create(['name' => 'questionnaire_create', 'url' => 'user/questionnaire/index']);
        Permission::create(['name' => 'questionnaire_edit', 'url' => 'user/questionnaire/index']);
        Permission::create(['name' => 'questionnaire_delete', 'url' => 'user/questionnaire/index']);
        Permission::create(['name' => 'vendor_submission_form_view', 'url' => '']);

        /*Permission::create(['name' => 'documents_edit','url'=>'user/documents/{document}/edit']);
        Permission::create(['name' => 'documents_delete','url'=>'user/documents/{document}']);*/
        /*Permission::create(['name' => 'assets_view','url'=>'user/assets']);
        Permission::create(['name' => 'assets_create','url'=>'user/assets/create']);
        Permission::create(['name' => 'assets_edit','url'=>'user/assets/{asset}/edit']);
        Permission::create(['name' => 'assets_delete','url'=>'user/assets/{asset}']);*/

        $superAdminRole = Role::create(['name' => "Super Admin", "nice_name" => "Super Admin", "role_type" => "super"]);
        $allPermissionNames = Permission::whereIn('name', ['tenants_view', 'tenants_create', 'tenants_edit', 'tenants_delete', 'tenants_login'])->pluck('name')->toArray();
        $superAdminRole->givePermissionTo($allPermissionNames);


        $superAdminUser = User::firstOrCreate(
            [
                'user_type' => 'super',
                'name' => 'Super Admin',
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'email' => 'super@yopmail.com',
                'username' => 'superadmin',
                'status' => 1,
                'password' => Hash::make('Cassata@2024'),
                'last_login' => date('Y-m-d H:i:s')
            ]
        );
        $superAdminUser->assignRole($superAdminRole);
    }
}
