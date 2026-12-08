<?php

namespace App\Repositories\Contracts;

use App\Models\Language;
use Illuminate\Database\Eloquent\Collection;

interface LanguageRepositoryInterface extends BaseRepositoryInterface
{
    public function getActiveLanguages(): Collection;
    public function getDefaultLanguage(): ?Language;
    public function findByCode(string $code): ?Language;
    public function clearDefaultFlag(?int $exceptId = null): void;
}
