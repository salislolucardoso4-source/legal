<?php

namespace App\Repositories\Eloquent;

use App\Models\Language;
use App\Repositories\Contracts\LanguageRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class LanguageRepository extends BaseRepository implements LanguageRepositoryInterface
{
    public function __construct(Language $model)
    {
        parent::__construct($model);
    }

    public function getActiveLanguages(): Collection
    {
        return $this->model->active()->get();
    }

    public function getDefaultLanguage(): ?Language
    {
        return $this->model->where('is_default', true)->where('is_active', true)->first()
            ?? $this->model->active()->first();
    }

    public function findByCode(string $code): ?Language
    {
        return $this->model->where('code', $code)->first();
    }

    public function clearDefaultFlag(?int $exceptId = null): void
    {
        $query = $this->model->where('is_default', true);
        if ($exceptId !== null) {
            $query->where('id', '!=', $exceptId);
        }
        $query->update(['is_default' => false]);
    }
}
