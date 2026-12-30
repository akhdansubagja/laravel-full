<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\Category;
use Illuminate\Database\Seeder;

class PanelVaultSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['code' => 'SRV', 'name' => 'Server & Komputasi', 'description' => 'Unit server rack, mini PC, dan workstation produksi'],
            ['code' => 'NET', 'name' => 'Jaringan & Keamanan', 'description' => 'Router, switch managed, firewall, dan access point'],
            ['code' => 'LPT', 'name' => 'Laptop & Perangkat Kerja', 'description' => 'Laptop operasional tim developer dan sysadmin'],
            ['code' => 'STG', 'name' => 'Penyimpanan & Backup', 'description' => 'NAS, enclosure RAID, dan disk cadangan enterprise'],
            ['code' => 'PWR', 'name' => 'Daya & Kelistrikan', 'description' => 'UPS, PDU rackmount, dan stabilizer ruang server'],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $model = Category::firstOrCreate(
                ['code' => $cat['code']],
                ['name' => $cat['name'], 'description' => $cat['description']]
            );
            $categoryMap[$cat['code']] = $model->id;
        }

        if (Asset::count() === 0) {
            $assets = [
                ['SRV', 'AST-SRV-001', 'Rack Server Dell PowerEdge R640', 'Dell', 'DL-R640-9821A', 'Rack A - U01', 'Raka Pratama', 2, 32500000, '2025-03-14', 'aktif', 'Node utama klaster hosting & virtualisasi KVM.'],
                ['SRV', 'AST-SRV-002', 'Mini Server Intel NUC 13 Pro', 'Intel', 'NUC13-4410C', 'Rack A - Shelf 1', 'Dina Marlina', 3, 11800000, '2025-06-20', 'aktif', 'Digunakan untuk staging aplikasi dan worker CI/CD.'],
                ['SRV', 'AST-SRV-003', 'Workstation Build Server Ryzen 9', 'Custom AM5', 'WS-R9-2024X', 'Ruang Ops', 'Budi Santoso', 1, 24500000, '2024-11-02', 'maintenance', 'Sedang upgrade pendingin dan pembersihan pasta termal.'],
                ['NET', 'AST-NET-001', 'Router Core MikroTik CCR2004', 'MikroTik', 'MT-CCR2004-771', 'Rack A - U04', 'Raka Pratama', 1, 9750000, '2025-01-18', 'aktif', 'Gateway utama BGP dan manajemen VLAN hosting.'],
                ['NET', 'AST-NET-002', 'Managed Switch 24-Port PoE+', 'Ubiquiti', 'UB-USW24-5591', 'Rack A - U05', 'Raka Pratama', 2, 6200000, '2025-02-09', 'aktif', 'Distribusi port rack server dan access point lantai 2.'],
                ['NET', 'AST-NET-003', 'Firewall Appliance FortiGate 60F', 'Fortinet', 'FG-60F-3302K', 'Rack A - U03', 'Siti Rahma', 1, 14900000, '2024-09-25', 'aktif', 'Inspeksi trafik dan VPN akses administrator.'],
                ['NET', 'AST-NET-004', 'Access Point Wi-Fi 6 Pro', 'Ubiquiti', 'UB-U6P-8812', 'Plafon Ruang Dev', 'Dina Marlina', 4, 2650000, '2025-04-11', 'aktif', 'Jaringan internal kantor dengan isolasi SSID tamu.'],
                ['LPT', 'AST-LPT-001', 'ThinkPad T14 Gen 4 i7 32GB', 'Lenovo', 'LN-T14G4-1102', 'Tim Backend', 'Andi Wijaya', 3, 18900000, '2025-05-03', 'aktif', 'Laptop utama tim backend & DevOps.'],
                ['LPT', 'AST-LPT-002', 'MacBook Air M2 16GB', 'Apple', 'AP-MBA-M2-409', 'Tim Frontend', 'Nadia Putri', 2, 19500000, '2025-07-15', 'aktif', 'Untuk pengujian antarmuka web dan browser lintas OS.'],
                ['LPT', 'AST-LPT-003', 'Dell Latitude 5420', 'Dell', 'DL-5420-6670', 'Gudang IT', 'Budi Santoso', 1, 12400000, '2023-08-19', 'rusak', 'Layar bergaris dan baterai kembung, menunggu persetujuan ganti.'],
                ['STG', 'AST-STG-001', 'NAS Synology RackStation RS822+', 'Synology', 'SY-RS822-2140', 'Rack B - U02', 'Siti Rahma', 1, 21300000, '2025-02-28', 'aktif', 'Penyimpanan backup harian database dan snapshot panel.'],
                ['STG', 'AST-STG-002', 'HDD Enterprise Exos 8TB SATA', 'Seagate', 'SG-EXOS8-9004', 'Rack B - Bay 1-4', 'Siti Rahma', 4, 3450000, '2025-02-28', 'aktif', 'Konfigurasi RAID 10 pada unit NAS backup.'],
                ['PWR', 'AST-PWR-001', 'UPS Online APC Smart-UPS 3000VA', 'APC', 'APC-SMT3K-701', 'Rack A - Bawah', 'Raka Pratama', 1, 16800000, '2024-12-05', 'aktif', 'Cadangan daya penuh 18 menit pada beban puncak.'],
                ['PWR', 'AST-PWR-002', 'Managed PDU 16-Outlet Rackmount', 'APC', 'APC-PDU16-119', 'Rack A - Belakang', 'Budi Santoso', 2, 4150000, '2025-01-10', 'aktif', 'Monitoring konsumsi daya per server secara remote.'],
                ['PWR', 'AST-PWR-003', 'UPS Desktop 1200VA Line Interactive', 'APC', 'APC-BX1200-55', 'Meja Monitoring', 'Dina Marlina', 2, 1950000, '2024-04-22', 'nonaktif', 'Disimpan sebagai unit cadangan sementara.'],
            ];

            foreach ($assets as $row) {
                Asset::firstOrCreate(
                    ['asset_code' => $row[1]],
                    [
                        'category_id' => $categoryMap[$row[0]],
                        'name' => $row[2],
                        'brand' => $row[3],
                        'serial_number' => $row[4],
                        'location' => $row[5],
                        'pic_name' => $row[6],
                        'quantity' => $row[7],
                        'unit_price' => $row[8],
                        'purchase_date' => $row[9],
                        'status' => $row[10],
                        'notes' => $row[11],
                    ]
                );
            }
        }

        if (ActivityLog::count() === 0) {
            ActivityLog::record('SEED', 'system', null, 'Inisialisasi Data', 'Database PanelVault diisi 5 kategori dan 15 aset awal.');
        }
    }
}
