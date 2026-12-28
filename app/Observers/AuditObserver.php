<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class AuditObserver
{
    // Kolom yang tidak dicatat di changes
    private const EXCLUDED = ['id', 'created_at', 'updated_at', 'deleted_at'];

    public function created(Model $model): void
    {
        $this->write($model, 'created', $this->snapshot($model, 'new'));
    }

    public function updated(Model $model): void
    {
        $changes = [];

        foreach ($model->getChanges() as $column => $new) {
            if (in_array($column, self::EXCLUDED, true)) {
                continue;
            }

            $changes[$column] = ['old' => $model->getOriginal($column), 'new' => $new];
        }

        // Saat restore(), event updated hanya mengubah kolom yang dikecualikan,
        // jadi changes kosong dan tidak perlu ditulis
        if ($changes === []) {
            return;
        }

        $this->write($model, 'updated', $changes);
    }

    public function deleted(Model $model): void
    {
        $this->write($model, 'deleted', $this->snapshot($model, 'old'));
    }

    public function restored(Model $model): void
    {
        $this->write($model, 'restored', $this->snapshot($model, 'new'));
    }

    // Semua kolom: sisi "new" (atau "old") berisi nilainya, sisi lain null
    private function snapshot(Model $model, string $side): array
    {
        $changes = [];

        foreach ($model->getAttributes() as $column => $value) {
            if (in_array($column, self::EXCLUDED, true)) {
                continue;
            }

            $changes[$column] = $side === 'new'
                ? ['old' => null, 'new' => $value]
                : ['old' => $value, 'new' => null];
        }

        return $changes;
    }

    private function write(Model $model, string $action, array $changes): void
    {
        $entity = strtolower(class_basename($model));

        Log::channel('audit')->info("{$entity}.{$action}", [
            // rescue(): kalau tidak ada token (misalnya dari tinker), user_id null
            'user_id' => rescue(fn () => auth('api')->id(), null, false),
            'id' => $model->getKey(),
            'changes' => $changes,
        ]);
    }
}