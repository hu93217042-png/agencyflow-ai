<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
class RolesAndPermissionsSeeder extends Seeder {
    public function run(): void {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        $permissions = [
            // clients
            'clients.view','clients.create','clients.edit','clients.delete',
            // projects
            'projects.view','projects.create','projects.edit','projects.delete',
            // tasks
            'tasks.view','tasks.create','tasks.edit','tasks.delete','tasks.assign',
            // invoices
            'invoices.view','invoices.create','invoices.edit','invoices.delete','invoices.send',
            // team
            'team.view','team.invite','team.edit','team.delete',
            // reports
            'reports.view',
            // AI
            'ai.use',
            // files
            'files.view','files.upload','files.delete',
            // meetings
            'meetings.view','meetings.create','meetings.edit','meetings.delete',
            // settings
            'settings.view','settings.edit',
        ];
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name'=>$perm,'guard_name'=>'web']);
        }
        // Create roles WITHOUT team (for super-admin) and WITH team (for others)
        $superAdmin = Role::firstOrCreate(['name'=>'super-admin','guard_name'=>'web']);
        $superAdmin->givePermissionTo(Permission::all());

        // Agency-scoped roles (team_id will be set to agency_id)
        $agencyOwner = Role::firstOrCreate(['name'=>'agency-owner','guard_name'=>'web']);
        $agencyOwner->givePermissionTo(Permission::all());

        $employee = Role::firstOrCreate(['name'=>'employee','guard_name'=>'web']);
        $employee->givePermissionTo([
            'clients.view','projects.view','tasks.view','tasks.create','tasks.edit',
            'files.view','files.upload','meetings.view','ai.use','reports.view',
        ]);

        $client = Role::firstOrCreate(['name'=>'client','guard_name'=>'web']);
        $client->givePermissionTo(['projects.view','tasks.view','invoices.view','files.view']);
    }
}
