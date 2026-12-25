<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Boost Project Rules
    |--------------------------------------------------------------------------
    |
    | Project rules live in CLAUDE.md and .claude/skills, so Boost's separate
    | .ai/rules directory is turned off to keep them in a single place.
    |
    */

    'rules' => [
        'enabled' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Excluded Guidelines
    |--------------------------------------------------------------------------
    |
    | Guidelines listed here are left out of the Boost block in CLAUDE.md. The
    | "deployments" guideline only recommends Laravel Cloud, which we don't use.
    |
    */

    'guidelines' => [
        'exclude' => ['deployments'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Excluded Skills
    |--------------------------------------------------------------------------
    |
    | Skills listed here are not installed by boost:install or boost:update.
    | The Laravel Cloud skill is controlled by "cloud" within boost.json.
    |
    */

    'skills' => [
        'exclude' => ['infer-conventions'],
    ],

];
