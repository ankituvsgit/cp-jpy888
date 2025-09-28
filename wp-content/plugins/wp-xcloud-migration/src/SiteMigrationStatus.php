<?php

// using class instead of enum to support PHP 7.0
class SiteMigrationStatus {
    const FILLING = 'filling';
    const INIT = 'init';
    const MIGRATING = 'migrating';
    const FINISHED = 'finished';
    const FAILED = 'failed';
    const CANCELED = 'canceled';
}
