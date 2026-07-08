<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\User;
use App\Models\LandingpagePro;

class CheckFxUser extends Command
{
    protected $signature = 'check:fxuser';
    protected $description = 'Check fxuser LP components';

    public function handle()
    {
        $u = User::where('email', 'fxacademyid@gmail.com')->first();
        if(!$u) {
            $this->error("Not found");
            return;
        }
        $lp = LandingpagePro::where('user_id', $u->id)->where('id', 5)->first();
        if(!$lp) {
            $this->error("LP not found");
            return;
        }
        $comps = is_string($lp->components) ? json_decode($lp->components, true) : $lp->components;
        if(!is_array($comps)) {
            $this->error("Invalid components json");
            return;
        }
        foreach($comps as $c) {
            if($c['type'] == 'contact_form') {
                $this->info("Form title: " . ($c['data']['title'] ?? ''));
                foreach($c['data']['fields'] as $f) {
                    $this->line(" - Label: {$f['label']}, dbMapping: " . ($f['dbMapping'] ?? 'MISSING'));
                }
            }
        }
    }
}
