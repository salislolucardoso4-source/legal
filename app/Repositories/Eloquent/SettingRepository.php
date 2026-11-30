<?php

namespace App\Repositories\Eloquent;

use App\Models\Setting;
use App\Repositories\Contracts\SettingRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class SettingRepository extends BaseRepository implements SettingRepositoryInterface
{
    public function __construct(Setting $model)
    {
        parent::__construct($model);
    }

    public function getByGroup(string $group): Collection
    {
        return $this->model->where('group', $group)->get();
    }

    public function getByKey(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }

    public function setByKey(string $key, $value, string $group = 'general')
    {
        return Setting::set($key, $value, $group);
    }

    public function getAllAsKeyValue(): array
    {
        $settings = $this->model->all();
        $result = [];
        foreach ($settings as $setting) {
            $result[$setting->key] = $setting->value;
        }
        return $result;
    }
}
