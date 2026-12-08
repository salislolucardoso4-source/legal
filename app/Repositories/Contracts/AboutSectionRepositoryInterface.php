<?php

namespace App\Repositories\Contracts;

use App\Models\AboutSection;
use Illuminate\Database\Eloquent\Collection;

interface AboutSectionRepositoryInterface extends BaseRepositoryInterface
{
    public function getActiveAbout(): ?AboutSection;
    public function getActiveSections(): Collection;
}
