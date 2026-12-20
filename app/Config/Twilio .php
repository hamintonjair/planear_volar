<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Twilio extends BaseConfig
{
    public $account_sid = '';
    public $auth_token = '';
    public $from_number = '';

    public function __construct()
    {
        parent::__construct();
        $this->account_sid = (string) (getenv('TWILIO_SID') ?: '');
        $this->auth_token = (string) (getenv('TWILIO_TOKEN') ?: '');
        $this->from_number = (string) (getenv('TWILIO_FROM') ?: '');
    }
}
