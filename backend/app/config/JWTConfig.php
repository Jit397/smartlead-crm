<?php

class JWTConfig {
    public static $secret_key = "your_secret_key_here_change_in_production";
    public static $issuer = "smartlead-crm";
    public static $audience = "smartlead-users";
    public static $expire_time = 3600; // 1 hour
}
