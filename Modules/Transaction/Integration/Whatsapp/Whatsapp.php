<?php
namespace Modules\Transaction\Integration\Whatsapp;

use Modules\Transaction\Integration\Config\ConfigTrait;
use Modules\Transaction\Integration\Whatsapp\Requests\{SendMessage,SendOtp};

class Whatsapp
{
    use 
    ConfigTrait,
    SendMessage,
    SendOtp
    ;

    public $Authorization_token = "EAARKd7G2ppYBAK3tHLD6SfBSEqH6cPSjiySLchGuhn2SsLYWVqO2AUMR4OeZCXIPSvhOLv3BRuIurko1SXAMFkun3PO0gaSWeZBoifCwSLHnoupp0BmeBZAIi2VebpUSQhmkXvn6XvDmU4YTxgxeox7Sjes4yeRdpaeZBvTzNn5tPfO8D607XZCdFMMmrVvR7nO21eGjCZBbwS9aiWibX6";

    function __construct()
    {
        $this->url = env("APP_ENV") == 'local' ? 'http://127.0.0.1:8000/api' : 'https://system.aldaheh.com/api';
    }
    /**
     * Class SendMessage
     *
     * @method public create sendMessage
     */

    /**
     * Class SendOtp
     *
     * @method public create SendOtp
     */
}
