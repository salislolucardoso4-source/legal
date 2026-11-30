<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface SettingRepositoryInterface extends BaseRepositoryInterface
{
    public function getByGroup(string $group): Collection;
    public function getByKey(string $key, $default = null);
    public function setByKey(string $key, $value, string $group = 'general');
    public function getAllAsKeyValue(): array;
}
