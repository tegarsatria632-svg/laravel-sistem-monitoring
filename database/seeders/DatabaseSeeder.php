<?php

namespace Database\Seeders;

use App\Models\IncidentalFinding;
use App\Models\Machine;
use App\Models\MachineComponent;
use App\Models\OverhaulProject;
use App\Models\PreventiveSchedule;
use App\Models\ProgressUpdate;
use App\Models\Sparepart;
use App\Models\SparepartUsage;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderStage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Generate sample SVG evidence images on public disk so seeded progress updates show crisp visuals
        $this->seedSampleEvidenceImages();

        // 1. Actors (Users) — sesuai 3 Aktor di Use Case Diagram
        $admin = User::updateOrCreate(
            ['email' => 'admin@overhaulops.test'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'employee_code' => 'ADM-001',
                'specialization' => 'Maintenance Planner & Reliability',
                'phone' => '0812-3456-7001',
                'is_active' => true,
            ]
        );

        $manajer = User::updateOrCreate(
            ['email' => 'manajer@overhaulops.test'],
            [
                'name' => 'Ir. Hendra Wijaya',
                'password' => Hash::make('password'),
                'role' => User::ROLE_MANAJER,
                'employee_code' => 'MGR-001',
                'specialization' => 'Manajer Operasional & Plant Engineering',
                'phone' => '0812-3456-7002',
                'is_active' => true,
            ]
        );

        $tek1 = User::updateOrCreate(
            ['email' => 'teknisi@overhaulops.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => User::ROLE_TEKNISI,
                'employee_code' => 'TEK-001',
                'specialization' => 'Mekanik Turbin & Kompresor',
                'phone' => '0812-3456-7011',
                'is_active' => true,
            ]
        );

        $tek2 = User::updateOrCreate(
            ['email' => 'teknisi2@overhaulops.test'],
            [
                'name' => 'Dedi Kurniawan',
                'password' => Hash::make('password'),
                'role' => User::ROLE_TEKNISI,
                'employee_code' => 'TEK-002',
                'specialization' => 'Elektrik, Motor & Instrumentasi',
                'phone' => '0812-3456-7012',
                'is_active' => true,
            ]
        );

        $tek3 = User::updateOrCreate(
            ['email' => 'teknisi3@overhaulops.test'],
            [
                'name' => 'Agus Setiawan',
                'password' => Hash::make('password'),
                'role' => User::ROLE_TEKNISI,
                'employee_code' => 'TEK-003',
                'specialization' => 'Hidrolik, Pompa & Welding',
                'phone' => '0812-3456-7013',
                'is_active' => true,
            ]
        );

        // 2. Data Master Mesin & Komponen
        $machinesData = [
            [
                'code' => 'MCH-CMP-01',
                'name' => 'Kompresor Sentrifugal Unit 1',
                'category' => 'Kompresor',
                'location' => 'Plant A - Utility Bay 1',
                'manufacturer' => 'Atlas Copco',
                'model_number' => 'ZH-4000+',
                'serial_number' => 'AC-2021-88412',
                'installation_date' => '2021-03-15',
                'operating_hours' => 18450,
                'status' => 'overhaul',
                'criticality' => 'critical',
                'notes' => 'Unit utama suplai udara bertekanan untuk Line Produksi 1 & 2.',
                'components' => [
                    ['code' => 'CMP01-BRG', 'name' => 'Main Rotor Bearing SKF', 'specification' => 'SKF 6312-2Z/C3', 'condition' => 'warning', 'lifespan_hours' => 12000],
                    ['code' => 'CMP01-IMP', 'name' => 'Impeller Stage 1 & 2', 'specification' => 'Stainless Steel 17-4PH', 'condition' => 'good', 'lifespan_hours' => 25000],
                    ['code' => 'CMP01-SEL', 'name' => 'Mechanical Carbon Seal', 'specification' => 'Burgmann MG12/55', 'condition' => 'critical', 'lifespan_hours' => 10000],
                ],
            ],
            [
                'code' => 'MCH-TRB-02',
                'name' => 'Steam Turbine Generator 5MW',
                'category' => 'Turbin',
                'location' => 'Powerhouse - Hall B',
                'manufacturer' => 'Siemens Energy',
                'model_number' => 'SST-110',
                'serial_number' => 'SIE-2020-33109',
                'installation_date' => '2020-07-20',
                'operating_hours' => 24100,
                'status' => 'operational',
                'criticality' => 'critical',
                'notes' => 'Dijadwalkan major overhaul kuartal depan (menunggu approval manajer).',
                'components' => [
                    ['code' => 'TRB02-BLD', 'name' => 'Rotor Blades Set', 'specification' => 'Chrome Alloy 12% Cr', 'condition' => 'warning', 'lifespan_hours' => 30000],
                    ['code' => 'TRB02-GOV', 'name' => 'Governor Control Valve', 'specification' => 'Woodward 505 Digital', 'condition' => 'good', 'lifespan_hours' => 20000],
                ],
            ],
            [
                'code' => 'MCH-PMP-03',
                'name' => 'Boiler Feed Water Pump #3',
                'category' => 'Pompa Industri',
                'location' => 'Boiler House - Section C',
                'manufacturer' => 'Sulzer',
                'model_number' => 'HPT-200',
                'serial_number' => 'SLZ-2022-55920',
                'installation_date' => '2022-01-10',
                'operating_hours' => 11200,
                'status' => 'maintenance',
                'criticality' => 'high',
                'notes' => 'Sedang dalam preventive maintenance penggantian mechanical seal & alignment.',
                'components' => [
                    ['code' => 'PMP03-CPL', 'name' => 'Flexible Coupling', 'specification' => 'Rexnord Thomas Series 71', 'condition' => 'good', 'lifespan_hours' => 15000],
                    ['code' => 'PMP03-SEL', 'name' => 'High-Temp Mechanical Seal', 'specification' => 'John Crane Type 48', 'condition' => 'warning', 'lifespan_hours' => 8000],
                ],
            ],
            [
                'code' => 'MCH-CNV-04',
                'name' => 'Heavy Duty Belt Conveyor Line 2',
                'category' => 'Conveyor',
                'location' => 'Plant B - Packaging Area',
                'manufacturer' => 'SEW-Eurodrive',
                'model_number' => 'MC3PLSF06',
                'serial_number' => 'SEW-2023-11204',
                'installation_date' => '2023-05-02',
                'operating_hours' => 6890,
                'status' => 'operational',
                'criticality' => 'medium',
                'notes' => 'Beroperasi normal 2 shift harian.',
                'components' => [
                    ['code' => 'CNV04-GRB', 'name' => 'Helical Gearbox Reducer', 'specification' => 'SEW R97 Ratio 1:24', 'condition' => 'good', 'lifespan_hours' => 20000],
                    ['code' => 'CNV04-BLT', 'name' => 'EP-400 Rubber Conveyor Belt', 'specification' => 'Width 1000mm 4-Ply', 'condition' => 'good', 'lifespan_hours' => 10000],
                ],
            ],
            [
                'code' => 'MCH-GEN-05',
                'name' => 'Diesel Backup Generator 1500kVA',
                'category' => 'Generator',
                'location' => 'Utility Yard - Backup Bay',
                'manufacturer' => 'Caterpillar',
                'model_number' => '3512B',
                'serial_number' => 'CAT-2019-99012',
                'installation_date' => '2019-11-12',
                'operating_hours' => 4320,
                'status' => 'standby',
                'criticality' => 'high',
                'notes' => 'Standby otomatis ATS; wajib pemanasan & cek baterai mingguan.',
                'components' => [
                    ['code' => 'GEN05-INJ', 'name' => 'Fuel Injector Assembly', 'specification' => 'CAT Reman 10R-1273', 'condition' => 'good', 'lifespan_hours' => 8000],
                    ['code' => 'GEN05-AVR', 'name' => 'Automatic Voltage Regulator', 'specification' => 'CAT CDVR Digital', 'condition' => 'good', 'lifespan_hours' => 15000],
                ],
            ],
            [
                'code' => 'MCH-HYD-06',
                'name' => 'Hydraulic Press Machine 500 Ton',
                'category' => 'Press & Forming',
                'location' => 'Plant A - Stamping Bay 3',
                'manufacturer' => 'Komatsu',
                'model_number' => 'H1F-500',
                'serial_number' => 'KMT-2021-77210',
                'installation_date' => '2021-09-08',
                'operating_hours' => 13650,
                'status' => 'breakdown',
                'criticality' => 'critical',
                'notes' => 'Terdeteksi penurunan tekanan hidrolik mendadak, menunggu perbaikan seal silinder.',
                'components' => [
                    ['code' => 'HYD06-CYL', 'name' => 'Main Hydraulic Cylinder Seal Kit', 'specification' => 'Parker PolyPak 250mm', 'condition' => 'critical', 'lifespan_hours' => 6000],
                    ['code' => 'HYD06-PMP', 'name' => 'Axial Piston Hydraulic Pump', 'specification' => 'Bosch Rexroth A10VSO', 'condition' => 'warning', 'lifespan_hours' => 14000],
                ],
            ],
        ];

        $machines = [];
        $componentsByCode = [];
        foreach ($machinesData as $mData) {
            $components = $mData['components'];
            unset($mData['components']);
            $machine = Machine::updateOrCreate(['code' => $mData['code']], $mData);
            $machines[$machine->code] = $machine;

            foreach ($components as $cData) {
                $comp = MachineComponent::updateOrCreate(
                    ['code' => $cData['code']],
                    array_merge($cData, [
                        'machine_id' => $machine->id,
                        'last_inspected_at' => now()->subDays(rand(5, 40))->toDateString(),
                    ])
                );
                $componentsByCode[$comp->code] = $comp;
            }
        }

        // 3. Data Master Sparepart
        $sparepartsData = [
            ['code' => 'SP-BRG-6312', 'name' => 'Deep Groove Ball Bearing SKF 6312-2Z', 'category' => 'Bearing', 'unit' => 'pcs', 'stock' => 14, 'min_stock' => 6, 'unit_price' => 850000, 'location_rack' => 'Rak A-01', 'supplier' => 'PT SKF Industrial Indonesia'],
            ['code' => 'SP-SEL-MG12', 'name' => 'Mechanical Carbon Seal Burgmann MG12', 'category' => 'Seal & Gasket', 'unit' => 'set', 'stock' => 3, 'min_stock' => 5, 'unit_price' => 2450000, 'location_rack' => 'Rak A-04', 'supplier' => 'PT EagleBurgmann Nusantara'],
            ['code' => 'SP-OIL-ISO68', 'name' => 'Oli Kompresor Sintetis ISO VG 68 (20L)', 'category' => 'Pelumas', 'unit' => 'pail', 'stock' => 18, 'min_stock' => 8, 'unit_price' => 1650000, 'location_rack' => 'Gudang Oli B-02', 'supplier' => 'PT Shell Lubricants ID'],
            ['code' => 'SP-FLT-AIR01', 'name' => 'Air Intake Filter Cartridge Atlas Copco', 'category' => 'Filter', 'unit' => 'pcs', 'stock' => 9, 'min_stock' => 4, 'unit_price' => 1120000, 'location_rack' => 'Rak B-07', 'supplier' => 'PT Atlas Copco Nusantara'],
            ['code' => 'SP-GSK-SPR01', 'name' => 'Spiral Wound Gasket 6" ANSI 300', 'category' => 'Seal & Gasket', 'unit' => 'pcs', 'stock' => 25, 'min_stock' => 10, 'unit_price' => 275000, 'location_rack' => 'Rak A-06', 'supplier' => 'PT Klinger Indonesia'],
            ['code' => 'SP-HYD-PK250', 'name' => 'Hydraulic Cylinder Seal Kit Parker 250mm', 'category' => 'Seal & Gasket', 'unit' => 'set', 'stock' => 2, 'min_stock' => 4, 'unit_price' => 3800000, 'location_rack' => 'Rak C-01', 'supplier' => 'PT Parker Hannifin ID'],
            ['code' => 'SP-BLT-V85', 'name' => 'V-Belt Heavy Duty Gates B-85', 'category' => 'Transmisi', 'unit' => 'pcs', 'stock' => 16, 'min_stock' => 6, 'unit_price' => 185000, 'location_rack' => 'Rak C-05', 'supplier' => 'PT Gates Power Transmission'],
            ['code' => 'SP-OIL-HYD46', 'name' => 'Hydraulic Oil Tellus S2 MX 46 (20L)', 'category' => 'Pelumas', 'unit' => 'pail', 'stock' => 12, 'min_stock' => 6, 'unit_price' => 1350000, 'location_rack' => 'Gudang Oli B-03', 'supplier' => 'PT Shell Lubricants ID'],
            ['code' => 'SP-SNS-VIB02', 'name' => 'Vibration Accelerometer Sensor 4-20mA', 'category' => 'Elektrikal', 'unit' => 'pcs', 'stock' => 4, 'min_stock' => 4, 'unit_price' => 4250000, 'location_rack' => 'Rak D-02', 'supplier' => 'PT SKF Condition Monitoring'],
            ['code' => 'SP-BLT-M16', 'name' => 'High-Tensile Flange Bolt M16x80 Grade 10.9', 'category' => 'Fastener', 'unit' => 'set', 'stock' => 40, 'min_stock' => 15, 'unit_price' => 95000, 'location_rack' => 'Rak E-01', 'supplier' => 'PT Karya Baut Industri'],
        ];

        $spareparts = [];
        foreach ($sparepartsData as $spData) {
            $sp = Sparepart::updateOrCreate(['code' => $spData['code']], $spData);
            $spareparts[$sp->code] = $sp;
        }

        // 4. Jadwal Preventive Maintenance Rutin
        $pm1 = PreventiveSchedule::updateOrCreate(
            ['schedule_code' => 'PM-2026-001'],
            [
                'machine_id' => $machines['MCH-PMP-03']->id,
                'title' => 'Inspeksi Vibrasi, Seal & Pelumasan Pompa Boiler',
                'description' => 'Pemeriksaan kebocoran mechanical seal, level pelumas bearing, dan pengukuran vibrasi arah aksial/radial.',
                'frequency' => 'monthly',
                'interval_days' => 30,
                'next_due_date' => now()->addDays(4)->toDateString(),
                'last_performed_date' => now()->subDays(26)->toDateString(),
                'assigned_technician_id' => $tek1->id,
                'checklist_template' => [
                    'Pastikan isolasi LOTO & tekanan jalur nol sebelum inspeksi',
                    'Periksa kebocoran pada mechanical seal & flange',
                    'Ukur vibrasi bearing DE & NDE (< 4.5 mm/s)',
                    'Periksa kekencangan baut baseplate & alignment kopling',
                    'Cek level dan kejernihan oli pelumas rumah bearing',
                ],
                'estimated_duration_hours' => 4,
                'estimated_cost' => 3200000,
                'is_active' => true,
                'created_by' => $admin->id,
            ]
        );

        $pm2 = PreventiveSchedule::updateOrCreate(
            ['schedule_code' => 'PM-2026-002'],
            [
                'machine_id' => $machines['MCH-CNV-04']->id,
                'title' => 'Pengecekan Tension Belt & Oli Gearbox Conveyor',
                'description' => 'Pengecekan kelurusan belt tracking, keausan roller, suhu gearbox, dan penambahan pelumas.',
                'frequency' => 'biweekly',
                'interval_days' => 14,
                'next_due_date' => now()->addDays(2)->toDateString(),
                'last_performed_date' => now()->subDays(12)->toDateString(),
                'assigned_technician_id' => $tek3->id,
                'checklist_template' => [
                    'Inspeksi kondisi permukaan belt dari sobekan/retak',
                    'Periksa keselarasan tracking belt pada head & tail pulley',
                    'Ukur temperatur housing gearbox (< 75°C)',
                    'Cek suara abnormal pada bearing idler roller',
                ],
                'estimated_duration_hours' => 2.5,
                'estimated_cost' => 1150000,
                'is_active' => true,
                'created_by' => $admin->id,
            ]
        );

        $pm3 = PreventiveSchedule::updateOrCreate(
            ['schedule_code' => 'PM-2026-003'],
            [
                'machine_id' => $machines['MCH-GEN-05']->id,
                'title' => 'Uji Beban (Load Test) & Cek Sistem Bahan Bakar Genset',
                'description' => 'Pengujian running tanpa beban 30 menit, cek tegangan baterai starter, coolant, dan filter solar.',
                'frequency' => 'weekly',
                'interval_days' => 7,
                'next_due_date' => now()->subDays(1)->toDateString(), // Overdue untuk highlight dashboard!
                'last_performed_date' => now()->subDays(8)->toDateString(),
                'assigned_technician_id' => $tek2->id,
                'checklist_template' => [
                    'Periksa tegangan baterai starter (>= 24.5V DC)',
                    'Cek level air radiator/coolant & oli mesin',
                    'Uji start otomatis & pantau stabilitas frekuensi 50 Hz',
                    'Periksa panel ATS & indikator alarm AVR',
                ],
                'estimated_duration_hours' => 1.5,
                'estimated_cost' => 750000,
                'is_active' => true,
                'created_by' => $admin->id,
            ]
        );

        $pm4 = PreventiveSchedule::updateOrCreate(
            ['schedule_code' => 'PM-2026-004'],
            [
                'machine_id' => $machines['MCH-TRB-02']->id,
                'title' => 'Kalibrasi Sensor Vibrasi & Governor Turbin Uap',
                'description' => 'Verifikasi pembacaan sensor vibrasi shaft, kalibrasi valve aktuator governor, dan sampling oli turbin.',
                'frequency' => 'quarterly',
                'interval_days' => 90,
                'next_due_date' => now()->addDays(18)->toDateString(),
                'last_performed_date' => now()->subDays(72)->toDateString(),
                'assigned_technician_id' => $tek2->id,
                'checklist_template' => [
                    'Ambil sampel oli turbin untuk uji viskositas & kadar air',
                    'Verifikasi kalibrasi sensor vibrasi aksial & radial',
                    'Uji respons emergency trip overspeed',
                ],
                'estimated_duration_hours' => 6,
                'estimated_cost' => 5400000,
                'is_active' => true,
                'created_by' => $admin->id,
            ]
        );

        // 5. Proyek Overhaul Terjadwal (3 skenario lengkap: In Progress, Pending Approval, Completed)

        // Proyek A: IN PROGRESS (sudah di-approve Manajer, sedang dikerjakan Teknisi)
        $ovh1 = OverhaulProject::updateOrCreate(
            ['project_code' => 'OVH-2026-001'],
            [
                'title' => 'Major Overhaul Kompresor Sentrifugal Unit 1 (18.000 Jam)',
                'machine_id' => $machines['MCH-CMP-01']->id,
                'scope_description' => 'Pembongkaran total casing kompresor, inspeksi NDT rotor & impeller, penggantian main bearing SKF & mechanical carbon seal, pembersihan intercooler, laser alignment, dan performance commissioning.',
                'target_start_date' => now()->subDays(5)->toDateString(),
                'target_end_date' => now()->addDays(7)->toDateString(),
                'actual_start_date' => now()->subDays(5)->toDateString(),
                'estimated_budget' => 38500000,
                'actual_cost' => 0,
                'progress_percent' => 60,
                'status' => 'in_progress',
                'priority' => 'critical',
                'created_by' => $admin->id,
                'approved_by' => $manajer->id,
                'approved_at' => now()->subDays(7),
                'approval_notes' => 'Disetujui sesuai estimasi RAB. Pastikan koordinasi shutdown dengan produksi Plant A.',
            ]
        );
        $ovh1->technicians()->sync([
            $tek1->id => ['role_in_project' => 'Lead Mekanik Overhaul', 'target_hours' => 48],
            $tek2->id => ['role_in_project' => 'Teknisi Instrumentasi & Sensor', 'target_hours' => 24],
        ]);

        $woOvh1 = WorkOrder::updateOrCreate(
            ['wo_number' => 'WO-2026-0001'],
            [
                'title' => 'Eksekusi Major Overhaul Kompresor Sentrifugal Unit 1',
                'type' => 'overhaul',
                'machine_id' => $machines['MCH-CMP-01']->id,
                'overhaul_project_id' => $ovh1->id,
                'assigned_technician_id' => $tek1->id,
                'priority' => 'critical',
                'description' => 'Work Order utama untuk pelaksanaan seluruh tahapan Major Overhaul Kompresor Sentrifugal Unit 1.',
                'checklist_template' => [
                    'Isolasi sumber listrik (LOTO) & depressurize pipa udara',
                    'Pengukuran clearance bearing & runout shaft rotor',
                    'Pembersihan & pressure test intercooler tube bundle',
                    'Pemasangan bearing SKF 6312 & mechanical seal baru',
                    'Laser shaft alignment dalam toleransi <= 0.05 mm',
                    'Uji jalan (commissioning) 4 jam & rekam vibrasi akhir',
                ],
                'target_start_date' => now()->subDays(5)->toDateString(),
                'target_end_date' => now()->addDays(7)->toDateString(),
                'started_at' => now()->subDays(5),
                'progress_percent' => 60,
                'status' => 'in_progress',
                'estimated_cost' => 38500000,
                'labor_cost' => 6500000,
                'created_by' => $admin->id,
            ]
        );

        $stagesOvh1 = [
            ['order' => 1, 'name' => 'Persiapan Area, LOTO & Isolasi Energi', 'status' => 'completed', 'progress' => 100, 'done' => now()->subDays(4)],
            ['order' => 2, 'name' => 'Pembongkaran (Disassembly) Unit Mesin', 'status' => 'completed', 'progress' => 100, 'done' => now()->subDays(3)],
            ['order' => 3, 'name' => 'Inspeksi Komponen, NDT & Penggantian Sparepart', 'status' => 'completed', 'progress' => 100, 'done' => now()->subDays(1)],
            ['order' => 4, 'name' => 'Perakitan Ulang (Reassembly) & Laser Alignment', 'status' => 'in_progress', 'progress' => 0, 'done' => null],
            ['order' => 5, 'name' => 'Uji Coba (Commissioning), Kalibrasi & Handover', 'status' => 'pending', 'progress' => 0, 'done' => null],
        ];
        $createdStagesOvh1 = [];
        foreach ($stagesOvh1 as $st) {
            $createdStagesOvh1[$st['order']] = WorkOrderStage::updateOrCreate(
                ['work_order_id' => $woOvh1->id, 'stage_order' => $st['order']],
                [
                    'name' => $st['name'],
                    'status' => $st['status'],
                    'progress_percent' => $st['progress'],
                    'completed_at' => $st['done'],
                ]
            );
        }

        // Progress updates + checklist + bukti foto + 1 temuan kerusakan tambahan (insidental)
        $pu1 = ProgressUpdate::updateOrCreate(
            ['work_order_id' => $woOvh1->id, 'work_order_stage_id' => $createdStagesOvh1[2]->id],
            [
                'user_id' => $tek1->id,
                'stage_name' => $createdStagesOvh1[2]->name,
                'progress_percent' => 100,
                'notes' => 'Casing atas kompresor telah dibuka. Rotor dan impeller stage 1 & 2 diangkat menggunakan overhead crane dalam kondisi aman.',
                'evidence_photo_path' => 'evidence/sample-disassembly.svg',
                'checklist_results' => [
                    ['item' => 'Isolasi sumber listrik (LOTO) & depressurize pipa udara', 'status' => 'ok', 'note' => 'Terverifikasi oleh HSE'],
                    ['item' => 'Pengukuran clearance bearing & runout shaft rotor', 'status' => 'ok', 'note' => 'Runout 0.02 mm (masuk spesifikasi)'],
                    ['item' => 'Pembersihan & pressure test intercooler tube bundle', 'status' => 'na', 'note' => 'Dilanjutkan di tahap 3'],
                ],
                'logged_at' => now()->subDays(3),
            ]
        );

        $pu2 = ProgressUpdate::updateOrCreate(
            ['work_order_id' => $woOvh1->id, 'work_order_stage_id' => $createdStagesOvh1[3]->id],
            [
                'user_id' => $tek1->id,
                'stage_name' => $createdStagesOvh1[3]->name,
                'progress_percent' => 100,
                'notes' => 'Bearing SKF 6312 & mechanical carbon seal telah diganti. Intercooler sudah dibersihkan dan lolos uji hidrostatik 10 bar.',
                'evidence_photo_path' => 'evidence/sample-inspection.svg',
                'checklist_results' => [
                    ['item' => 'Pembersihan & pressure test intercooler tube bundle', 'status' => 'ok', 'note' => 'Tidak ada kebocoran pada 10 bar'],
                    ['item' => 'Pemasangan bearing SKF 6312 & mechanical seal baru', 'status' => 'ok', 'note' => 'Terpasang menggunakan induction heater'],
                    ['item' => 'Pemeriksaan kondisi housing bearing drive-end', 'status' => 'ng', 'note' => 'Ditemukan skor goresan halus — dilaporkan sebagai temuan insidental'],
                ],
                'logged_at' => now()->subDays(1),
            ]
        );

        IncidentalFinding::updateOrCreate(
            ['work_order_id' => $woOvh1->id, 'title' => 'Aus Ringan & Goresan Halus pada Housing Bearing Drive-End'],
            [
                'progress_update_id' => $pu2->id,
                'machine_component_id' => $componentsByCode['CMP01-BRG']->id,
                'reported_by' => $tek1->id,
                'severity' => 'major',
                'description' => 'Saat pembongkaran bearing lama, ditemukan goresan melingkar sedalam ±0.15 mm pada dudukan housing bearing sisi drive akibat degradasi pelumas sebelumnya.',
                'recommended_action' => 'Lakukan metalizing / honing presisi pada housing bearing dan penggantian sensor vibrasi untuk pemantauan ketat pasca-overhaul.',
                'estimated_additional_cost' => 4850000,
                'photo_path' => 'evidence/sample-finding.svg',
                'status' => 'reported',
            ]
        );

        // Sparepart Usages untuk WO Overhaul 1
        if (SparepartUsage::where('work_order_id', $woOvh1->id)->count() === 0) {
            SparepartUsage::create([
                'work_order_id' => $woOvh1->id,
                'sparepart_id' => $spareparts['SP-BRG-6312']->id,
                'recorded_by' => $tek1->id,
                'quantity' => 2,
                'unit_price' => 850000,
                'additional_cost' => 250000,
                'subtotal' => (2 * 850000) + 250000,
                'usage_date' => now()->subDays(2)->toDateString(),
                'notes' => 'Penggantian bearing utama sisi DE dan NDE + grease khusus high-speed.',
            ]);
            SparepartUsage::create([
                'work_order_id' => $woOvh1->id,
                'sparepart_id' => $spareparts['SP-SEL-MG12']->id,
                'recorded_by' => $tek1->id,
                'quantity' => 1,
                'unit_price' => 2450000,
                'additional_cost' => 0,
                'subtotal' => 2450000,
                'usage_date' => now()->subDays(1)->toDateString(),
                'notes' => 'Penggantian mechanical carbon seal utama.',
            ]);
            SparepartUsage::create([
                'work_order_id' => $woOvh1->id,
                'sparepart_id' => $spareparts['SP-OIL-ISO68']->id,
                'recorded_by' => $tek1->id,
                'quantity' => 3,
                'unit_price' => 1650000,
                'additional_cost' => 0,
                'subtotal' => 3 * 1650000,
                'usage_date' => now()->subDays(1)->toDateString(),
                'notes' => 'Flushing dan pengisian ulang oli sintetis kompresor 60 liter.',
            ]);
        }
        $woOvh1->recalculateCosts();
        $woOvh1->recalculateProgressFromStages();

        // Proyek B: PENDING APPROVAL (Menunggu Approval Manajer Operasional!)
        $ovh2 = OverhaulProject::updateOrCreate(
            ['project_code' => 'OVH-2026-002'],
            [
                'title' => 'Scheduled Major Overhaul Steam Turbine Generator 5MW',
                'machine_id' => $machines['MCH-TRB-02']->id,
                'scope_description' => 'Inspeksi penuh bilah rotor turbin (boroscope & dye penetrant), overhaul katup governor Woodward, balancing dinamis rotor, penggantian jurnal bearing, dan uji sinkronisasi generator 5MW.',
                'target_start_date' => now()->addDays(12)->toDateString(),
                'target_end_date' => now()->addDays(26)->toDateString(),
                'estimated_budget' => 125000000,
                'actual_cost' => 0,
                'progress_percent' => 0,
                'status' => 'pending_approval',
                'priority' => 'critical',
                'created_by' => $admin->id,
            ]
        );
        $ovh2->technicians()->sync([
            $tek1->id => ['role_in_project' => 'Lead Turbin Specialist', 'target_hours' => 80],
            $tek2->id => ['role_in_project' => 'Teknisi Governor & AVR', 'target_hours' => 60],
            $tek3->id => ['role_in_project' => 'Teknisi Piping & Flange', 'target_hours' => 48],
        ]);

        $woOvh2 = WorkOrder::updateOrCreate(
            ['wo_number' => 'WO-2026-0002'],
            [
                'title' => 'Eksekusi Overhaul Steam Turbine Generator 5MW',
                'type' => 'overhaul',
                'machine_id' => $machines['MCH-TRB-02']->id,
                'overhaul_project_id' => $ovh2->id,
                'assigned_technician_id' => $tek1->id,
                'priority' => 'critical',
                'description' => 'Work order overhaul turbin uap 5MW menunggu persetujuan anggaran & jadwal dari Manajer Operasional.',
                'checklist_template' => [
                    'Cooling down turbin & LOTO steam inlet valve',
                    'Uji NDT dye penetrant seluruh rotor blades',
                    'Kalibrasi aktuator governor & trip overspeed',
                    'Dynamic balancing rotor & alignment generator',
                    'Uji beban bertahap 25%, 50%, 75%, 100%',
                ],
                'target_start_date' => now()->addDays(12)->toDateString(),
                'target_end_date' => now()->addDays(26)->toDateString(),
                'progress_percent' => 0,
                'status' => 'pending_approval',
                'estimated_cost' => 125000000,
                'labor_cost' => 25000000,
                'created_by' => $admin->id,
            ]
        );
        foreach (WorkOrder::defaultOverhaulStages() as $idx => $name) {
            WorkOrderStage::updateOrCreate(
                ['work_order_id' => $woOvh2->id, 'stage_order' => $idx + 1],
                ['name' => $name, 'status' => 'pending', 'progress_percent' => 0]
            );
        }

        // Proyek C: WAITING VERIFICATION (100% dikerjakan teknisi, siap Closing WO oleh Admin!)
        $woPmVerify = WorkOrder::updateOrCreate(
            ['wo_number' => 'WO-2026-0003'],
            [
                'title' => 'Preventive Maintenance & Penggantian Seal Boiler Feed Pump #3',
                'type' => 'preventive',
                'machine_id' => $machines['MCH-PMP-03']->id,
                'preventive_schedule_id' => $pm1->id,
                'assigned_technician_id' => $tek1->id,
                'priority' => 'high',
                'description' => 'Pelaksanaan PM bulanan beserta penggantian gasket dan inspeksi vibrasi pompa boiler.',
                'checklist_template' => $pm1->checklist_template,
                'target_start_date' => now()->subDays(2)->toDateString(),
                'target_end_date' => now()->toDateString(),
                'started_at' => now()->subDays(2),
                'completed_at' => now()->subHours(4),
                'progress_percent' => 100,
                'status' => 'waiting_verification',
                'estimated_cost' => 3200000,
                'labor_cost' => 850000,
                'created_by' => $admin->id,
            ]
        );

        foreach (WorkOrder::defaultPreventiveStages() as $idx => $name) {
            WorkOrderStage::updateOrCreate(
                ['work_order_id' => $woPmVerify->id, 'stage_order' => $idx + 1],
                ['name' => $name, 'status' => 'completed', 'progress_percent' => 100, 'completed_at' => now()->subHours(4)]
            );
        }

        ProgressUpdate::updateOrCreate(
            ['work_order_id' => $woPmVerify->id, 'stage_name' => 'Pengukuran Parameter & Pengujian Operasi'],
            [
                'work_order_stage_id' => $woPmVerify->stages()->where('stage_order', 3)->value('id'),
                'user_id' => $tek1->id,
                'progress_percent' => 100,
                'notes' => 'Semua pekerjaan PM selesai. Pengujian operasi selama 2 jam menunjukkan vibrasi 1.8 mm/s (sangat baik) dan nol kebocoran pada seal.',
                'evidence_photo_path' => 'evidence/sample-commissioning.svg',
                'checklist_results' => [
                    ['item' => 'Pastikan isolasi LOTO & tekanan jalur nol sebelum inspeksi', 'status' => 'ok', 'note' => 'Sesuai SOP'],
                    ['item' => 'Periksa kebocoran pada mechanical seal & flange', 'status' => 'ok', 'note' => 'Kering, tidak ada rembesan'],
                    ['item' => 'Ukur vibrasi bearing DE & NDE (< 4.5 mm/s)', 'status' => 'ok', 'note' => 'DE: 1.8 mm/s, NDE: 1.5 mm/s'],
                    ['item' => 'Periksa kekencangan baut baseplate & alignment kopling', 'status' => 'ok', 'note' => 'Torsi sesuai standar'],
                    ['item' => 'Cek level dan kejernihan oli pelumas rumah bearing', 'status' => 'ok', 'note' => 'Level full, jernih'],
                ],
                'logged_at' => now()->subHours(4),
            ]
        );

        if (SparepartUsage::where('work_order_id', $woPmVerify->id)->count() === 0) {
            SparepartUsage::create([
                'work_order_id' => $woPmVerify->id,
                'sparepart_id' => $spareparts['SP-GSK-SPR01']->id,
                'recorded_by' => $tek1->id,
                'quantity' => 2,
                'unit_price' => 275000,
                'additional_cost' => 150000,
                'subtotal' => (2 * 275000) + 150000,
                'usage_date' => now()->subDay()->toDateString(),
                'notes' => 'Penggantian spiral wound gasket flange suction & discharge.',
            ]);
            SparepartUsage::create([
                'work_order_id' => $woPmVerify->id,
                'sparepart_id' => $spareparts['SP-BLT-M16']->id,
                'recorded_by' => $tek1->id,
                'quantity' => 4,
                'unit_price' => 95000,
                'additional_cost' => 0,
                'subtotal' => 4 * 95000,
                'usage_date' => now()->subDay()->toDateString(),
                'notes' => 'Penggantian baut flange korosif.',
            ]);
        }
        $woPmVerify->recalculateCosts();

        // Proyek D: COMPLETED Overhaul (untuk histori laporan PDF/Excel)
        $ovh3 = OverhaulProject::updateOrCreate(
            ['project_code' => 'OVH-2026-000'],
            [
                'title' => 'Overhaul Gearbox & Penggantian Belt Conveyor Line 2',
                'machine_id' => $machines['MCH-CNV-04']->id,
                'scope_description' => 'Overhaul menyeluruh gearbox helical SEW R97, penggantian bearing & V-belt, serta kalibrasi tracking belt conveyor.',
                'target_start_date' => now()->subDays(32)->toDateString(),
                'target_end_date' => now()->subDays(25)->toDateString(),
                'actual_start_date' => now()->subDays(32)->toDateString(),
                'actual_end_date' => now()->subDays(26)->toDateString(),
                'estimated_budget' => 14000000,
                'actual_cost' => 0,
                'progress_percent' => 100,
                'status' => 'completed',
                'priority' => 'normal',
                'created_by' => $admin->id,
                'approved_by' => $manajer->id,
                'approved_at' => now()->subDays(35),
                'approval_notes' => 'Approved. Selesaikan sebelum target pengiriman produksi bulan ini.',
            ]
        );
        $ovh3->technicians()->sync([
            $tek3->id => ['role_in_project' => 'Lead Mekanik Conveyor', 'target_hours' => 32],
            $tek1->id => ['role_in_project' => 'Support Alignment', 'target_hours' => 12],
        ]);

        $woOvh3 = WorkOrder::updateOrCreate(
            ['wo_number' => 'WO-2026-0000'],
            [
                'title' => 'Eksekusi Overhaul Gearbox & Belt Conveyor Line 2',
                'type' => 'overhaul',
                'machine_id' => $machines['MCH-CNV-04']->id,
                'overhaul_project_id' => $ovh3->id,
                'assigned_technician_id' => $tek3->id,
                'priority' => 'normal',
                'description' => 'Overhaul gearbox dan penggantian komponen transmisi conveyor Line 2.',
                'checklist_template' => [
                    'Isolasi motor penggerak & LOTO',
                    'Pembongkaran & pembersihan roda gigi gearbox',
                    'Penggantian bearing, V-belt & pelumas gear',
                    'Uji beban operasional conveyor selama 3 jam',
                ],
                'target_start_date' => now()->subDays(32)->toDateString(),
                'target_end_date' => now()->subDays(25)->toDateString(),
                'started_at' => now()->subDays(32),
                'completed_at' => now()->subDays(26),
                'progress_percent' => 100,
                'status' => 'closed',
                'estimated_cost' => 14000000,
                'labor_cost' => 3500000,
                'created_by' => $admin->id,
                'verified_by' => $admin->id,
                'verified_at' => now()->subDays(25),
                'verification_status' => 'approved',
                'verification_notes' => 'Seluruh parameter operasional normal, bukti foto dan checklist lengkap. WO ditutup.',
            ]
        );
        foreach (WorkOrder::defaultOverhaulStages() as $idx => $name) {
            WorkOrderStage::updateOrCreate(
                ['work_order_id' => $woOvh3->id, 'stage_order' => $idx + 1],
                ['name' => $name, 'status' => 'completed', 'progress_percent' => 100, 'completed_at' => now()->subDays(26)]
            );
        }
        if (SparepartUsage::where('work_order_id', $woOvh3->id)->count() === 0) {
            SparepartUsage::create([
                'work_order_id' => $woOvh3->id,
                'sparepart_id' => $spareparts['SP-BLT-V85']->id,
                'recorded_by' => $tek3->id,
                'quantity' => 6,
                'unit_price' => 185000,
                'additional_cost' => 0,
                'subtotal' => 6 * 185000,
                'usage_date' => now()->subDays(28)->toDateString(),
                'notes' => 'Penggantian 1 set V-Belt penggerak utama.',
            ]);
            SparepartUsage::create([
                'work_order_id' => $woOvh3->id,
                'sparepart_id' => $spareparts['SP-BRG-6312']->id,
                'recorded_by' => $tek3->id,
                'quantity' => 4,
                'unit_price' => 850000,
                'additional_cost' => 450000,
                'subtotal' => (4 * 850000) + 450000,
                'usage_date' => now()->subDays(27)->toDateString(),
                'notes' => 'Penggantian bearing gearbox input/output + oli gear.',
            ]);
        }
        $woOvh3->recalculateCosts();

        // WO Corrective untuk Hydraulic Press Breakdown (Scheduled -> siap dikerjakan Teknisi!)
        $woHyd = WorkOrder::updateOrCreate(
            ['wo_number' => 'WO-2026-0004'],
            [
                'title' => 'Perbaikan Darurat Seal Silinder Utama Hydraulic Press 500T',
                'type' => 'corrective',
                'machine_id' => $machines['MCH-HYD-06']->id,
                'assigned_technician_id' => $tek1->id,
                'priority' => 'critical',
                'description' => 'Penggantian seal kit silinder hidrolik 250mm akibat kebocoran internal dan penurunan tekanan kerja.',
                'checklist_template' => [
                    'Turunkan ram press ke posisi aman & depresurisasi sistem hidrolik',
                    'Bongkar gland nut silinder utama & inspeksi permukaan chrome rod',
                    'Pasang Parker PolyPak seal kit baru & flushing oli hidrolik',
                    'Uji tekanan kerja bertahap hingga 250 bar tanpa kebocoran',
                ],
                'target_start_date' => now()->toDateString(),
                'target_end_date' => now()->addDays(2)->toDateString(),
                'progress_percent' => 0,
                'status' => 'scheduled',
                'estimated_cost' => 8500000,
                'labor_cost' => 1500000,
                'created_by' => $admin->id,
            ]
        );
        foreach (WorkOrder::defaultPreventiveStages() as $idx => $name) {
            WorkOrderStage::updateOrCreate(
                ['work_order_id' => $woHyd->id, 'stage_order' => $idx + 1],
                ['name' => $name, 'status' => 'pending', 'progress_percent' => 0]
            );
        }
        $woHyd->recalculateCosts();
    }

    private function seedSampleEvidenceImages(): void
    {
        $samples = [
            'evidence/sample-disassembly.svg' => [
                'title' => 'BUKTI FOTO: DISASSEMBLY KOMPRESOR UNIT 1',
                'subtitle' => 'Tahap 2 — Pengangkatan Rotor & Impeller (LOTO Verified)',
                'bg' => '#0f172a',
                'accent' => '#38bdf8',
                'badge' => 'TAHAP 2 • 100% SELESAI',
            ],
            'evidence/sample-inspection.svg' => [
                'title' => 'BUKTI FOTO: INSPEKSI & PENGGANTIAN BEARING',
                'subtitle' => 'Tahap 3 — Instalasi SKF 6312 & Mechanical Seal Baru',
                'bg' => '#1e1b4b',
                'accent' => '#818cf8',
                'badge' => 'TAHAP 3 • 100% SELESAI',
            ],
            'evidence/sample-finding.svg' => [
                'title' => 'FOTO TEMUAN INSIDENTAL: HOUSING BEARING DE',
                'subtitle' => 'Goresan Melingkar ±0.15 mm — Severity: MAJOR',
                'bg' => '#450a0a',
                'accent' => '#fb7185',
                'badge' => 'TEMUAN KERUSAKAN TAMBAHAN',
            ],
            'evidence/sample-commissioning.svg' => [
                'title' => 'BUKTI FOTO: COMMISSIONING BOILER PUMP #3',
                'subtitle' => 'Vibrasi 1.8 mm/s • Tekanan Stabil • Nol Kebocoran',
                'bg' => '#064e3b',
                'accent' => '#34d399',
                'badge' => 'SIAP VERIFIKASI CLOSING WO',
            ],
        ];

        foreach ($samples as $path => $meta) {
            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="450" viewBox="0 0 800 450">
  <defs>
    <linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$meta['bg']}" />
      <stop offset="100%" stop-color="#1e293b" />
    </linearGradient>
    <pattern id="grid" width="32" height="32" patternUnits="userSpaceOnUse">
      <path d="M 32 0 L 0 0 0 32" fill="none" stroke="rgba(255,255,255,0.06)" stroke-width="1"/>
    </pattern>
  </defs>
  <rect width="800" height="450" fill="url(#g)" />
  <rect width="800" height="450" fill="url(#grid)" />
  <rect x="40" y="40" width="720" height="370" rx="16" fill="none" stroke="{$meta['accent']}" stroke-opacity="0.45" stroke-width="2"/>
  <rect x="70" y="72" width="260" height="34" rx="17" fill="{$meta['accent']}" fill-opacity="0.2" stroke="{$meta['accent']}" stroke-width="1"/>
  <text x="200" y="94" text-anchor="middle" fill="{$meta['accent']}" font-family="Segoe UI, Arial, sans-serif" font-size="13" font-weight="700">{$meta['badge']}</text>
  <circle cx="400" cy="210" r="64" fill="none" stroke="{$meta['accent']}" stroke-width="6" stroke-dasharray="14 8"/>
  <circle cx="400" cy="210" r="34" fill="{$meta['accent']}" fill-opacity="0.22" stroke="{$meta['accent']}" stroke-width="3"/>
  <circle cx="400" cy="210" r="10" fill="{$meta['accent']}"/>
  <text x="400" y="322" text-anchor="middle" fill="#f8fafc" font-family="Segoe UI, Arial, sans-serif" font-size="22" font-weight="700">{$meta['title']}</text>
  <text x="400" y="354" text-anchor="middle" fill="#cbd5e1" font-family="Segoe UI, Arial, sans-serif" font-size="15">{$meta['subtitle']}</text>
  <text x="740" y="395" text-anchor="end" fill="#94a3b8" font-family="Consolas, monospace" font-size="12">OverhaulOps CMMS • Dokumentasi Lapangan</text>
</svg>
SVG;
            Storage::disk('public')->put($path, $svg);
        }
    }
}
