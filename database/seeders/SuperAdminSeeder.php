<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class SuperAdminSeeder extends Seeder {
    public function run(): void {
        $admin = User::updateOrCreate(['email'=>'admin@agencyflow.ai'],['name'=>'Super Admin','email'=>'admin@agencyflow.ai','password'=>Hash::make('Admin@123456'),'status'=>'active','email_verified_at'=>now()]);
        $admin->assignRole('super-admin');
        $this->command->info('Super Admin: admin@agencyflow.ai / Admin@123456');
    }
}
