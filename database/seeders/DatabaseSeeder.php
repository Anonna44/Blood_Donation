<?php

namespace Database\Seeders;

use App\Models\Alert;
use App\Models\BloodRequest;
use App\Models\BloodStock;
use App\Models\DonationHistory;
use App\Models\Donor;
use App\Models\Hospital;
use App\Models\RequestActivity;
use App\Models\RequestMessage;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------------------------------------------------------- hospitals
        // Real hospitals of Bangladesh with approximate coordinates.
        $hospitals = [
            ['Dhaka Medical College Hospital', 'Dhaka', 'Dhaka', 'Bakshi Bazar, Dhaka 1000', '+880255665101', 'government', 23.7257, 90.3974, 2300],
            ['Square Hospital', 'Dhaka', 'Dhaka', '18/F Bir Uttam Qazi Nuruzzaman Sarak, West Panthapath', '+88028159400', 'private', 23.7533, 90.3800, 750],
            ['Evercare Hospital Dhaka', 'Dhaka', 'Dhaka', 'Plot 81, Block E, Bashundhara R/A', '+880255585858', 'private', 23.8215, 90.4265, 425],
            ['Bangabandhu Sheikh Mujib Medical University (BSMMU)', 'Dhaka', 'Dhaka', 'Shahbag, Dhaka 1000', '+880255565000', 'government', 23.7389, 90.3953, 1000],
            ['National Institute of Cardiovascular Diseases (NICVD)', 'Dhaka', 'Dhaka', 'Sher-e-Bangla Nagar, Dhaka', '+880255565100', 'government', 23.7701, 90.3793, 600],
            ['United Hospital Limited', 'Dhaka', 'Dhaka', 'Plot 15, Road 71, Gulshan 2', '+880255560000', 'private', 23.7946, 90.4131, 500],
            ['Kurmitola General Hospital', 'Dhaka', 'Dhaka', 'New Airport Road, Kurmitola', '+880255560200', 'government', 23.8223, 90.4005, 500],
            ['Dhaka Shishu (Children) Hospital', 'Dhaka', 'Dhaka', 'Sher-e-Bangla Nagar, Dhaka', '+880255565300', 'government', 23.7702, 90.3800, 650],
            ['Chattogram Medical College Hospital', 'Chattogram', 'Chattogram', 'Panchlaish, Chattogram', '+88031656789', 'government', 22.3569, 91.7832, 1200],
            ['Chittagong General Hospital', 'Chattogram', 'Chattogram', 'Anderkilla, Chattogram', '+88031617123', 'government', 22.3400, 91.8372, 500],
            ['Evercare Hospital Chattogram', 'Chattogram', 'Chattogram', 'CDA Avenue, Chattogram', '+88031999999', 'private', 22.3700, 91.8000, 200],
            ['Parkview Hospital', 'Chattogram', 'Chattogram', 'Zakir Hossain Road, Chattogram', '+88031666666', 'private', 22.3590, 91.8180, 300],
            ['Rajshahi Medical College Hospital', 'Rajshahi', 'Rajshahi', 'Laxmipur, Rajshahi', '+880721772345', 'government', 24.3636, 88.6241, 1000],
            ['Islami Bank Hospital Rajshahi', 'Rajshahi', 'Rajshahi', 'Bhadra, Rajshahi', '+880721775566', 'private', 24.3600, 88.6200, 200],
            ['Khulna Medical College Hospital', 'Khulna', 'Khulna', 'Sonadanga, Khulna', '+88041761789', 'government', 22.8456, 89.5403, 700],
            ['Gazi Medical College Hospital', 'Khulna', 'Khulna', 'Khan Jahan Ali Road, Khulna', '+88041722222', 'private', 22.8300, 89.5500, 250],
            ['Sylhet MAG Osmani Medical College Hospital', 'Sylhet', 'Sylhet', 'Medical Road, Sylhet', '+880821715000', 'government', 24.8949, 91.8687, 900],
            ['Mount Adora Hospital', 'Sylhet', 'Sylhet', 'Mirboxtula, Sylhet', '+880821716000', 'private', 24.8900, 91.8700, 150],
            ['Sher-e-Bangla Medical College Hospital', 'Barishal', 'Barishal', 'Band Road, Barishal', '+880431225000', 'government', 22.7010, 90.3535, 600],
            ['Barishal General Hospital', 'Barishal', 'Barishal', 'Sadar, Barishal', '+880431256000', 'government', 22.7000, 90.3600, 250],
            ['Rangpur Medical College Hospital', 'Rangpur', 'Rangpur', 'Dhap, Rangpur', '+88052162222', 'government', 25.7439, 89.2752, 800],
            ['M Abdur Rahim Medical College Hospital', 'Rangpur', 'Dinajpur', 'Dinajpur Sadar', '+88052163333', 'government', 25.6217, 88.6354, 500],
            ['Mymensingh Medical College Hospital', 'Mymensingh', 'Mymensingh', 'Charpara, Mymensingh', '+88091667777', 'government', 24.7539, 90.4031, 800],
            ['Community Based Medical College Hospital', 'Mymensingh', 'Mymensingh', 'Bhaluka, Mymensingh', '+88091622222', 'private', 24.3900, 90.3900, 200],
            ['Cumilla Medical College Hospital', 'Chattogram', 'Cumilla', 'Kuchaitoli, Cumilla', '+88081712345', 'government', 23.4607, 91.1809, 500],
            ['Faridpur Medical College Hospital', 'Dhaka', 'Faridpur', 'Sadar, Faridpur', '+88063123456', 'government', 23.6070, 89.8429, 400],
            ['Shaheed Ziaur Rahman Medical College Hospital', 'Rajshahi', 'Bogura', 'Bogura Sadar', '+88051788999', 'government', 24.8465, 89.3720, 500],
            ['Pabna Medical College Hospital', 'Rajshahi', 'Pabna', 'Pabna Sadar', '+88073112345', 'government', 24.0064, 89.2372, 300],
            ['Jashore Medical College Hospital', 'Khulna', 'Jashore', 'Jashore Sadar', '+88042161234', 'government', 23.1686, 89.2130, 400],
            ['Kushtia Medical College Hospital', 'Khulna', 'Kushtia', 'Kushtia Sadar', '+88071812345', 'government', 23.9013, 89.1206, 300],
        ];

        foreach ($hospitals as [$name, $division, $district, $address, $phone, $type, $lat, $lng, $beds]) {
            Hospital::create([
                'name' => $name, 'division' => $division, 'district' => $district,
                'address' => $address, 'phone' => $phone,
                'email' => strtolower(preg_replace('/[^a-z]+/i', '', strtok($name, ' '))) . '@hospital.gov.bd',
                'type' => $type, 'latitude' => $lat, 'longitude' => $lng, 'beds' => $beds,
                'has_blood_bank' => true, 'is_24_7' => true,
                'image' => 'images/bloodbank.jpg',
                'description' => $name . ' is a ' . ($type === 'government' ? 'government' : 'private') . ' hospital in ' . $district
                    . ', ' . $division . ' division. The blood bank operates around the clock for emergency transfusions and accepts verified donations through this platform.',
                'is_active' => true,
            ]);
        }

        // ----------------------------------------------------------- accounts
        $admin = User::create([
            'name' => 'System Admin', 'email' => 'admin@blood.test',
            'password' => 'password123', 'role' => 'admin', 'phone' => '+8801700000001',
        ]);

        User::create([
            'name' => 'DMCH Blood Bank Desk', 'email' => 'hospital@blood.test',
            'password' => 'password123', 'role' => 'hospital', 'phone' => '+880255665101',
            'hospital_id' => 1,
        ]);

        User::create([
            'name' => 'CMCH Blood Bank Desk', 'email' => 'cmch@blood.test',
            'password' => 'password123', 'role' => 'hospital', 'phone' => '+88031656789',
            'hospital_id' => 9,
        ]);

        $donorRows = [
            ['Rahim Uddin',    'rahim@blood.test',   'O-',  'Dhaka',      'Dhaka',      23.8103, 90.4125, 'Dhaka Medical College', 1, 3],
            ['Karim Ahmed',    'karim@blood.test',   'A+',  'Dhaka',      'Dhaka',      23.7461, 90.3742, 'Square Hospital', 1, 5],
            ['Fatema Begum',   'fatema@blood.test',  'B+',  'Chattogram', 'Chattogram', 22.3569, 91.7832, 'Chittagong Medical', 1, 2],
            ['Sabbir Hossain', 'sabbir@blood.test',  'AB+', 'Sylhet',     'Sylhet',     24.8949, 91.8687, null, 0, 0],
            ['Nusrat Jahan',   'nusrat@blood.test',  'O+',  'Khulna',     'Khulna',     22.8456, 89.5403, 'Khulna Medical', 1, 4],
            ['Tanvir Alam',    'tanvir@blood.test',  'A-',  'Rajshahi',   'Rajshahi',   24.3636, 88.6241, null, 1, 1],
            ['Mehedi Hasan',   'mehedi@blood.test',  'B-',  'Dhaka',      'Dhaka',      23.8223, 90.4113, null, 0, 0],
            ['Sumaiya Akter',  'sumaiya@blood.test', 'AB-', 'Barishal',   'Barishal',   22.7010, 90.3535, null, 1, 0],
        ];

        foreach ($donorRows as $i => [$name, $email, $group, $city, $division, $lat, $lng, $affiliation, $available, $total]) {
            $u = User::create([
                'name' => $name, 'email' => $email, 'password' => 'password123',
                'role' => 'donor', 'phone' => '+88017000001' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
            ]);

            Donor::create([
                'user_id' => $u->id, 'blood_group' => $group,
                'address' => 'House ' . (10 + $i) . ', Road ' . (2 + $i),
                'city' => $city, 'division' => $division, 'state' => $city,
                'latitude' => $lat, 'longitude' => $lng,
                'hospital_affiliation' => $affiliation,
                'is_available' => $available === 1,
                'last_donation_date' => $total > 0 ? now()->subDays(70 + $i * 9)->toDateString() : null,
                'total_donations' => $total,
            ]);
        }

        // Friendly demo login so "donor@blood.test" always works.
        $demoDonor = User::create([
            'name' => 'Demo Donor', 'email' => 'donor@blood.test',
            'password' => 'password123', 'role' => 'donor', 'phone' => '+8801700000009',
        ]);

        Donor::create([
            'user_id' => $demoDonor->id, 'blood_group' => 'O+',
            'address' => 'House 24, Road 6, Dhanmondi',
            'city' => 'Dhaka', 'division' => 'Dhaka', 'state' => 'Dhaka',
            'latitude' => 23.8103, 'longitude' => 90.4125,
            'hospital_affiliation' => 'Dhaka Medical College',
            'is_available' => true,
            'last_donation_date' => null,
            'total_donations' => 0,
        ]);
        $recipient = User::create([
            'name' => 'Ayesha Siddika', 'email' => 'recipient@blood.test',
            'password' => 'password123', 'role' => 'recipient', 'phone' => '+8801700000002',
        ]);

        // ----------------------------------------------------------- requests
        $make = function (array $data, int $seq) {
            $r = BloodRequest::create($data);
            $r->update(['code' => 'SMD-26-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT)]);
            return $r;
        };

        // 1) waiting for admin approval
        $r1 = $make([
            'requester_id' => $recipient->id, 'blood_group' => 'O-', 'units_needed' => 2,
            'urgency' => 'critical', 'required_by' => now()->addDay()->toDateString(),
            'patient_name' => 'Abdul Malek', 'patient_age' => 54, 'patient_gender' => 'male',
            'relation' => 'Father', 'contact_phone' => '+8801700000002',
            'reason' => 'Road accident, emergency surgery required',
            'hospital_id' => 1, 'hospital_name' => 'Dhaka Medical College Hospital',
            'hospital_address' => 'Bakshi Bazar, Dhaka', 'status' => 'pending',
        ], 1);

        // 2) approved, donors being contacted
        $r2 = $make([
            'requester_id' => $recipient->id, 'blood_group' => 'B+', 'units_needed' => 1,
            'urgency' => 'urgent', 'required_by' => now()->addDays(3)->toDateString(),
            'patient_name' => 'Rokeya Khatun', 'patient_age' => 32, 'patient_gender' => 'female',
            'relation' => 'Mother', 'contact_phone' => '+8801700000002',
            'reason' => 'Thalassemia transfusion',
            'hospital_id' => 9, 'hospital_name' => 'Chattogram Medical College Hospital',
            'hospital_address' => 'Panchlaish, Chattogram',
            'status' => 'approved', 'approved_by' => $admin->id, 'responded_at' => now()->subHours(3),
        ], 2);

        // 3) donor confirmed, appointment tomorrow
        $r3 = $make([
            'requester_id' => $recipient->id, 'blood_group' => 'A+', 'units_needed' => 1,
            'urgency' => 'normal', 'required_by' => now()->addDays(2)->toDateString(),
            'patient_name' => 'Sumon Mia', 'patient_age' => 41, 'patient_gender' => 'male',
            'relation' => 'Brother', 'contact_phone' => '+8801700000002',
            'reason' => 'Elective surgery',
            'hospital_id' => 2, 'hospital_name' => 'Square Hospital',
            'hospital_address' => 'West Panthapath, Dhaka',
            'status' => 'donor_accepted', 'approved_by' => $admin->id,
            'responded_at' => now()->subHours(20), 'assigned_donor_id' => 2,
            'donor_accepted_at' => now()->subHours(5),
            'appointment_at' => now()->addDay()->setTime(10, 0),
            'donation_code' => '482917',
        ], 3);

        // 4) hospital verified, waiting for confirmations
        $r4 = $make([
            'requester_id' => $recipient->id, 'blood_group' => 'O+', 'units_needed' => 2,
            'urgency' => 'urgent', 'required_by' => now()->toDateString(),
            'patient_name' => 'Jahangir Alam', 'patient_age' => 60, 'patient_gender' => 'male',
            'relation' => 'Uncle', 'contact_phone' => '+8801700000002',
            'reason' => 'Post-operative bleeding',
            'hospital_id' => 1, 'hospital_name' => 'Dhaka Medical College Hospital',
            'hospital_address' => 'Bakshi Bazar, Dhaka',
            'status' => 'donated', 'approved_by' => $admin->id,
            'responded_at' => now()->subHour(30), 'assigned_donor_id' => 5,
            'donor_accepted_at' => now()->subHours(8), 'donation_code' => '731204',
            'appointment_at' => now()->setTime(9, 30),
            'donated_at' => now()->subHours(1), 'hospital_verified_at' => now()->subHours(1),
            'units_collected' => 2, 'donor_confirmed_at' => now()->subMinutes(40),
        ], 4);

        // 5) completed with certificate
        $r5 = $make([
            'requester_id' => $recipient->id, 'blood_group' => 'B+', 'units_needed' => 1,
            'urgency' => 'critical', 'required_by' => now()->subDays(5)->toDateString(),
            'patient_name' => 'Rahima Begum', 'patient_age' => 48, 'patient_gender' => 'female',
            'relation' => 'Aunt', 'contact_phone' => '+8801700000002',
            'reason' => 'Severe anaemia',
            'hospital_id' => 9, 'hospital_name' => 'Chattogram Medical College Hospital',
            'hospital_address' => 'Panchlaish, Chattogram',
            'status' => 'fulfilled', 'approved_by' => $admin->id,
            'responded_at' => now()->subDays(6), 'assigned_donor_id' => 3,
            'donor_accepted_at' => now()->subDays(6), 'donation_code' => '160358',
            'donated_at' => now()->subDays(5), 'hospital_verified_at' => now()->subDays(5),
            'donor_confirmed_at' => now()->subDays(5), 'recipient_confirmed_at' => now()->subDays(5),
            'fulfilled_at' => now()->subDays(5), 'units_collected' => 1,
            'verification_code' => 'SMD-2026-DEMO01',
        ], 5);

        // -------------------------------------------------- donated blood record
        DonationHistory::create([
            'donor_id' => 5, 'request_id' => $r4->id, 'donation_date' => now()->toDateString(),
            'blood_group' => 'O+', 'units_donated' => 2, 'notes' => 'Verified at Dhaka Medical College Hospital',
        ]);
        DonationHistory::create([
            'donor_id' => 3, 'request_id' => $r5->id, 'donation_date' => now()->subDays(5)->toDateString(),
            'blood_group' => 'B+', 'units_donated' => 1, 'notes' => 'Verified at Chattogram Medical College Hospital',
        ]);
        DonationHistory::create([
            'donor_id' => 1, 'request_id' => null, 'donation_date' => now()->subDays(90)->toDateString(),
            'blood_group' => 'O-', 'units_donated' => 1, 'notes' => 'Voluntary donation',
        ]);

        // ------------------------------------------------------------ audit log
        $logs = [
            [$r1, $recipient, 'created', 'Blood request submitted and added to the queue.'],
            [$r2, $recipient, 'created', 'Blood request submitted and added to the queue.'],
            [$r2, $admin, 'approved', 'Request approved and published to matching donors.'],
            [$r3, $recipient, 'created', 'Blood request submitted and added to the queue.'],
            [$r3, $admin, 'approved', 'Request approved and a donor was assigned directly.'],
            [$r3, 'donor2', 'donor_accepted', 'Donor confirmed. Appointment set for tomorrow 10:00 AM.'],
            [$r4, $recipient, 'created', 'Blood request submitted and added to the queue.'],
            [$r4, $admin, 'approved', 'Request approved and a donor was assigned directly.'],
            [$r4, 'donor5', 'donor_accepted', 'Donor confirmed. Appointment set for today 9:30 AM.'],
            [$r4, 'hospital', 'donated', 'Hospital verified the donation (2 unit(s) received).'],
            [$r4, 'donor5', 'confirmed', 'Donor confirmed the donation.'],
            [$r5, $recipient, 'created', 'Blood request submitted and added to the queue.'],
            [$r5, $admin, 'approved', 'Request approved and a donor was assigned directly.'],
            [$r5, 'donor3', 'donor_accepted', 'Donor confirmed the appointment.'],
            [$r5, 'hospital', 'donated', 'Hospital verified the donation (1 unit(s) received).'],
            [$r5, 'donor3', 'confirmed', 'Donor confirmed the donation.'],
            [$r5, $recipient, 'confirmed', 'Patient family confirmed receiving the blood.'],
            [$r5, null, 'fulfilled', 'Request completed. Certificate SMD-2026-DEMO01 issued.'],
        ];

        $actorMap = [
            'donor2' => User::where('email', 'karim@blood.test')->value('id'),
            'donor3' => User::where('email', 'fatema@blood.test')->value('id'),
            'donor5' => User::where('email', 'nusrat@blood.test')->value('id'),
            'hospital' => User::where('email', 'hospital@blood.test')->value('id'),
        ];

        foreach ($logs as [$req, $actor, $action, $description]) {
            $userId = is_string($actor)
                ? $actorMap[$actor]
                : ($actor?->id);

            RequestActivity::create([
                'blood_request_id' => $req->id,
                'user_id' => $userId,
                'action' => $action,
                'description' => $description,
                'created_at' => $req->updated_at,
                'updated_at' => $req->updated_at,
            ]);
        }

        // -------------------------------------------------------- conversation
        RequestMessage::create([
            'blood_request_id' => $r3->id, 'user_id' => null, 'is_system' => true,
            'body' => 'Contact exchange unlocked. Patient family: +8801700000002 · Donor: +8801700000101 · Appointment: '
                . $r3->appointment_at?->format('d M Y, g:i A'),
        ]);
        RequestMessage::create([
            'blood_request_id' => $r3->id, 'user_id' => $recipient->id,
            'body' => 'Thank you so much for accepting. Please ask for the surgery ward reception when you arrive.',
        ]);

        // ----------------------------------------------------------- inventory
        foreach (['A+' => 12, 'A-' => 4, 'B+' => 9, 'B-' => 2, 'AB+' => 6, 'AB-' => 1, 'O+' => 15, 'O-' => 3] as $g => $units) {
            BloodStock::create(['blood_group' => $g, 'units_available' => $units, 'min_threshold' => 5]);
        }

        // -------------------------------------------------------------- alerts
        Alert::create([
            'title' => 'Urgent: O− blood needed',
            'message' => 'O negative donors are urgently needed at Dhaka Medical College Hospital. Please respond if you are eligible.',
            'type' => 'emergency', 'is_active' => true,
        ]);
        Alert::create([
            'title' => 'Free health checkup for donors',
            'message' => 'All registered donors can get a free health checkup this Friday at their affiliated hospital blood bank.',
            'type' => 'broadcast', 'is_active' => true,
        ]);
    }
}
