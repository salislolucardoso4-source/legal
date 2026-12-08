<?php

namespace App\Services;

use App\Models\Language;
use App\Repositories\Contracts\LanguageRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class LanguageService
{
    public const CACHE_KEY_ACTIVE = 'glo_active_languages';

    public function __construct(
        protected LanguageRepositoryInterface $languageRepository
    ) {}

    public function getActiveLanguages(): Collection
    {
        return Cache::remember(self::CACHE_KEY_ACTIVE, 3600, function () {
            return $this->languageRepository->getActiveLanguages();
        });
    }

    public function getActiveCodes(): array
    {
        return $this->getActiveLanguages()->pluck('code')->toArray();
    }

    public function getDefaultCode(): string
    {
        $default = $this->getActiveLanguages()->firstWhere('is_default', true)
            ?? $this->getActiveLanguages()->first();

        return $default ? $default->code : config('app.locale', 'en');
    }

    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Language::orderBy('sort_order')->orderBy('id')->paginate($perPage);
    }

    public function getById(int $id): Language
    {
        return $this->languageRepository->findOrFail($id);
    }

    public function create(array $data): Language
    {
        $data['code'] = strtolower(trim($data['code']));
        $data['flag_code'] = strtolower(trim($data['flag_code'] ?? 'gb'));

        if (!empty($data['is_default'])) {
            $data['is_active'] = true;
            $this->languageRepository->clearDefaultFlag();
        }

        $language = $this->languageRepository->create($data);
        $this->clearCache();

        return $language;
    }

    public function update(int $id, array $data): bool
    {
        $data['code'] = strtolower(trim($data['code']));
        $data['flag_code'] = strtolower(trim($data['flag_code'] ?? 'gb'));

        if (!empty($data['is_default'])) {
            $data['is_active'] = true;
            $this->languageRepository->clearDefaultFlag($id);
        }

        $updated = $this->languageRepository->update($id, $data);
        $this->clearCache();

        return $updated;
    }

    public function delete(int $id): bool
    {
        $language = $this->getById($id);
        if ($language->is_default) {
            return false;
        }

        $deleted = $this->languageRepository->delete($id);
        $this->clearCache();

        return $deleted;
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY_ACTIVE);
    }
}
