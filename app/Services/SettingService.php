<?php

namespace App\Services;

use App\Repositories\Contracts\SettingRepositoryInterface;

class SettingService
{
    public function __construct(
        protected SettingRepositoryInterface $settingRepository
    ) {}

    public function getByGroup(string $group)
    {
        return $this->settingRepository->getByGroup($group);
    }

    public function get(string $key, $default = null)
    {
        return $this->settingRepository->getByKey($key, $default);
    }

    public function set(string $key, $value, string $group = 'general')
    {
        return $this->settingRepository->setByKey($key, $value, $group);
    }

    public function updateMultiple(array $settings, string $group = 'general')
    {
        foreach ($settings as $key => $value) {
            $this->set($key, $value, $group);
        }
        return true;
    }

    public function getAll()
    {
        return $this->settingRepository->getAllAsKeyValue();
    }
}
