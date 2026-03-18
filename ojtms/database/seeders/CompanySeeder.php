<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::create([
            'company_name' => 'Tech Solutions Inc.',
            'address' => '123 Innovation Street, Manila, NCR',
            'supervisor_name' => 'Robert Johnson',
            'supervisor_contact' => '02-8888-9999',
            'supervisor_email' => 'robert.johnson@techsolutions.com',
        ]);

        Company::create([
            'company_name' => 'InfoTech Innovations Ltd.',
            'address' => '456 Digital Avenue, Quezon City, NCR',
            'supervisor_name' => 'Maria Santos',
            'supervisor_contact' => '02-8765-4321',
            'supervisor_email' => 'maria.santos@infotech.com',
        ]);

        Company::create([
            'company_name' => 'Enterprise Solutions Philippines',
            'address' => '789 Business Boulevard, Makati, NCR',
            'supervisor_name' => 'David Reyes',
            'supervisor_contact' => '02-9876-5432',
            'supervisor_email' => 'david.reyes@enterprise.ph',
        ]);

        Company::create([
            'company_name' => 'Digital Future Corp',
            'address' => '321 Future Lane, Pasig, NCR',
            'supervisor_name' => 'Lisa Fernandez',
            'supervisor_contact' => '02-5555-6666',
            'supervisor_email' => 'lisa.fernandez@digitalfuture.com',
        ]);

        Company::create([
            'company_name' => 'Cloud Systems Global',
            'address' => '654 Cloud Drive, Taguig, NCR',
            'supervisor_name' => 'James Martinez',
            'supervisor_contact' => '02-7777-8888',
            'supervisor_email' => 'james.martinez@cloudsystems.com',
        ]);
    }
}
