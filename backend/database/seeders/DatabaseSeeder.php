<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Category, Product, ProductSize, Coupon};
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        foreach (['admin','staff','customer'] as $role) Role::firstOrCreate(['name'=>$role,'guard_name'=>'web']);

        // Admin
        $admin = User::firstOrCreate(['email'=>'admin@lamlibaas.com'],['full_name'=>'Admin Lamlibaas','phone'=>'03001234567','password'=>Hash::make('Admin@1234'),'is_verified'=>true]);
        $admin->assignRole('admin');

        // Categories
        $girls = Category::firstOrCreate(['slug'=>'girls-stitched'],['name'=>'Girls Stitched','sort_order'=>1,'is_active'=>true]);
        $sale  = Category::firstOrCreate(['slug'=>'sale'],['name'=>'Sale','sort_order'=>2,'is_active'=>true]);

        // Products — real Lamlibaas catalog
        $products = [
            ['name'=>'Pink Cow Print Co-ord Set','description'=>"Playful pink & white cow-print co-ord set in soft breathable cotton. Round-neck kurta with lace trim detailing at hem and sleeves, paired with matching shalwar.\n\nSize 26-30: Rs 2,199 | Size 32-36: Rs 2,399",'price'=>2199,'compare_at_price'=>4399,'tag'=>'sale','is_featured'=>true,'primary_image_url'=>'assets/products/pink-cow-print-1.jpg','secondary_image_url'=>'assets/products/pink-cow-print-2.jpg','rating_avg'=>4.9,'rating_count'=>34,'sku'=>'LB-P01'],
            ['name'=>'Yellow Leopard Print Frock with Trouser','description'=>"Bold yellow leopard-print A-line frock with black ruffle flutter sleeves and gold button-down placket. Comes with matching printed trousers and lace trim at hem.\n\nSize 26-30: Rs 2,199 | Size 32-36: Rs 2,399",'price'=>2199,'compare_at_price'=>4399,'tag'=>'sale','is_featured'=>true,'primary_image_url'=>'assets/products/yellow-leopard-1.jpg','secondary_image_url'=>'assets/products/yellow-leopard-2.jpg','rating_avg'=>5.0,'rating_count'=>41,'sku'=>'LB-P02'],
            ['name'=>'Red Tile Print Kurta Shalwar','description'=>"Elegant cream & red tile-motif kurta with a beautiful flared cut and keyhole neckline. Paired with matching slim-leg trousers.\n\nSize 26-30: Rs 2,199 | Size 32-36: Rs 2,399",'price'=>2199,'compare_at_price'=>4399,'tag'=>'sale','is_featured'=>true,'primary_image_url'=>'assets/products/red-tile-print.jpg','secondary_image_url'=>'assets/products/red-tile-print.jpg','rating_avg'=>4.8,'rating_count'=>27,'sku'=>'LB-P03'],
            ['name'=>'Purple Zebra Print Co-ord Set','description'=>"Striking purple & gold zebra-stripe co-ord set with V-neckline and gold pom-pom trim at hem and cuffs. Soft lawn fabric with a relaxed silhouette.\n\nSize 26-30: Rs 2,199 | Size 32-36: Rs 2,399",'price'=>2199,'compare_at_price'=>4399,'tag'=>'sale','is_featured'=>false,'primary_image_url'=>'assets/products/purple-zebra.jpg','secondary_image_url'=>'assets/products/purple-zebra.jpg','rating_avg'=>4.7,'rating_count'=>19,'sku'=>'LB-P04'],
            ['name'=>'Navy Grid Print Kurta Set','description'=>"Sophisticated navy & cream grid-stripe kurta with a classic V-neckline and subtle lace trim at cuffs. Paired with wide-leg matching trousers.\n\nSize 26-30: Rs 2,199 | Size 32-36: Rs 2,399",'price'=>2199,'compare_at_price'=>4399,'tag'=>'sale','is_featured'=>true,'primary_image_url'=>'assets/products/navy-grid-1.jpg','secondary_image_url'=>'assets/products/navy-grid-2.jpg','rating_avg'=>4.8,'rating_count'=>22,'sku'=>'LB-P05'],
        ];

        $sizes = [
            ['26',0],['28',0],['30',0],['32',200],['34',200],['36',200],
        ];

        foreach ($products as $i=>$data) {
            $p = Product::firstOrCreate(['sku'=>$data['sku']], array_merge($data,['category_id'=>$girls->id,'gender'=>'girls','age_min'=>3,'age_max'=>12,'stock_quantity'=>50,'is_active'=>true]));
            if ($p->wasRecentlyCreated) {
                foreach ($sizes as $j=>[$label,$adj]) {
                    ProductSize::create(['product_id'=>$p->id,'size_label'=>$label,'price_adjustment'=>$adj,'stock_quantity'=>20,'sort_order'=>$j]);
                }
            }
        }

        // Coupons
        foreach ([
            ['LAMLI10','percent',10,0,'10% off everything'],
            ['WELCOME15','percent',15,0,'15% welcome discount'],
            ['FLAT200','fixed',200,1000,'Rs 200 off on orders above Rs 1000'],
            ['EID2025','percent',20,3000,'20% Eid special on orders above Rs 3000'],
        ] as [$code,$type,$val,$min,$desc]) {
            Coupon::firstOrCreate(['code'=>$code],['discount_type'=>$type,'discount_value'=>$val,'min_subtotal'=>$min,'description'=>$desc,'is_active'=>true]);
        }

        $this->command->info("Lamlibaas database seeded successfully!");
        $this->command->info("Admin: admin@lamlibaas.com / Admin@1234");
        $this->command->info("Coupons: LAMLI10 · WELCOME15 · FLAT200 · EID2025");
    }
}
