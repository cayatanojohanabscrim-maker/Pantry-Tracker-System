<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Donor;
use App\Models\Item;
use App\Services\InventoryService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([AdminSeeder::class, AssistantAdminSeeder::class, UserSeeder::class]);
        $this->command?->warn('Change these default passwords before deploying.');

        // Seed the sample inventory only into an empty pantry.
        DB::transaction(function () {
            if (Category::exists() || Item::withTrashed()->exists() || Donor::exists()) {
                return;
            }

            $this->seedPantry();
        });
    }

    private function seedPantry(): void
    {
        $categories=collect(['Canned Goods','Grains and Rice','Noodles','Beverages','Hygiene','Fresh Produce'])->mapWithKeys(fn($name)=>[$name=>Category::create(compact('name'))]);
        $specs=[['Rice','Grains and Rice','kg',8,15],['Sardines','Canned Goods','cans',24,12],['Corned Beef','Canned Goods','cans',6,10],['Instant Noodles','Noodles','packs',30,15],['Cooking Oil','Grains and Rice','bottles',5,8],['Coffee','Beverages','packs',18,10],['Bottled Water','Beverages','bottles',40,20],['Bath Soap','Hygiene','bars',7,10],['Toothpaste','Hygiene','tubes',12,8],['Shampoo','Hygiene','sachets',25,15],['Mung Beans','Grains and Rice','kg',4,8],['Evaporated Milk','Canned Goods','cans',14,10],['Fresh Eggs','Fresh Produce','trays',3,5],['Vegetables','Fresh Produce','kg',9,10],['Sugar','Grains and Rice','kg',0,10]];
        $items=collect($specs)->mapWithKeys(function($s)use($categories){[$name,$cat,$unit,$target,$threshold]=$s;return[$name=>Item::create(['name'=>$name,'category_id'=>$categories[$cat]->id,'description'=>'Community pantry '.$name,'unit'=>$unit,'quantity'=>0,'low_stock_threshold'=>$threshold])];});
        $donorData=[['Maria Santos','individual'],['Bayanihan Youth Group','organization'],['Juan Dela Cruz','individual'],['Barangay San Isidro Council','organization'],['Ana Reyes','individual'],['Helping Hands Foundation','organization'],['Anonymous Neighbor','anonymous'],['Roberto Garcia','individual']];
        $donors=collect($donorData)->map(fn($d)=>Donor::create(['name'=>$d[0],'type'=>$d[1],'contact_number'=>$d[1]==='anonymous'?null:'0917'.random_int(1000000,9999999),'email'=>$d[1]==='anonymous'?null:strtolower(str_replace(' ','',$d[0])).'@example.test','address'=>$d[1]==='anonymous'?null:'Quezon City, Metro Manila']));
        $entries=[];foreach($specs as [$name,$cat,$unit,$target]){if($target===0)continue;$first=max(1,intdiv($target,2));$entries[]=[$name,$first];$entries[]=[$name,$target-$first];}
        while(count($entries)<30){foreach($entries as $k=>$entry){if(count($entries)>=30)break;if($entry[1]>1){$split=max(1,intdiv($entry[1],2));$entries[$k][1]-=$split;$entries[]=[$entry[0],$split];}}}
        $service=app(InventoryService::class);foreach($entries as $index=>$entry){$service->createDonation(['donor_id'=>$donors[$index%8]->id,'item_id'=>$items[$entry[0]]->id,'quantity'=>$entry[1],'date_received'=>now()->subDays(($index*6)%180)->toDateString(),'notes'=>$index%4===0?'Bayanihan community drive':null]);}
    }
}
