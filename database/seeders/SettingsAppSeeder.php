<?php

namespace Database\Seeders;

use App\Models\Agama;
use App\Models\Bank;
use App\Models\Benefits;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Division;
use App\Models\Employee;
use App\Models\Jabatan;
use App\Models\JadwalShiftEmployee;
use App\Models\LandingPost;
use App\Models\PayrollMethod;
use App\Models\Pendidikan;
use App\Models\Section;
use App\Models\Serikat;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserSetting;
use App\Models\GroupPm;
use DateTime;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission as ModelsPermission;
use Spatie\Permission\Models\Role;

class SettingsAppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Setting::insert(array(
            array(
                'name' => "company_logo",
                'value' => '/assets/images/logo/icon-logo.png',
                'created_by' => 1,
            ),
            array(
                'name' => "company_favicon",
                'value' => '/assets/images/logo/favicon.png',
                'created_by' => 1,
            ),
            array(
                'name' => "company_side_logo",
                'value' => '/assets/images/landing/landing-home/logo.png',
                'created_by' => 1,
            ),
            array(
                'name' => "title_text",
                'value' => 'Buana Megah',
                'created_by' => 1,
            ),
            array(
                'name' => "site_currency",
                'value' => 'IDR',
                'created_by' => 1,
            ),
            array(
                'name' => "site_currency_symbol",
                'value' => 'Rp',
                'created_by' => 1,
            ),
            array(
                'name' => "site_currency_symbol_position",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "site_date_format",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "site_time_format",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "invoice_prefix",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "proposal_prefix",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "bill_prefix",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "customer_prefix",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "vender_prefix",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "journal_prefix",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "footer_title_notes",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "footer_title_notes_2",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "decimal_number",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "shipping_display",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "company_name",
                'value' => 'PT. Buana Megah',
                'created_by' => 1,
            ),
            array(
                'name' => "company_address",
                'value' => 'Jalan Raya Cangkringmalang km. 40, Beji',
                'created_by' => 1,
            ),
            array(
                'name' => "company_city",
                'value' => 'Pasuruan',
                'created_by' => 1,
            ),
            array(
                'name' => "company_state",
                'value' => 'East Java',
                'created_by' => 1,
            ),
            array(
                'name' => "company_zipcode",
                'value' => '67154',
                'created_by' => 1,
            ),
            array(
                'name' => "company_country",
                'value' => 'Indonesia',
                'created_by' => 1,
            ),
            array(
                'name' => "company_telephone",
                'value' => '0343656288',
                'created_by' => 1,
            ),
            array(
                'name' => "company_email",
                'value' => 'contact@buanamegah.com',
                'created_by' => 1,
            ),
            array(
                'name' => "company_email_from_name",
                'value' => 'notif@buanamegah.com',
                'created_by' => 1,
            ),
            array(
                'name' => "registration_number",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "tax_type",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "vat_number",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "display_landing_page",
                'value' => ' ',
                'created_by' => 1,
            ),
            array(
                'name' => "title_text_option",
                'value' => 'PT. Buana Megah',
                'created_by' => 1,
            ),
            array(
                'name' => "footer_text_option",
                'value' => 'PT. Buana Megah',
                'created_by' => 1,
            ),
            array(
                'name' => "default_language",
                'value' => 'id',
                'created_by' => 1,
            ),
            array(
                'name' => "meta_description",
                'value' => 'PT Buana megah merupakan produsen manufaktur olahan kertas daur ulang.',
                'created_by' => 1,
            ),
            array(
                'name' => "meta_keywords",
                'value' => 'paper, pulp,',
                'created_by' => 1,
            ),
            array(
                'name' => "setting_profile_url",
                'value' => 'profile.index',
                'created_by' => 1,
            ),
            array(
                'name' => "foot_note_remarks",
                'value' => 'Dev Team',
                'created_by' => 1,
            ),
            array(
                'name' => "logo_bright",
                'value' => '/assets/images/logo/logo.png',
                'created_by' => 1,
            ),
            array(
                'name' => "logo_dark",
                'value' => '/assets/images/logo/dark-logo.png',
                'created_by' => 1,
            ),
            array(
                'name' => "head_office_address",
                'value' => 'Jl. Argopuro No. 42 Sawahan	1',
                'created_by' => 1,
            ),
            array(
                'name' => "head_office_city",
                'value' => 'Surabaya',
                'created_by' => 1,
            ),
            array(
                'name' => "head_office_postal_code",
                'value' => '60252',
                'created_by' => 1,
            ),
            array(
                'name' => "head_office_state",
                'value' => 'East Java',
                'created_by' => 1,
            ),
            array(
                'name' => "potongan_serikat",
                'value' => '5000',
                'created_by' => 1,
            ),
            array(
                'name' => "standard_umr",
                'value' => '4365000',
                'created_by' => 1,
            ),
            array(
                'name' => "biaya_jabatan_maksimum",
                'value' => '6000000',
                'created_by' => 1,
            ),
        ));

        LandingPost::insert(array(
            array(
                'title' => "Environment friendly paper",
                'slug' => 'Processing Company',
                'post' => 'Produces Recycled Paper by using Waste Paper Raw Materials. Capables in producing paper, starting from Brown Paper, White Paper up to Colour Paper in accordance with the customer demand.',
                'created_by' => 1,
            ),
            array(
                'title' => "Vission",
                'slug' => 'Vission',
                'post' => 'Become a leading paper processing company in quality with a strong competitiviness and environtment friendly',
                'created_by' => 1,
            ),
            array(
                'title' => "Mission",
                'slug' => 'Mission',
                'post' => 'Performing a continuous optimization in any fields by applying human resources and technology breakthrough',
                'created_by' => 1,
            )
        ));

        Role::insert(array(
            array(
                'name' => 'super admin',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
            ),
            array(
                'name' => 'auto payroll',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
            ),
            array(
                'name' => 'manual payroll',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
            ),
            array(
                'name' => 'admin hr',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
            ),
            array(
                'name' => 'admin',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
            ),
            array(
                'name' => 'user',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
            ),
            array(
                'name' => 'api_akses',
                'guard_name' => 'api',
                'created_at' => new DateTime(),
            )
        ));
        ModelsPermission::insert(array(
            // Main
            array(
                'name' => 'show dashboard',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '1',
            ),
            array(
                'name' => 'show hrd',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '1',
            ),
            array(
                'name' => 'show setting',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '1',
            ),
            // Menu Utama
            array(
                'name' => 'menu accident',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '2',
            ),
            array(
                'name' => 'menu att',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '2',
            ),
            array(
                'name' => 'menu cost',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '2',
            ),
            array(
                'name' => 'menu department',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '2',
            ),
            array(
                'name' => 'menu employee',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '2',
            ),
            array(
                'name' => 'menu information',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '2',
            ),
            array(
                'name' => 'menu payroll',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '2',
            ),
            array(
                'name' => 'menu recruitment',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '2',
            ),
            array(
                'name' => 'menu report',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '2',
            ),
            array(
                'name' => 'menu setting',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '2',
            ),
            array(
                'name' => 'menu settingrole',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '2',
            ),
            array(
                'name' => 'menu spl',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '2',
            ),
            array(
                'name' => 'menu training',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '2',
            ),
            // Submenu
            array(
                'name' => 'submenu accident',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu assign',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu bank',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu benefit',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu benefitupload',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu budget',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu candidate',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu costcenter',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu departments',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu division',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu employee',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu employeetrain',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu empreport',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu empsch',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu information',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu loan',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu log',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu payroll',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu payslipreport',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu permission',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu position',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu recruitment',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu roles',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu section',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu shift',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu spl',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu splall',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu ticket',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu traincategory',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu training',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu uploadlog',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu useraccess',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu userpermission',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu websetting',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu working',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),
            array(
                'name' => 'submenu manual',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '3',
            ),  
            // create
            array(
                'name' => 'create bank',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create benefitupload',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create budget',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create candidate',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create cattrain',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create costcenter',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create departments',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create division',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create employee',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create contract',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create employeetrain',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create information',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create loan',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create logatt',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create payroll',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create position',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create recaccident',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create recruit',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create section',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create shift',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create spl',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create ticket',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create training',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create uac',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create benefitpayroll',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create benefithr',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create working',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create empsch',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'create manual',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),

        // edit
            array(
                'name' => 'edit bank',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit benefit',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit budget',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit candidate',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit cattrain',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit costcenter',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit departments',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit division',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit employee',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit empreport',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit information',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit position',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit recaccident',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit recruit',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit section',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit shift',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit spl',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit spladmin',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit spladmindept',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit ticket',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit training',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit uac',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit manualpayslip',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit working',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit empsch',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'edit manual',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
        
        // View
            array(
                'name' => 'view bank',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view benefit',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view gaji',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view budget',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view budget_total',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view candidate',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view cattrain',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view costcenter',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view departments',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view division',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view employee',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view contract',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view employeetrain',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view empreport',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view information',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view loan',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view log',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view payroll',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view payslipreport',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view position',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view recaccident',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view recruit',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view section',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view shift',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view spl',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view spladmin',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view spladmindept',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view ticket',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view training',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view uac',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view working',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view empsch',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view manual',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
            array(
                'name' => 'view manualpayslip',
                'guard_name' => 'web',
                'created_at' => new DateTime(),
                'guard_group' => '',
            ),
        
        ));
        Branch::insert(array(
            array(
                'nama' => 'BM Pasuruan',
                'alamat' => 'Bangil',
                'keterangan' => 'aktif',
            ),
            array(
                'name' => 'BM MBC',
                'alamat' => 'Pasuruan',
                'keterangan' => 'aktif',
            ),
            array(
                'name' => 'BM Saritoga',
                'guard_name' => 'web',
                'keterangan' => 'aktif',
            ),
            array(
                'name' => 'BM Argopuro',
                'guard_name' => 'web',
                'keterangan' => 'aktif',
            ),
            array(
                'name' => 'BM Laundry',
                'guard_name' => 'web',
                'keterangan' => 'aktif',
            ),
            array(
                'name' => 'BM Winong',
                'guard_name' => 'web',
                'keterangan' => 'aktif',
            ),
            array(
                'name' => 'BM Parkir Timur',
                'guard_name' => 'web',
                'keterangan' => 'aktif',
            ),
        ));
        Department::insert(
            array(
                'nama_department' => 'None',
                'created_by' => 'admin',
                'is_active' => 1,
            ),
        );
        Division::insert(
            array(
                'nama_divisions' => 'None',
                'department_id' => 1,
                'created_by' => 'admin',
                'is_active' => 1,
            ),
        );
        Section::insert(
            array(
                'nama_sections' => 'None',
                'division_id' => 1,
                'created_by' => 'admin',
                'is_active' => 0,
            ),
        );
        Jabatan::insert(
            array(
                'nama' => 'None',
                'keterangan' => '-',
                'is_active' => 0,
            ),
            array(
                'nama' => 'Helper',
                'keterangan' => '-',
                'is_active' => 1,
            ),
            array(
                'nama' => 'Kepala Bagian',
                'keterangan' => '-',
                'is_active' => 1,
            ),
            array(
                'nama' => 'Kepala Regu',
                'keterangan' => '-',
                'is_active' => 1,
            ),
            array(
                'nama' => 'Kepala Shift',
                'keterangan' => '-',
                'is_active' => 1,
            ),
            array(
                'nama' => 'Manager',
                'keterangan' => '-',
                'is_active' => 1,
            ),
            array(
                'nama' => 'Operator',
                'keterangan' => '-',
                'is_active' => 1,
            ),
            array(
                'nama' => 'Staff',
                'keterangan' => '-',
                'is_active' => 1,
            ),
            array(
                'nama' => 'Supervisor',
                'keterangan' => '-',
                'is_active' => 1,
            ),
            array(
                'nama' => 'Waka Bagian',
                'keterangan' => '-',
                'is_active' => 1,
            )
        );
        User::insert(
            array(
                'name' => 'Racode',
                'last_name' => 'Studio',
                'email' => 'admin@buanamegah.com',
                'is_active' => 1,
                'password' => bcrypt(12345678),
                'user_type' => 'admin',
            ),
        );
        UserSetting::insert(
            array(
                'user_id' => '1',
                'avatar' => 'assets/images/user/default.jpg',
            ),
        );
        // Employee::insert(
        //     array(
        //         'fk_department_id' => 1,
        //         'fk_divisi' => 1,
        //         'user_id' => 1,
        //         'nik' => 99999,
        //         'fingerprint_id' => 99999,
        //         'fk_jadwal' => 1,
        //     ),
        // );
        // Benefits::insert(
        //     array(
        //         'fk_pegawai' => 1,
        //         'fk_status_payment' => 1,
        //         'fk_kelompok_costing' => 1,
        //         'fk_bank' => 1,
        //         'gaji_pokok' => 1,
        //         'gaji_tunjangan' => 0,
        //         'nomor_rekening' => 0,
        //         'nomor_npwp' => 0,
        //         'is_active' => 1,
        //     ),
        // );
        PayrollMethod::insert(array(
            array(
                'payroll_name' => 'Auto',
            ),
            array(
                'payroll_name' => 'Manual',
            ),
        ));
        Bank::insert(array(
            array(
                'nama_bank' => 'BCA',
            ),
            array(
                'nama_bank' => 'Mandiri',
            ),
        ));
        Serikat::insert(array(
            array(
                'nama_serikat' => 'SPBM',
                'is_active' => 0,
            ),
        ));
        Pendidikan::insert(array(
            array(
                'nama' => 'SD',
                'is_active' => 0,
            ),
            array(
                'nama' => 'SMP',
                'is_active' => 0,
            ),
            array(
                'nama' => 'SMA',
                'is_active' => 0,
            ),
            array(
                'nama' => 'SMK',
                'is_active' => 0,
            ),
            array(
                'nama' => 'D1',
                'is_active' => 0,
            ),
            array(
                'nama' => 'D2',
                'is_active' => 0,
            ),
            array(
                'nama' => 'D3',
                'is_active' => 0,
            ),
            array(
                'nama' => 'S1',
                'is_active' => 0,
            ),
            array(
                'nama' => 'S2',
                'is_active' => 0,
            ),
            array(
                'nama' => 'S3',
                'is_active' => 0,
            ),
        ));
        Agama::insert(array(
            array(
                'nama' => 'Kristen',
                'is_active' => 0,
            ),
            array(
                'nama' => 'Katolik',
                'is_active' => 0,
            ),
            array(
                'nama' => 'Islam',
                'is_active' => 0,
            ),
            array(
                'nama' => 'Budha',
                'is_active' => 0,
            ),
            array(
                'nama' => 'Hindu',
                'is_active' => 0,
            ),
            array(
                'nama' => 'Kong Hu Chu',
                'is_active' => 0,
            ),
        ));
        JadwalShiftEmployee::insert(array(
            array(
                'nama' => 'NS',
                'start_kerja' => '08:00:00',
                'end_kerja' => '16:00:00',
                'group' => '1',
                'total_jam' => '40',
                'keterangan' => '',
            ),
            array(
                'nama' => 'A',
                'start_kerja' => '07:00:00',
                'end_kerja' => '15:00:00',
                'group' => '2',
                'total_jam' => '40',
                'keterangan' => '',
            ),
            array(
                'nama' => 'B',
                'start_kerja' => '15:00:00',
                'end_kerja' => '23:00:00',
                'group' => '2',
                'total_jam' => '40',
                'keterangan' => '',
            ),
            array(
                'nama' => 'C',
                'start_kerja' => '23:00:00',
                'end_kerja' => '07:00:00',
                'group' => '2',
                'total_jam' => '40',
                'keterangan' => '',
            ),
            array(
                'nama' => 'LS1',
                'start_kerja' => '07:00:00',
                'end_kerja' => '19:00:00',
                'group' => '3',
                'total_jam' => '40',
                'keterangan' => '',
            ),
            array(
                'nama' => 'LS2',
                'start_kerja' => '19:00:00',
                'end_kerja' => '07:00:00',
                'group' => '3',
                'total_jam' => '40',
                'keterangan' => '',
            )
        ));

        GroupPm::insert(array(
            array(
                'name_group' => 'PM1',
                'code' => '212201',
            ),
            array(
                'name_group' => 'PM2',
                'code' => '212202',
            ),
            array(
                'name_group' => 'PM3',
                'code' => '212203',
            ),
            array(
                'name_group' => 'PM1+PM2',
                'code' => '212204',
            ),
            array(
                'name_group' => 'PM2+PM3',
                'code' => '212205',
            ),
            array(
                'name_group' => 'FINISHING',
                'code' => '212206',
            ),
            array(
                'name_group' => 'PROJECT',
                'code' => '212207',
            )
        ));
        $user = User::find(1);
        $user->assignRole('super admin');
    }
}
