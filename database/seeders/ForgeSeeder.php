<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\ForgePage;
class ForgeSeeder extends Seeder {
 public function run(): void {
  $pages = json_decode(file_get_contents(storage_path('app/forge-pages.json')), true, 512, JSON_THROW_ON_ERROR);
  foreach ($pages as $page) ForgePage::firstOrCreate(['slug' => $page['slug']], $page);
 }
}
