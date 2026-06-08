<?php

namespace App\Models\Concerns;

trait HasManualId
{
    public function initializeHasManualId()
    {
        $this->incrementing = false;
        $this->keyType = 'int';
    }

    protected static function bootHasManualId()
    {
        static::creating(function ($model) {
            $keyName = $model->getKeyName();

            if (empty($model->{$keyName})) {
                $model->{$keyName} = ((int) static::max($keyName)) + 1;
            }
        });
    }
}
