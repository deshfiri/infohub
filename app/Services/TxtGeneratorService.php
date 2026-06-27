<?php

namespace App\Services;

use App\Models\Business;
use App\Models\BusinessCredential;

class TxtGeneratorService
{
    public function generate(Business $business, BusinessCredential $cred): string
    {
        $name    = $business->client_name ?? '';
        $country = $business->country ?? '';
        $mobile  = $business->whatsapp_number ?? '';

        $hostingEmail    = $cred->hosting_email ?? '';
        $hostingPassword = $cred->hosting_password ?? '';

        $dbName     = $cred->db_name ?? '';
        $dbUsername = $cred->db_username ?? '';
        $dbPassword = $cred->db_password ?? '';

        $websiteUrl      = $cred->website_url ?? '';
        $loginUrl        = $cred->login_url ?? '';
        $websiteEmail    = $cred->website_email ?? '';
        $websitePassword = $cred->website_password ?? '';

        return <<<TXT
Client Details
---

Name: {$name}
Address: {$country}
Mobile: {$mobile}

Domain & Hosting
---

Email: {$hostingEmail}
Password: {$hostingPassword}

DB Credentials:
---

db:{$dbName}
username:{$dbUsername}
password:{$dbPassword}

Website
---

URL:{$websiteUrl}
Login URL:{$loginUrl}
E-mail:{$websiteEmail}
Password:{$websitePassword}
TXT;
    }

    public function filename(Business $business): string
    {
        $bname = preg_replace('/[^a-zA-Z0-9]/', '', $business->business_name ?? $business->client_name);
        $dfid  = $business->dfid_number ?? 'DF000000';
        return "{$bname}-{$dfid}.txt";
    }
}
