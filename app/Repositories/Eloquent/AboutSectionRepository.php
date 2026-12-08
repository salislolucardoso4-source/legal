<?php

namespace App\Repositories\Eloquent;

use App\Models\AboutSection;
use App\Repositories\Contracts\AboutSectionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class AboutSectionRepository extends BaseRepository implements AboutSectionRepositoryInterface
{
    public function __construct(AboutSection $model)
    {
        parent::__construct($model);
    }

    public function getActiveAbout(): ?AboutSection
    {
        return $this->model->active()->first();
    }

    public function getActiveSections(): Collection
    {
        return $this->model->active()->get();
    }
}
