<?php
namespace Database\Seeders;
use App\Models\HotelChain;
use App\Models\Hotel;
use App\Models\PricingPeriod;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierChainSeeder extends Seeder {
    public function run(): void {
        // Suppliers
        $alphastar = Supplier::firstOrCreate(['slug' => 'alphastar'], ['name' => 'Alpha Star Travel', 'color' => '#e74c3c']);
        Supplier::firstOrCreate(['slug' => 'brema'],     ['name' => 'Brema Travel',      'color' => '#27ae60']);
        Supplier::firstOrCreate(['slug' => 'sunandfun'], ['name' => 'Sun & Fun',          'color' => '#f39c12']);

        // Assign all existing pricing to alphastar
        PricingPeriod::whereNull('supplier_id')->update(['supplier_id' => $alphastar->id]);

        // Hotel chains
        $sunrise = HotelChain::firstOrCreate(['name' => 'Sunrise Hotels']);
        $albatros = HotelChain::firstOrCreate(['name' => 'Pickalbatros Hotels']);
        $stella   = HotelChain::firstOrCreate(['name' => 'Stella Hotels']);
        $shams    = HotelChain::firstOrCreate(['name' => 'Shams Hotels']);

        // Assign chains to hotels
        $this->assignChain('Sunrise', $sunrise->id);
        $this->assignChain('Albatros', $albatros->id);
        $this->assignChain('Pickalbatros', $albatros->id);
        $this->assignChain('Stella', $stella->id);
        $this->assignChain('Shams', $shams->id);

        // Add hotel images
        $this->addImages();

        $this->command->info('✅ Suppliers, chains and images seeded');
    }

    private function assignChain(string $keyword, int $chainId): void {
        Hotel::where('name', 'like', "%{$keyword}%")->update(['chain_id' => $chainId]);
    }

    private function addImages(): void {
        $images = [
            'Continental Hotel'        => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=400&h=250&fit=crop',
            'Stella Gardens Resort'    => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=400&h=250&fit=crop',
            'Stella Beach'             => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=400&h=250&fit=crop',
            'Amwaj Beach Club'         => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=400&h=250&fit=crop',
            'Caribbean World Resort'   => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400&h=250&fit=crop',
            'Jasmine Palace'           => 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=400&h=250&fit=crop',
            'Sunny Days'               => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=400&h=250&fit=crop',
            'Royal Lagoons'            => 'https://images.unsplash.com/photo-1563911302283-d2bc129e7570?w=400&h=250&fit=crop',
            'Long Beach'               => 'https://images.unsplash.com/photo-1531088009183-5ff5b7c95f91?w=400&h=250&fit=crop',
            'Moreno'                   => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=250&fit=crop',
        ];

        foreach ($images as $keyword => $url) {
            Hotel::where('name', 'like', "%{$keyword}%")->update(['image_url' => $url]);
        }
    }
}
