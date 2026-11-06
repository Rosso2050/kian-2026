<?php

namespace App\Validators;

class ReCaptchaValidator
{
    public function validate($attribute,
                             $value,
                             $parameters,
                             $validator)
    {
        if (DEBUG)
            return true;

        $recaptcha = new \ReCaptcha\ReCaptcha(RE_SITE_SECRET);
        return $recaptcha->verify($value, $_SERVER['REMOTE_ADDR']);
    }
}
