<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'category' => 'Measuring Tools',
                'name' => 'Sylvac Digital Micrometer S_Mike PRO Cylindrical Ø6.5 Smart',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Measuring Tools',
                'name' => 'BENKWELL Smart Level ML200 Digital Level',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Measuring Tools',
                'name' => 'Sylvac Measuring Stand for Digital Indicator',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Force Measurement',
                'name' => 'Mark-10 Series 7 Professional Digital Force Gauges',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Optical Measurement',
                'name' => 'Sylvac Optical Measurement Scan S145',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Drilling Machines',
                'name' => 'Rotabroach Magnetic Drill Element 40',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Drilling Machines',
                'name' => 'Rotabroach Magnetic Drill Element 50',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Cutting Tools',
                'name' => 'WIDIA Vision Plus™ 7050',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Cutting Tools',
                'name' => 'WIDIA Solid Carbide End Mills AluSurf™ 5103',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Cutting Tools',
                'name' => 'Yamacut Tungsten Carbide Rotary Burr',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Cutting Tools',
                'name' => 'Yamacut Bi-Metal Bandsaw Blade M51 Ultra',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Cutting Tools',
                'name' => 'KINKELDER Saw Blade KINS\' GREEN Universal',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Microscopes',
                'name' => 'Digital Microscope Dino-Lite AM62918MZT',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Microscopes',
                'name' => 'Euromex iScope Series Brightfield Microscope',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Polishing Tools',
                'name' => 'Koyo-Sha Bias Sisal Buff Disc',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Coating Measurement',
                'name' => 'DeFelsko Coating Thickness Gauge PosiTector 6000',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Thickness Measurement',
                'name' => 'DeFelsko Ultrasonic Thickness Gauge PosiTector UTG',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Hardness Testing',
                'name' => 'BENKWELL LHRS-150 Digital Rockwell Hardness Tester',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Grinding & Polishing',
                'name' => 'TROJAN Alpha-108 Single Disc Grinder & Polisher',
                'description' => null,
                'status' => 'active',
            ],
            [
                'category' => 'Lathe Machines',
                'name' => 'Chester Chieftain Lathe Machine',
                'description' => null,
                'status' => 'active',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
