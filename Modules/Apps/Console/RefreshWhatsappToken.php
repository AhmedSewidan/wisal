<?php

namespace Modules\Apps\Console;

use Illuminate\Console\Command;
use Modules\Transaction\Services\Whatsapp\WhatsAppTokenService;

class RefreshWhatsappToken extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'refresh:whatsapp-token';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'setup app by migrate tables ,seeding seeders , install passport and clear cache';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        (new WhatsAppTokenService())->refreshToken();
    }
}
