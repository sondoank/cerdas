<?php

namespace App\Console\Commands;

use App\Models\Permission;
use Illuminate\Console\Command;
use Nwidart\Modules\Facades\Module;

class generate_permission extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gen:pms';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //get all Module
        $modules = Module::all();
        // insert into permissions table
        foreach ($modules as $module) {
            $module_name = $module->getName();
            $permision = Permission::where('module_name', $module_name)->first();
            if (!$permision) {
                $permision = new Permission();
            }
            // role_id = 1;
            $permision->role_id = 1;
            $permision->type = 'module';
            $permision->module_name = $module_name;
            $permision->description = $module->getDescription();
            $permision->save();

            $this->info("Permission for module $module_name has been generated");
        }

    }
}
